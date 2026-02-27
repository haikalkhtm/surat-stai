@extends('admin.partials.layout')
@section('title', 'Verifikasi & Finalisasi Surat')

@section('content')
<div id="main">
    <div class="page-heading">
        <h3>Verifikasi & Finalisasi Surat</h3>
        <p class="text-subtitle text-muted">Daftar surat yang menunggu persetujuan akhir dari Anda.</p>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="col-12">
                {{-- Notifikasi Flash (Opsional) --}}
                @if (session('success'))
                <div class="alert alert-success alert-dismissible show fade">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                @if (session('error'))
                <div class="alert alert-danger alert-dismissible show fade">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Tabel Persetujuan Akhir</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mahasiswa</th>
                                        <th>Jenis Surat</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pengajuans as $index => $surat)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $surat->user->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $surat->user->kode_prodi }}</small>
                                        </td>
                                        <td>{{ $surat->jenisSurat->nama_surat }}</td>
                                        <td>
                                            @if ($surat->status == 'Selesai')
                                            <span class="badge bg-success">Telah Disetujui</span>
                                            @else
                                            <span class="badge bg-warning text-dark">Menunggu Tanda Tangan</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal"
                                                    data-bs-target="#detailModal-{{ $surat->id }}" title="Lihat Detail">
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                                @if ($surat->status == 'Disetujui Kaprodi')
                                                <form action="{{ route('admin.surat.setujui.lektor', $surat->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="button"
                                                        class="btn btn-sm btn-success btn-confirm-finalize"
                                                        title="Setujui & Tanda Tangani">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>
                                                </form>

                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#tolakModal-{{ $surat->id }}" title="Tolak">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                                @elseif ($surat->status == 'Selesai')
                                                <button class="btn btn-sm btn-light-success" disabled>
                                                    <i class="bi bi-file-earmark-check"></i> Selesai
                                                </button>
                                                @endif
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
<div class="modal fade" id="detailModal-{{ $surat->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Detail Pengajuan Surat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-sm mb-0">
                    <tr>
                        <th style="width: 30%;" class="bg-light">Nama Mahasiswa</th>
                        <td>{{ $surat->user->name }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">NIM / NIRM</th>
                        <td>{{ $surat->user->username }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Program Studi</th>
                        <td>{{ $surat->user->program_study }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Jenis Surat</th>
                        <td>{{ $surat->jenisSurat->nama_surat }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Keperluan</th>
                        <td>{{ $surat->keperluan }}</td>
                    </tr>

                    @if ($surat->jenisSurat->kode_surat == 'SKP' && $surat->data_tambahan)
                    <tr>
                        <td colspan="2" class="text-center bg-secondary text-white"><strong>Data Penelitian</strong>
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-light">Judul</th>
                        <td>{{ $surat->data_tambahan['judul_penelitian'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tempat</th>
                        <td>{{ $surat->data_tambahan['tempat_penelitian'] ?? '-' }}</td>
                    </tr>
                    @endif
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tolakModal-{{ $surat->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.surat.tolak.lektor', $surat->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white">Tolak Pengajuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light-danger color-danger">
                        <i class="bi bi-exclamation-triangle"></i> Anda akan menolak surat dari
                        <strong>{{ $surat->user->name }}</strong>.
                    </div>
                    <div class="form-group mt-3">
                        <label for="catatan_penolakan" class="form-label fw-bold">Alasan Penolakan <span
                                class="text-danger">*</span></label>
                        <textarea name="catatan_penolakan" class="form-control" rows="3" required
                            placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Surat</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach

@endsection

@push('scripts')
<script>
    // Logic SweetAlert untuk Tombol Finalisasi (Lektor)
    $(document).on('click', '.btn-confirm-finalize', function(e) {
        e.preventDefault();
        var form = $(this).closest('form');

        Swal.fire({
            title: 'Setujui & Finalisasi?',
            text: "Surat akan digenerate dengan tanda tangan digital Anda dan status menjadi Selesai.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#198754',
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