<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title') - STAI Sulthan Syarif Hasyim Siak Sri Indrapura Riau</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <link href="{{asset('/img/logo.png')}}" rel="icon">
    <link href="{{asset('frontend/assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <link href="{{asset('frontend/assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('frontend/assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
    <link href="{{asset('frontend/assets/vendor/aos/aos.css')}}" rel="stylesheet">
    <link href="{{asset('frontend/assets/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet">
    <link href="{{asset('frontend/assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
    <link href="{{asset('frontend/assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

    <link href="{{asset('frontend/assets/css/main.css')}}" rel="stylesheet">

</head>

@stack('styles')

<body class="index-page">

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    {{-- MODAL PENGAJUAN --}}
    <div class="modal fade" id="modalPengajuan" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('welcome.surat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="modalLabel">Formulir Pengajuan Surat</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-black text-start">
                        <input type="hidden" name="jenis_surat_id" id="jenisSuratId">
                        <input type="hidden" id="jenisSuratKode">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Surat</label>
                            <input type="text" id="jenisSuratNama" class="form-control bg-light" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="keperluan" class="form-label fw-bold">Keperluan</label>
                            <textarea name="keperluan" id="keperluan" class="form-control" rows="3" placeholder="Contoh: Persyaratan Beasiswa, Administrasi Magang, dll..." required></textarea>
                        </div>

                        <div id="form_penelitian_modal" style="display: none;" class="border p-3 mb-3 rounded bg-light">
                            <h6 class="mb-3 fw-bold text-primary"><i class="bi bi-book-half me-2"></i>Data Penelitian / Skripsi</h6>
                            
                            <div class="mb-3">
                                <label for="judul_penelitian" class="form-label">Judul Penelitian</label>
                                <textarea class="form-control" name="data_tambahan[judul_penelitian]" id="judul_penelitian" rows="2" placeholder="Masukkan judul lengkap skripsi/penelitian"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="tempat_penelitian" class="form-label">Lokasi Penelitian</label>
                                <input type="text" class="form-control" name="data_tambahan[tempat_penelitian]" id="tempat_penelitian" placeholder="Contoh: Kantor Desa Siak">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="pembimbing_1" class="form-label">Dosen Pembimbing 1</label>
                                    <select class="form-select" name="data_tambahan[pembimbing_1]" id="pembimbing_1">
                                        <option value="" selected disabled>-- Pilih Pembimbing 1 --</option>
                                        @if(isset($dosenProdi))
                                            @foreach($dosenProdi as $dosen)
                                                <option value="{{ $dosen->name }}">{{ $dosen->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="pembimbing_2" class="form-label">Dosen Pembimbing 2 (Opsional)</label>
                                    <select class="form-select" name="data_tambahan[pembimbing_2]" id="pembimbing_2">
                                        <option value="" selected>-- Pilih Pembimbing 2 --</option>
                                        @if(isset($dosenProdi))
                                            @foreach($dosenProdi as $dosen)
                                                <option value="{{ $dosen->name }}">{{ $dosen->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="file_pendukung" class="form-label fw-bold">File Pendukung (Opsional)</label>
                            <input class="form-control" type="file" name="file_pendukung" id="file_pendukung">
                            <small class="text-muted">Format: PDF/JPG/PNG. Max: 2MB.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Ajukan Permohonan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <script src="{{asset('frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('frontend/assets/vendor/php-email-form/validate.js')}}"></script>
    <script src="{{asset('frontend/assets/vendor/aos/aos.js')}}"></script>
    <script src="{{asset('frontend/assets/vendor/purecounter/purecounter_vanilla.js')}}"></script>
    <script src="{{asset('frontend/assets/vendor/glightbox/js/glightbox.min.js')}}"></script>
    <script src="{{asset('frontend/assets/vendor/swiper/swiper-bundle.min.js')}}"></script>

    <script src="{{asset('frontend/assets/js/main.js')}}"></script>

    {{-- ============================================================ --}}
    {{-- TAMBAHAN: SWEETALERT2 CDN & LOGIC --}}
    {{-- ============================================================ --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- 
        BAGIAN INI MENANGANI FLASH MESSAGE DARI CONTROLLER 
        (Success, Error, Warning, Validation Errors)
    --}}
    <script>
        // Cek Session Success
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif

        // Cek Session Error (Manual)
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
                confirmButtonColor: '#d33',
            });
        @endif

        // Cek Session Warning
        @if(session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: "{{ session('warning') }}",
                confirmButtonColor: '#ffc107',
                confirmButtonText: 'OK'
            });
        @endif

        // Cek Error Validasi Form (Jika ada error input)
        @if($errors->any())
            let errorMessages = '<ul style="text-align: left;">';
            @foreach($errors->all() as $error)
                errorMessages += '<li>{{ $error }}</li>';
            @endforeach
            errorMessages += '</ul>';

            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan Input',
                html: errorMessages,
                confirmButtonColor: '#d33',
            });
        @endif
    </script>

    {{-- SCRIPT UTAMA (LOGOUT, PROFIL, MODAL) --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // 1. Logic Tombol Logout
        const btnLogout = document.getElementById('btn-logout');
        if (btnLogout) {
            btnLogout.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi Logout',
                    text: "Apakah Anda yakin ingin keluar?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Logout!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logout-form').submit();
                    }
                });
            });
        }

        // 2. Logic Alert Profil Belum Lengkap
        document.body.addEventListener('click', function(e) {
            const targetAlert = e.target.closest('.alert-profile');
            if (targetAlert) {
                e.preventDefault();
                Swal.fire({
                    title: 'Profil Belum Lengkap!',
                    text: "Mohon lengkapi data profil Anda (TTL dan Alamat) sebelum mengajukan surat.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Lengkapi Sekarang',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('profile.edit') }}";
                    }
                });
            }
        });

        // 3. LOGIC UTAMA: MEMBUKA MODAL PENGAJUAN
        document.body.addEventListener('click', function(e) {
            const targetBtn = e.target.closest('.open-form');
            if (targetBtn) {
                e.preventDefault();
                
                const jenisId = targetBtn.getAttribute('data-id');
                const jenisNama = targetBtn.getAttribute('data-nama');
                const jenisKode = targetBtn.getAttribute('data-kode');

                const modalElement = document.getElementById('modalPengajuan');
                
                if(modalElement) {
                    document.getElementById('jenisSuratId').value = jenisId;
                    document.getElementById('jenisSuratNama').value = jenisNama;
                    document.getElementById('jenisSuratKode').value = jenisKode;

                    const formPenelitian = document.getElementById('form_penelitian_modal');
                    const inputsWajib = [
                        document.getElementById('judul_penelitian'),
                        document.getElementById('tempat_penelitian'),
                        document.getElementById('pembimbing_1')
                    ];

                    // Sesuaikan kode surat penelitian dengan database (misal 'SKP')
                    if (jenisKode === 'SKP') { 
                        formPenelitian.style.display = 'block';
                        inputsWajib.forEach(input => { if(input) input.required = true; });
                    } else {
                        formPenelitian.style.display = 'none';
                        inputsWajib.forEach(input => { if(input) input.required = false; });
                    }

                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                } else {
                    console.error('Error: Modal element #modalPengajuan tidak ditemukan.');
                }
            }
        });
    });
    </script>

    @stack('scripts')
</body>

</html>