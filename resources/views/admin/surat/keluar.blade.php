@extends('admin.partials.layout')
@section('title', 'Surat Keluar (Selesai)')

@section('content')
<div id="main">
    <div class="page-heading">
        <h3>Surat Keluar / Selesai</h3>
        <p class="text-subtitle text-muted">Daftar surat yang telah selesai diproses, disetujui, dan diterbitkan.</p>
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

                @if (session('error'))
                <div class="alert alert-danger alert-dismissible show fade">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h4>Arsip Surat Selesai</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mahasiswa</th>
                                        <th>Nomor Surat</th>
                                        <th>Jenis Surat</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pengajuans as $index => $surat)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <h6 class="mb-0">{{ $surat->user->name }}</h6>
                                                    <small class="text-muted">{{ $surat->user->username }}</small> | 
                                                    <small class="text-muted">{{ $surat->user->kode_prodi }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-light-primary">{{ $surat->nomor_surat ?? 'Belum Digenerate' }}</span>
                                        </td>
                                        <td>{{ $surat->jenisSurat->nama_surat }}</td>
                                        <td>{{ \Carbon\Carbon::parse($surat->updated_at)->translatedFormat('d F Y') }}
                                        </td>
                                        <td>
                                            <span class="badge bg-success">Selesai</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <!-- Tombol Detail -->
                                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                    data-bs-target="#detailModal-{{ $surat->id }}" title="Lihat Detail">
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                                <!-- Tombol Cetak PDF (Admin juga bisa cetak/download) -->
                                                <!-- Pastikan route 'surat.cetak-pdf' bisa diakses oleh admin/role terkait -->
                                                <a href="{{ route('surat.cetak-pdf', $surat->id) }}" target="_blank"
                                                    class="btn btn-sm btn-danger" title="Cetak PDF">
                                                    <i class="bi bi-file-earmark-pdf"></i>
                                                </a>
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

<!-- Modal Detail Loop -->
@foreach ($pengajuans as $surat)
<div class="modal fade" id="detailModal-{{ $surat->id }}" tabindex="-1" aria-labelledby="detailModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Surat Selesai</h5>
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
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="35%">Nomor Surat</th>
                                <td>: <strong>{{ $surat->nomor_surat }}</strong></td>
                            </tr>
                            <tr>
                                <th>Tgl. Pengajuan</th>
                                <td>: {{ \Carbon\Carbon::parse($surat->tanggal_pengajuan)->translatedFormat('d F Y') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Tgl. Selesai</th>
                                <td>: {{ \Carbon\Carbon::parse($surat->updated_at)->translatedFormat('d F Y') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    <h6>Keperluan:</h6>
                    <p class="text-muted p-2 bg-light rounded">{{ $surat->keperluan }}</p>
                </div>

                @if ($surat->data_tambahan)
                <div class="mt-3">
                    <h6>Data Tambahan:</h6>
                    <ul class="list-group list-group-flush">
                        @foreach ($surat->data_tambahan as $key => $value)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-1">
                            <span>{{ Str::title(str_replace('_', ' ', $key)) }}</span>
                            <span class="fw-bold">{{ $value }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if ($surat->file_pendukung)
                <div class="mt-3">
                    <h6>File Pendukung:</h6>
                    <a href="{{ Storage::url($surat->file_pendukung) }}" target="_blank"
                        class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-download"></i> Lihat / Download File
                    </a>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="{{ route('surat.cetak-pdf', $surat->id) }}" target="_blank" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Cetak Ulang
                </a>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection