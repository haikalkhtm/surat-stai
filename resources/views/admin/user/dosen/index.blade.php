@extends('admin.partials.layout')
@section('title', 'Daftar Dosen')

@section('content')
    <div id="main">
        <div class="page-heading">
            <h3>Daftar Dosen</h3>
        </div>
        <div class="page-content">
            <section class="row">
                <div class="col-12">
                    
                    {{-- Alert Bootstrap dihapus, diganti SweetAlert --}}

                    <div class="card">
                        <div class="card-header">
                            <h4>Data Dosen</h4>
                            <div class="card-header-action">
                                <a href="{{ route('admin.user.dosen.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus"></i> Tambah Dosen
                                </a>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#importModal">
                                    <i class="bi bi-file-earmark-spreadsheet"></i> Import Excel
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>NIDN (Username)</th>
                                            <th>Program Studi</th>
                                            <th>Kode Prodi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($dosens as $index => $dosen)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $dosen->name }}</td>
                                                <td>{{ $dosen->email }}</td>
                                                <td>{{ $dosen->username }}</td>
                                                <td>{{ $dosen->program_study ?? '-' }}</td>
                                                <td>{{ $dosen->kode_prodi ?? '-' }}</td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        <a href="{{ route('admin.user.dosen.edit', $dosen->id) }}"
                                                            class="btn btn-sm btn-warning">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        
                                                        {{-- Form Hapus dengan Class 'form-delete' --}}
                                                        <form action="{{ route('admin.user.dosen.destroy', $dosen->id) }}"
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

        <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admin.user.dosen.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="importModalLabel">Import Data Dosen</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="file" class="form-label">Pilih File (.xlsx / .csv)</label>
                                <input type="file" name="file" id="file" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Upload & Import</button>
                        </div>
                    </div>
                </form>
            </div>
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
        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // Mencegah form submit langsung

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data dosen ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush