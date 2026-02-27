@extends('admin.partials.layout')
@section('title', 'Pengaturan Tanda Tangan')

@push('styles')
<style>
    .signature-pad-wrapper {
        position: relative;
        width: 100%;
        height: 300px;
        /* Tinggi canvas */
        border: 1px solid #e8e8e8;
        border-radius: 0.25rem;
        background-color: #f8f9fa;
        /* Sedikit abu agar terlihat area canvas */
    }

    .signature-pad {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
    }
</style>
@endpush

@section('content')
<div id="main">
    <div class="page-heading">
        <h3>Tanda Tangan Digital</h3>
        <p class="text-subtitle text-muted">Kelola gambar tanda tangan manual dan QR Code.</p>
    </div>
    <div class="page-content">
        <section class="row">
            {{-- KOLOM KIRI: INPUT DATA --}}
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Update Tanda Tangan</h4>
                    </div>
                    <div class="card-body">
                        {{-- 1. Canvas TTD Manual --}}
                        <div class="form-group mb-4">
                            <label class="mb-2"><strong>1. Gambar Tanda Tangan (Wajib)</strong></label>
                            <div class="signature-pad-wrapper">
                                <canvas id="signature-pad" class="signature-pad"></canvas>
                            </div>
                            <small class="text-muted">Gunakan mouse atau layar sentuh untuk tanda tangan di area atas.</small>
                            <div class="mt-2">
                                <button id="clear" class="btn btn-sm btn-outline-danger">Hapus / Ulangi</button>
                            </div>
                        </div>

                        <hr>

                        {{-- 2. Upload QR Code --}}
                        <div class="form-group mb-4">
                            <label for="qr_upload" class="mb-2"><strong>2. Upload Barcode/QR TTD (Opsional)</strong></label>
                            <input type="file" class="form-control" id="qr_upload" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG. Maks: 2MB.</small>
                        </div>

                        <div class="mt-4">
                            <button id="save" class="btn btn-primary btn-block btn-lg">Simpan Perubahan</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: PREVIEW HASIL --}}
            <div class="col-12 col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Preview Saat Ini</h4>
                    </div>
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-3">Tanda Tangan Manual</h6>
                        @if ($tandaTangan && $tandaTangan->file_tanda_tangan)
                        <img src="{{ Storage::url($tandaTangan->file_tanda_tangan) }}" alt="Tanda Tangan" class="img-fluid border rounded mb-4" style="max-height: 150px;">
                        @else
                        <div class="alert alert-secondary">Belum ada tanda tangan.</div>
                        @endif

                        <hr>

                        <h6 class="text-muted mb-3">Barcode / QR Code</h6>
                        @if ($tandaTangan && $tandaTangan->file_qr_code)
                        <img src="{{ Storage::url($tandaTangan->file_qr_code) }}" alt="QR Code" class="img-fluid border rounded" style="max-height: 150px;">
                        @else
                        <div class="alert alert-secondary">Belum ada QR Code.</div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
{{-- Load Library --}}
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. INISIALISASI CANVAS & SIGNATURE PAD (Ini yang Tadi Hilang)
        var canvas = document.getElementById('signature-pad');

        // Pastikan element canvas ada sebelum diproses
        if (canvas) {
            var signaturePad = new SignaturePad(canvas, {
                penColor: "rgb(0, 0, 0)",
                backgroundColor: 'rgba(255, 255, 255, 0)' // Transparan
            });

            // 2. FUNGSI RESIZE (Penting agar canvas tidak blur/zoom saat layar beda ukuran)
            function resizeCanvas() {
                var ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);

                // Note: resize akan menghapus tanda tangan yang ada, 
                // jika ingin dipertahankan butuh logika simpan data sementara.
                // signaturePad.clear(); 
            }

            // Jalankan resize saat loading dan saat window diubah ukurannya
            window.addEventListener("resize", resizeCanvas);
            resizeCanvas();

            // 3. TOMBOL CLEAR (Untuk menghapus canvas)
            document.getElementById('clear').addEventListener('click', function() {
                signaturePad.clear();
            });

            // 4. TOMBOL SAVE (Logika Anda)
            document.getElementById('save').addEventListener('click', function() {
                var qrInput = document.getElementById('qr_upload');

                // Cek kondisi
                var isSignatureEmpty = signaturePad.isEmpty();
                var isQrEmpty = !qrInput.files[0];

                // LOGIKA: Jika Canvas Kosong DAN Upload File juga Kosong -> Error
                if (isSignatureEmpty && isQrEmpty) {
                    return Swal.fire('Gagal!', 'Anda harus mengisi Tanda Tangan Manual ATAU Upload QR Code.', 'warning');
                }

                var formData = new FormData();

                // Hanya append data signature jika canvas TIDAK kosong
                if (!isSignatureEmpty) {
                    var signatureData = signaturePad.toDataURL('image/png');
                    formData.append('signed', signatureData);
                }

                // Hanya append data QR jika ada file dipilih
                if (!isQrEmpty) {
                    formData.append('qr_image', qrInput.files[0]);
                }

                // Tampilkan loading
                Swal.fire({
                    title: 'Menyimpan...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });

                // Fetch Request
                fetch("{{ route('admin.tanda-tangan.store') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Berhasil!', data.success, 'success').then(() => {
                                window.location.reload();
                            });
                        } else if (data.error) {
                            Swal.fire('Gagal!', data.error, 'error');
                        } else {
                            Swal.fire('Gagal!', 'Terjadi kesalahan validasi input.', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error!', 'Gagal menghubungi server.', 'error');
                    });
            });
        }
    });
</script>
@endpush