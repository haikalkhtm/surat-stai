@extends('admin.partials.layout')
@section('title', 'Daftar Jenis Surat')

@section('content')
    <div id="main">
        <div class="page-heading">
            <h3>Daftar Jenis Surat</h3>
        </div>
        <div class="page-content">
            <section class="row">
                <div class="col-12">
                    {{-- Alert Bootstrap dihapus, diganti Script SweetAlert di bawah --}}

                    <div class="card">
                        <div class="card-header">
                            <h4>Data Jenis Surat</h4>
                            <div class="card-header-action">
                                <a href="{{ route('admin.surat.jenis.create') }}" class="btn btn-primary">
                                    Tambah Jenis Surat
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Jenis Surat</th>
                                            <th>Kode Jenis Surat</th>
                                            <th>Deskripsi</th>
                                            <th>Template Surat</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($jenisSurat as $index => $surat)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $surat->nama_surat }}</td>
                                                <td>{{ $surat->kode_surat }}</td>
                                                <td>{{ $surat->deskripsi }}</td>
                                                <td>{{ $surat->template_file }}</td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        <a href="{{ route('admin.surat.jenis.edit', $surat->id) }}"
                                                            class="btn btn-sm btn-warning">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>

                                                        {{-- PERUBAHAN: Hapus onsubmit, tambah class 'form-delete' --}}
                                                        <form action="{{ route('admin.surat.jenis.destroy', $surat->id) }}"
                                                            method="POST" class="d-inline form-delete">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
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
@endsection

@push('scripts')
    {{-- 1. Load Library SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 2. Script Flash Message (Success/Error dari Controller)
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                html: '<ul style="text-align: left;">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
            });
        @endif

        // 3. Script Konfirmasi Hapus Data
        // Pilih semua form yang memiliki class 'form-delete'
        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // Mencegah form submit langsung

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33', // Warna merah untuk hapus
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // Submit form jika user klik Ya
                    }
                });
            });
        });
    </script>
@endpush