<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="/" class="logo d-flex align-items-center me-auto">
            <img src="{{ asset('img/logo.png') }}" alt="Logo">
            <h1 style="font-size: .8rem;">STAI Sulthan Syarif Hasyim <br> Siak Sri Indrapura Riau</h1>
        </a>

        {{-- ======================================================= --}}
        {{-- LOGIKA CEK PROFIL (UPDATED FOR NEW USER MODEL) --}}
        {{-- ======================================================= --}}
        @php
        $profileBelumLengkap = false;

        if (Auth::check() && Auth::user()->role == 'mahasiswa') {
        $u = Auth::user();
        // Check new fields from your User model
        if (empty($u->ttl) || empty($u->alamat)) {
        $profileBelumLengkap = true;
        }
        }
        @endphp

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Beranda<br></a></li>
                <li><a href="{{ route('surat.index') }}" class="{{ request()->routeIs('surat.index') ? 'active' : '' }}">Lihat Surat<br></a></li>

                <li class="dropdown">
                    <a href="#"><span>Surat</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        @if(isset($jenisSurats))
                        @foreach ($jenisSurats as $jenis)
                        <li>
                            @if($profileBelumLengkap)
                            <a href="#" class="alert-profile text-danger text-start d-block">
                                <i class="bi bi-exclamation-circle me-1"></i> Ajukan {{ $jenis->nama_surat }}
                            </a>
                            @else
                            {{-- INI TOMBOL PEMICU MODAL --}}
                            <a href="#" class="open-form"
                                data-id="{{ $jenis->id }}"
                                data-nama="{{ $jenis->nama_surat }}"
                                data-kode="{{ $jenis->kode_surat }}"> {{-- Penting: data-kode --}}
                                Ajukan {{ $jenis->nama_surat }}
                            </a>
                            @endif
                        </li>
                        @endforeach
                        @endif
                    </ul>
                </li>

                @auth
                <li><a href="{{ route('profile.edit') }}">Profil Saya</a></li>
                @endauth

                <li><a href="{{ url('/#about') }}">Tentang</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        @guest
        <a class="btn btn-getstarted" href="{{ url('login') }}">Login</a>
        @endguest

        @auth
        @if (auth()->user()->role == 'mahasiswa')
        <form action="{{ url('logout') }}" method="POST" class="m-0 p-0" id="logout-form">
            @csrf
            <button type="button" id="btn-logout" class="btn btn-getstarted">
                <i class="bi bi-box-arrow-right me-2"></i> <span>{{ auth()->user()->name }} | Logout</span>
            </button>
        </form>
        @else
        <a class="btn btn-getstarted" href="{{ route('dashboard.index') }}">Kembali Ke Dashboard</a>
        @endif
        @endauth

    </div>
</header>