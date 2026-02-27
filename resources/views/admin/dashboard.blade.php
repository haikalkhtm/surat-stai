@extends('admin.partials.layout')
@section('title', 'Dashboard')
@section('content')
<div id="main">

    <div class="page-heading">
        <h3>Dashboard</h3>
        <p class="text-subtitle text-muted">Ringkasan aktivitas surat menyurat Akademik.</p>
    </div>

    <div class="page-content">

        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-4">
                            <div class="avatar avatar-xl bg-primary">
                                <span class="avatar-content">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                        </div>
                        <div>
                            <h5 class="font-bold">Selamat Datang, {{ Auth::user()->name }}!</h5>
                            <p class="text-muted mb-0">
                                Anda login sebagai <span
                                    class="badge bg-light-primary text-primary">{{ ucfirst(Auth::user()->role) }}</span>
                                @if(Auth::user()->kode_prodi)
                                - Program Studi: <strong>{{ Auth::user()->kode_prodi }}</strong>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-heading">
            <h4>Statistik Surat</h4>
        </div>

        <section class="row">
            <div class="col-12">
                <div class="row">

                    {{--
                        LOGIKA TAMPILAN:
                        Jika Role = Kaprodi, hanya tampilkan Pending & Rejected.
                        Jika Role != Kaprodi, tampilkan semua (Pending, Processed, Completed, Rejected).
                    --}}

                    <div class="col-6 {{ $role == 'kaprodi' ? 'col-lg-3' : 'col-lg-3' }} col-md-3">
                        <div class="card shadow-sm">
                            <div class="card-body px-3 py-4-5">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="stats-icon purple">
                                            <i class="bi bi-envelope-exclamation-fill"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-muted font-semibold">
                                            @if($role == 'mahasiswa') Menunggu Verifikasi
                                            @elseif($role == 'kaprodi' || $role == 'lektor') Perlu Persetujuan
                                            @else Permintaan Baru
                                            @endif
                                        </h6>
                                        <h6 class="font-extrabold mb-0">{{ $pending }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- JIKA BUKAN KAPRODI, TAMPILKAN Processed & Completed --}}
                    @if($role != 'kaprodi')
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-3 py-4-5">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="stats-icon blue">
                                            <i class="bi bi-hourglass-split"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-muted font-semibold">Sedang Diproses</h6>
                                        <h6 class="font-extrabold mb-0">{{ $processed }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-3 py-4-5">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="stats-icon green">
                                            <i class="bi bi-check-circle-fill"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-muted font-semibold">Surat Selesai</h6>
                                        <h6 class="font-extrabold mb-0">{{ $completed }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="col-6 {{ $role == 'kaprodi' ? 'col-lg-3' : 'col-lg-3' }} col-md-3">
                        <div class="card shadow-sm">
                            <div class="card-body px-3 py-4-5">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="stats-icon red">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-muted font-semibold">Ditolak</h6>
                                        <h6 class="font-extrabold mb-0">{{ $rejected }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        @if(in_array(auth()->user()->role, ['tendik', 'super-admin']))
        <div class="page-heading mt-4">
            <h4>Statistik Pengguna</h4>
        </div>
        <section class="row">
            <div class="col-12">
                <div class="row">
                    <div class="col-6 col-lg-4 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-3 py-4-5">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="stats-icon bg-info">
                                            <i class="bi bi-people-fill text-white"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-muted font-semibold">Total Mahasiswa</h6>
                                        <h6 class="font-extrabold mb-0">{{ $totalMahasiswa }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-4 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-3 py-4-5">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="stats-icon bg-success">
                                            <i class="bi bi-person-badge-fill text-white"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-muted font-semibold">Total Dosen</h6>
                                        <h6 class="font-extrabold mb-0">{{ $totalDosen }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-4 col-md-6">
                        <div class="card shadow-sm">
                            <div class="card-body px-3 py-4-5">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="stats-icon bg-secondary">
                                            <i class="bi bi-person-gear text-white"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-muted font-semibold">Total Tendik</h6>
                                        <h6 class="font-extrabold mb-0">{{ $totalTendik }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

    </div>
</div>
@endsection