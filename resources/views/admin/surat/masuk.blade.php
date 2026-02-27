@extends('admin.partials.layout')
@section('title', 'Verifikasi Surat Masuk')

@section('content')
<div id="main">
    <div class="page-heading">
        <h3>Surat Masuk (Verifikasi TU)</h3>
        <p class="text-subtitle text-muted">Daftar pengajuan surat dari mahasiswa yang menunggu verifikasi Tata Usaha.</p>
    </div>
    <div class="page-content">
        <section class="row">
            <div class="col-12">
                
                {{-- Alert Bootstrap dihapus, diganti Script SweetAlert di bawah --}}

                <div class="card">
                    <div class="card-header">
                        <h4>Daftar Pengajuan Baru</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mahasiswa</th>
                                        <th>Jenis Surat</th>
                                        <th>Keperluan</th>
                                        <th>Tgl. Pengajuan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pengajuans as $index => $surat)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold">{{ $surat->user->name }}</span>
                                                <small class="text-muted">{{ $surat->user->username }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $surat->jenisSurat->nama_surat }}</td>
                                        <td>{{ Str::limit($surat->keperluan, 30) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($surat->tanggal_pengajuan)->translatedFormat('d F Y') }}
                                        </td>
                                        <td><span class="badge bg-warning text-dark">{{ $surat->status }}</span></td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                    data-bs-target="#detailModal-{{ $surat->id }}" title="Lihat Detail">
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                                <form action="{{ route('admin.surat.setujui.tu', $surat->id) }}"
                                                    method="POST" class="d-inline form-approve">
                                                    @csrf
                                                    {{-- Hapus onclick="return confirm...", tambahkan class btn-approve --}}
                                                    <button type="button" class="btn btn-sm btn-success btn-approve"
                                                        title="Setujui">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>
                                                </form>

                                                <button type="button" class="btn btn-sm btn-danger"
                                                    data-bs-toggle="modal" data-bs-target="#tolakModal-{{ $surat->id }}"
                                                    title="Tolak">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

@foreach ($pengajuans as $surat)
<div class="modal fade" id="detailModal-{{ $surat->id }}" tabindex="-1" aria-labelledby="detailModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Pengajuan Surat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="35%">Nama</th>
                                <td>: {{ $surat->user->name }}</td>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <td>: {{ $surat->user->username }}</td>
                            </tr>
                            <tr>
                                <th>Prodi</th>
                                <td>: {{ $surat->user->program_study }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Surat</th>
                                <td>: {{ $surat->jenisSurat->nama_surat }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>:
                                    {{ \Carbon\Carbon::parse($surat->tanggal_pengajuan)->translatedFormat('d F Y') }}
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Keperluan:</h6>
                        <p class="text-muted p-2 bg-light rounded">{{ $surat->keperluan }}</p>

                        @if ($surat->file_pendukung)
                        <h6>File Pendukung:</h6>
                        <a href="{{ Storage::url($surat->file_pendukung) }}" target="_blank"
                            class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download"></i> Lihat File
                        </a>
                        @endif
                    </div>
                </div>

                @if ($surat->data_tambahan)
                <hr>
                <h6>Data Tambahan:</h6>
                <ul class="list-group list-group-flush">
                    @foreach ($surat->data_tambahan as $key => $value)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1">
                        <span>{{ Str::title(str_replace('_', ' ', $key)) }}</span>
                        <span class="fw-bold">{{ $value }}</span>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                
                <form action="{{ route('admin.surat.setujui.tu', $surat->id) }}" method="POST" class="d-inline form-approve">
                    @csrf
                    <button type="button" class="btn btn-success btn-approve">Setujui</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tolakModal-{{ $surat->id }}" tabindex="-1" aria-labelledby="tolakModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.surat.tolak.tu', $surat->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title text-white" id="tolakModalLabel">Tolak Pengajuan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Anda akan menolak pengajuan dari <strong>{{ $surat->user->name }}</strong>.</p>
                    <div class="mb-3">
                        <label for="catatan_penolakan" class="form-label">Alasan Penolakan <span
                                class="text-danger">*</span></label>
                        <textarea name="catatan_penolakan" class="form-control" rows="3" required
                            placeholder="Contoh: Dokumen kurang lengkap, Judul salah, dll..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Surat</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
{{-- SweetAlert2 Library --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Script untuk Notifikasi Flash Message (Success/Error)
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
        });
    @endif

    // 2. Script untuk Konfirmasi Tombol Setujui
    // Kita gunakan delegasi event atau selector class
    document.querySelectorAll('.btn-approve').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah form submit langsung
            
            var form = this.closest('form'); // Ambil form terdekat dari tombol ini

            Swal.fire({
                title: 'Konfirmasi Persetujuan',
                text: "Apakah Anda yakin data sudah benar dan ingin meneruskan surat ini ke Kaprodi?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754', // Warna hijau success bootstrap
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Submit form manual jika user klik Ya
                }
            });
        });
    });
</script>
@endpush