@extends('partials.layout')
@section('title', 'Surat Saya')

@push('styles')
{{-- 1. Tambahkan CSS DataTables --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

{{-- CSS Timeline (Tetap dipertahankan) --}}
<style>
    /* ... style timeline Anda sebelumnya ... */
    .timeline {
        list-style: none;
        padding: 0;
        position: relative;
    }

    .timeline:before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 3px;
        background: #e9ecef;
        left: 20px;
        margin-left: -1.5px;
    }

    .timeline-item {
        margin-bottom: 20px;
        position: relative;
        padding-left: 45px;
    }

    .timeline-icon {
        position: absolute;
        left: 20px;
        transform: translateX(-50%);
        background-color: #6c757d;
        color: white;
        border-radius: 50%;
        width: 2.2rem;
        height: 2.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .timeline-item.success .timeline-icon {
        background-color: #198754;
    }

    .timeline-item.warning .timeline-icon {
        background-color: #ffc107;
    }

    .timeline-item.danger .timeline-icon {
        background-color: #dc3545;
    }

    .timeline-body {
        background: #f8f9fa;
        border-radius: .25em;
        padding: 15px;
        border: 1px solid #dee2e6;
    }

    .timeline-title {
        font-weight: bold;
        font-size: 1.1rem;
    }
</style>
@endpush

@section('content')
<main class="main">
    <section class="hero section dark-background" style="min-height: 100vh;">
        <div class="container" style="padding-top: 100px;">
            <div class="section-title" data-aos="fade-up">
                <h2>Daftar Pengajuan Surat Saya</h2>
                <p>Berikut adalah daftar surat yang pernah kamu ajukan beserta status prosesnya.</p>
            </div>

            <div class="card shadow rounded p-4 bg-white" data-aos="fade-up" data-aos-delay="200">
                <div class="table-responsive">
                    {{-- Tambahkan ID "myTable" untuk inisialisasi DataTables --}}
                    <table class="table table-hover table-bordered" id="myTable">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Nomor Surat</th>
                                <th>Jenis Surat</th>
                                <th>Status Terkini</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($surats as $index => $surat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $surat->nomor_surat ?? '-' }}</td>
                                <td>{{ $surat->jenisSurat->nama_surat }}</td>
                                <td>
                                    @php
                                    $statusClass = 'bg-secondary';
                                    if ($surat->status == 'Proses' || Str::contains($surat->status, 'Disetujui')) {
                                    $statusClass = 'bg-warning text-dark';
                                    } elseif ($surat->status == 'Selesai') {
                                    $statusClass = 'bg-success';
                                    } elseif ($surat->status == 'Ditolak') {
                                    $statusClass = 'bg-danger';
                                    }
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ $surat->status }}</span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $surat->id }}">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>

                                    @if ($surat->status == 'Selesai')
                                    <a href="{{ route('surat.cetak-pdf', $surat->id) }}" target="_blank"
                                        class="btn btn-sm btn-primary">
                                        <i class="bi bi-printer"></i> Cetak
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    @foreach ($surats as $surat)
    <div class="modal fade" id="detailModal{{ $surat->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $surat->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-black">Detail & Riwayat Verifikasi Surat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-black">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Informasi Pengajuan</h6>
                            <table class="table table-sm table-bordered">
                                @if($surat->nomor_surat)
                                <tr>
                                    <th style="width: 30%">Nomor Surat</th>
                                    <td>{{ $surat->nomor_surat }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th style="width: 30%">Jenis Surat</th>
                                    <td>{{ $surat->jenisSurat->nama_surat }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>{{ $surat->tanggal_pengajuan->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Keperluan</th>
                                    <td>{{ $surat->keperluan }}</td>
                                </tr>
                                @if($surat->jenisSurat->kode_surat == 'SKP' && $surat->data_tambahan)
                                <tr>
                                    <td colspan="2" class="text-center table-active"><strong>Data Penelitian</strong></td>
                                </tr>
                                <tr>
                                    <th>Judul</th>
                                    <td>{{ $surat->data_tambahan['judul_penelitian'] ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tempat</th>
                                    <td>{{ $surat->data_tambahan['tempat_penelitian'] ?? '-' }}</td>
                                </tr>
                                @endif
                                @if($surat->status == 'Ditolak' && $surat->catatan_penolakan)
                                <tr>
                                    <th>Catatan Penolakan</th>
                                    <td class="text-danger">{{ $surat->catatan_penolakan }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Riwayat Verifikasi</h6>
                            {{-- TIMELINE LOGIC (SAMA SEPERTI SEBELUMNYA) --}}
                            <ul class="timeline">
                                {{-- Ganti bagian Step 2 (Kaprodi) di dalam file surat/index.blade.php Anda dengan kode ini --}}

                                @php
                                $isRejected = $surat->status == 'Ditolak';
                                $tuApproved = Str::contains($surat->status, ['Disetujui TU', 'Disetujui Kaprodi', 'Selesai']);
                                $kaprodiApproved = Str::contains($surat->status, ['Disetujui Kaprodi', 'Selesai']);
                                $lektorApproved = $surat->status == 'Selesai';

                                // Logika Deteksi Jenis Surat
                                $isSKBP = ($surat->jenisSurat->kode_surat == 'SKBP');

                                // Penentuan Judul Step 2
                                $step2Title = $isSKBP ? 'Verifikasi Kepala Pustaka' : 'Verifikasi Kaprodi';
                                $step2Role = $isSKBP ? 'kepala_pustaka' : 'kaprodi';

                                $rejectedAt = null;
                                if($isRejected) {
                                $lastApproval = $surat->persetujuan->where('status', 'Ditolak')->first();
                                if($lastApproval) $rejectedAt = $lastApproval->role_approver;
                                }
                                @endphp

                                {{-- Step 1: Tata Usaha (Tetap Sama) --}}
                                <li class="timeline-item @if($isRejected && $rejectedAt == 'tata_usaha') danger @elseif($tuApproved) success @elseif($surat->status == 'Proses') warning @endif">
                                    <span class="timeline-icon"><i class="bi bi-person-check-fill"></i></span>
                                    <div class="timeline-body">
                                        <div class="timeline-title">Verifikasi Tata Usaha</div>
                                        <p class="mb-0 small">
                                            @if($isRejected && $rejectedAt == 'tata_usaha') Ditolak
                                            @elseif($tuApproved) Disetujui
                                            @else Menunggu Persetujuan
                                            @endif
                                        </p>
                                    </div>
                                </li>

                                {{-- Step 2: DINAMIS (Kaprodi atau Kepala Pustaka) --}}
                                <li class="timeline-item @if($isRejected && $rejectedAt == $step2Role) danger @elseif($kaprodiApproved) success @elseif($tuApproved) warning @endif">
                                    <span class="timeline-icon">
                                        <i class="bi {{ $isSKBP ? 'bi-book-half' : 'bi-person-video3' }}"></i>
                                    </span>
                                    <div class="timeline-body">
                                        <div class="timeline-title">{{ $step2Title }}</div>
                                        <p class="mb-0 small">
                                            @if($isRejected && $rejectedAt == $step2Role) Ditolak
                                            @elseif($kaprodiApproved) Disetujui
                                            @elseif($tuApproved) Menunggu Persetujuan
                                            @else Menunggu tahap sebelumnya
                                            @endif
                                        </p>
                                    </div>
                                </li>

                                {{-- Step 3: Lektor (Tetap Sama) --}}
                                <li class="timeline-item @if($isRejected && $rejectedAt == 'lektor') danger @elseif($lektorApproved) success @elseif($kaprodiApproved) warning @endif">
                                    <span class="timeline-icon"><i class="bi bi-person-workspace"></i></span>
                                    <div class="timeline-body">
                                        <div class="timeline-title">Verifikasi Ketua STAI</div>
                                        <p class="mb-0 small">
                                            @if($isRejected && $rejectedAt == 'lektor') Ditolak
                                            @elseif($lektorApproved) Disetujui
                                            @elseif($kaprodiApproved) Menunggu Persetujuan
                                            @else Menunggu tahap sebelumnya
                                            @endif
                                        </p>
                                    </div>
                                </li>

                                {{-- Step 4: Selesai --}}
                                <li class="timeline-item @if($lektorApproved) success @endif">
                                    <span class="timeline-icon"><i class="bi bi-check-circle-fill"></i></span>
                                    <div class="timeline-body">
                                        <div class="timeline-title">Selesai</div>
                                        <p class="mb-0 small">
                                            @if($lektorApproved)
                                            Surat siap diunduh.
                                            @else
                                            Proses belum selesai.
                                            @endif
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

</main>
@endsection

@push('scripts')
{{-- 2. Tambahkan JS DataTables & jQuery --}}
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi DataTable pada tabel dengan ID "myTable"
        $('#myTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json" // Bahasa Indonesia
            }
        });
    });

    // Script Logic Modal Pengajuan (Sama seperti sebelumnya)
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('.open-form');
        const modalElement = document.getElementById('modalPengajuan');
        const modal = new bootstrap.Modal(modalElement);

        buttons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const jenisId = this.getAttribute('data-id');
                const jenisNama = this.getAttribute('data-nama');
                const jenisKode = this.getAttribute('data-kode');

                document.getElementById('jenisSuratId').value = jenisId;
                document.getElementById('jenisSuratNama').value = jenisNama;
                document.getElementById('jenisSuratKode').value = jenisKode;

                const formPenelitian = document.getElementById('form_penelitian_modal');
                const judulInput = document.getElementById('judul_penelitian');
                const tempatInput = document.getElementById('tempat_penelitian');
                const pembimbing1Input = document.getElementById('pembimbing_1');

                if (jenisKode === 'SKP') {
                    formPenelitian.style.display = 'block';
                    judulInput.required = true;
                    tempatInput.required = true;
                    pembimbing1Input.required = true;
                } else {
                    formPenelitian.style.display = 'none';
                    judulInput.required = false;
                    tempatInput.required = false;
                    pembimbing1Input.required = false;
                }
                modal.show();
            });
        });

        modalElement.addEventListener('hidden.bs.modal', function() {
            document.querySelector('#modalPengajuan form').reset();
            document.getElementById('form_penelitian_modal').style.display = 'none';
        });
    });
</script>
@endpush