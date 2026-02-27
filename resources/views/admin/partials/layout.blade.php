<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | STAI Sulthan Syarif Hasyim</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('adm/dist/assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('adm/dist/assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('adm/dist/assets/vendors/simple-datatables/style.css') }}">
    <link rel="stylesheet" href="{{ asset('adm/dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('adm/dist/assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('adm/dist/assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('img/logo.png') }}" type="image/x-icon">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        /* 1. Paksa sidebar-link menjadi Flexbox agar sejajar Horizontal */
        .sidebar-wrapper .menu .sidebar-item .sidebar-link {
            display: flex !important;
            align-items: center !important;
            /* align-items: center -> Kunci agar vertikal lurus tengah */
        }

        /* 2. Reset line-height pada Icon agar tidak 'lompat' */
        .sidebar-wrapper .menu .sidebar-item .sidebar-link i {
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1 !important;
            /* Penting! */
            margin-top: -2px;
            /* Opsional: Tweak manual pixel jika masih kurang pas sedikit */
        }

        /* 3. Pastikan teks span tidak memiliki margin aneh */
        .sidebar-wrapper .menu .sidebar-item .sidebar-link span {
            line-height: 1.2 !important;
        }
    </style>
    @stack('styles')

</head>

<body>
    <div id="app">
        @include('admin.partials.sidebar')
        @yield('content')
    </div>

    <script src="{{ asset('adm/dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('adm/dist/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adm/dist/assets/vendors/apexcharts/apexcharts.js') }}"></script>
    <script src="{{ asset('adm/dist/assets/js/pages/dashboard.js') }}"></script>
    <script src="{{ asset('adm/dist/assets/vendors/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('adm/dist/assets/js/main.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi DataTable (Jika ada ID dataTable)
            if ($('#dataTable').length) {
                $('#dataTable').DataTable({
                    responsive: true,
                    autoWidth: true,
                });
            }

            // Inisialisasi Simple DataTable (Jika ada ID table1)
            if (document.querySelector('#table1')) {
                let table1 = document.querySelector('#table1');
                let dataTable = new simpleDatatables.DataTable(table1);
            }
        });
    </script>

    <script>
        // A. Notifikasi Sukses/Gagal (Dari Redirect Controller)
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000
        });
        @elseif(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: "{{ session('error') }}",
        });
        @endif

        // B. Konfirmasi Hapus Data
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');

            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // C. Konfirmasi Logout
        $(document).on('click', '#btn-logout', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');

            Swal.fire({
                title: 'Konfirmasi Logout',
                text: "Apakah Anda yakin ingin keluar dari aplikasi?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Logout!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // D. Konfirmasi Simpan/Edit
        $(document).on('click', '.btn-confirm-save', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');

            Swal.fire({
                title: 'Simpan Perubahan?',
                text: "Pastikan data yang dimasukkan sudah benar.",
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>