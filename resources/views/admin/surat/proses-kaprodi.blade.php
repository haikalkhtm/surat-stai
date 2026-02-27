@extends('admin.partials.layout')

@php
    $roleName = Auth::user()->role === 'kepala_pustaka' ? 'Kepala Perpustakaan' : 'Kaprodi';
@endphp

@section('title', 'Verifikasi Surat - ' . $roleName)

@section('content')
<div id="main">
    <div class="page-heading">
        <h3>Verifikasi Surat oleh {{ $roleName }}</h3>
        <p class="text-subtitle text-muted">Daftar surat yang telah disetujui oleh Tata Usaha dan menunggu persetujuan Anda.</p>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="col-12">
                @if (session('success'))
                <div class="alert alert-success alert-dismissible show fade">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible show fade">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Tabel Pengajuan Masuk</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mahasiswa</th>
                                        <th>NIM</th>
                                        <th>Jenis Surat</th>
                                        <th>Keperluan</th>
                                        <th>Tgl. Pengajuan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pengajuans as $index => $surat)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $surat->user->name }}</td>
                                        <td>{{ $surat->user->username }}</td>
                                        <td>
                                            <span class="badge bg-light-primary text-primary">{{ $surat->jenisSurat->kode_surat }}</span>
                                            <br>
                                            <small>{{ Str::limit($surat->jenisSurat->nama_surat, 20) }}</small>
                                        </td>
                                        <td>{{ Str::limit($surat->keperluan, 30) }}</td>
                                        <td>{{ $surat->tanggal_pengajuan->format('d M Y') }}</td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal"
                                                    data-bs-target="#detailModal-{{ $surat->id }}" title="Lihat Detail">
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                                <form action="{{ route('admin.surat.setujui.kaprodi', $surat->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="button"
                                                        class="btn btn-sm btn-success btn-confirm-approve"
                                                        title="Setujui">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>
                                                </form>

                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#tolakModal-{{ $surat->id }}" title="Tolak">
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

{{-- MODAL LOOPING (Diletakkan di luar div main agar tidak merusak layout Bootstrap) --}}
@foreach ($pengajuans as $surat)
<div class="modal fade" id="detailModal-{{ $surat->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Detail Pengajuan Surat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Informasi Mahasiswa</h6>
                        <p class="mb-1"><strong>Nama:</strong> {{ $surat->user->name }}</p>
                        <p class="mb-1"><strong>NIM:</strong> {{ $surat->user->username }}</p>
                        <p class="mb-1"><strong>Prodi:</strong> {{ $surat->user->program_study }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Informasi Surat</h6>
                        <p class="mb-1"><strong>Jenis:</strong> {{ $surat->jenisSurat->nama_surat }}</p>
                        <p class="mb-1"><strong>Tgl Pengajuan:</strong> {{ $surat->tanggal_pengajuan->format('d F Y') }}</p>
                        <p class="mb-1"><strong>Status:</strong> <span class="badge bg-warning">{{ $surat->status }}</span></p>
                    </div>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Keperluan</h6>
                    <div class="p-2 bg-light border rounded">
                        {{ $surat->keperluan }}
                    </div>
                </div>

                {{-- PERBAIKAN: Menampilkan Data Tambahan Secara Dinamis --}}
                @if (!empty($surat->data_tambahan))
                    @php
                        $dataTambahan = is_string($surat->data_tambahan) ? json_decode($surat->data_tambahan, true) : $surat->data_tambahan;
                    @endphp
                    
                    @if (is_array($dataTambahan) && count($dataTambahan) > 0)
                        <div class="mb-3">
                            <h6 class="text-muted">Data Formulir Tambahan</h6>
                            <ul class="list-group">
                                @foreach ($dataTambahan as $key => $value)
                                    <li class="list-group-item">
                                        {{-- Mengubah format judul_penelitian menjadi Judul Penelitian --}}
                                        <strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong> 
                                        {{ $value ?? '-' }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tolakModal-{{ $surat->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.surat.tolak.kaprodi', $surat->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white">Tolak Pengajuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light-danger color-danger">
                        <i class="bi bi-exclamation-circle"></i> Anda akan menolak pengajuan dari
                        <strong>{{ $surat->user->name }}</strong>.
                    </div>
                    <div class="form-group mt-3">
                        <label for="catatan_penolakan" class="form-label fw-bold">Alasan Penolakan <span class="text-danger">*</span></label>
                        {{-- PERBAIKAN: name diubah dari catatan menjadi catatan_penolakan --}}
                        <textarea name="catatan_penolakan" class="form-control" rows="3" required
                            placeholder="Contoh: Judul penelitian belum disetujui, silakan revisi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Kirim Penolakan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach

@endsection

@push('scripts')
{{-- Pastikan script SweetAlert2 dipanggil jika belum ada di file layout utama --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Logic SweetAlert untuk Tombol Setujui
    $(document).on('click', '.btn-confirm-approve', function(e) {
        e.preventDefault();
        var form = $(this).closest('form');

        Swal.fire({
            title: 'Setujui Pengajuan?',
            text: "Surat akan diverifikasi dan diteruskan ke tahap akhir (Ketua STAI).",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754', // Warna Success Bootstrap
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>
@endpush