<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('img/logo2.png') }}" class="w-100 h-100" alt="Logo">
                    </a>
                </div>
                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <hr>
            <p class="menu m-0">Hello, {{ Auth::user()->name }}</p>
            <p class="menu m-0"><small>Role: {{ Str::title(Auth::user()->role) }}</small></p>
            @if(Auth::user()->kode_prodi)
            <p class="menu m-0">
                <small>
                    Prodi: {{ Str::title(Auth::user()->program_study) }} | {{ strtoupper(Auth::user()->kode_prodi) }}
                </small>
            </p>
            @endif
            <hr>
            <ul class="menu">
                <li class="sidebar-title">Dashboard</li>
                <li class="sidebar-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    {{-- PERBAIKAN: Tambahkan d-flex align-items-center --}}
                    <a href="{{ url('admin/dashboard') }}" class="sidebar-link d-flex align-items-center">
                        <i class="bi bi-grid-fill me-2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                {{-- ============================================================== --}}
                {{-- MENU MASTER DATA --}}
                {{-- ============================================================== --}}
                @if (in_array(Auth::user()->role, ['tendik', 'super-admin']))
                <li class="sidebar-title">Master Data</li>

                <li class="sidebar-item has-sub {{ request()->is('admin/user*') ? 'active' : '' }}">
                    {{-- PERBAIKAN: Tambahkan d-flex align-items-center --}}
                    <a href="#" class="sidebar-link d-flex align-items-center">
                        <i class="bi bi-person-badge-fill me-2"></i>
                        <span>User</span>
                    </a>
                    <ul class="submenu" style="{{ request()->is('admin/user*') ? 'display: block;' : '' }}">
                        <li class="submenu-item {{ request()->is('admin/user/tendik') ? 'active' : '' }}">
                            <a href="{{ url('admin/user/tendik') }}">Tenaga Pendidik</a>
                        </li>
                        <li class="submenu-item {{ request()->is('admin/user/dosen') ? 'active' : '' }}">
                            <a href="{{ url('admin/user/dosen') }}">Dosen</a>
                        </li>
                        <li class="submenu-item {{ request()->is('admin/user/mahasiswa') ? 'active' : '' }}">
                            <a href="{{ url('admin/user/mahasiswa') }}">Mahasiswa</a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item has-sub {{ request()->is('admin/surat/jenis*') ? 'active' : '' }}">
                    {{-- PERBAIKAN: Tambahkan d-flex align-items-center --}}
                    <a href="#" class="sidebar-link d-flex align-items-center">
                        <i class="bi bi-file-earmark-spreadsheet-fill me-2"></i>
                        <span>Surat</span>
                    </a>
                    <ul class="submenu" style="{{ request()->is('admin/surat/jenis*') ? 'display: block;' : '' }}">
                        <li class="submenu-item {{ request()->is('admin/surat/jenis*') ? 'active' : '' }}">
                            <a href="{{ url('admin/surat/jenis') }}">Jenis Surat</a>
                        </li>
                    </ul>
                </li>
                @endif


                {{-- ============================================================== --}}
                {{-- MENU VERIFIKASI / VALIDASI --}}
                {{-- ============================================================== --}}
                @if (in_array(Auth::user()->role, ['tendik', 'super-admin','kaprodi','lektor']))
                <li class="sidebar-title">Verifikasi</li>
                @endif

                {{-- 1. Surat Masuk (Tendik) --}}
                @if (in_array(Auth::user()->role, ['tendik', 'super-admin']))
                <li class="sidebar-item {{ request()->is('admin/surat-masuk') ? 'active' : '' }}">
                    {{-- PERBAIKAN: Tambahkan d-flex align-items-center --}}
                    <a href="{{ route('admin.surat.masuk') }}" class="sidebar-link d-flex align-items-center">
                        <i class="bi bi-envelope-open-fill me-2"></i>
                        <span>Surat Masuk</span>
                    </a>
                </li>
                @endif

                {{-- 2. Verifikasi Kaprodi --}}
                @if (in_array(Auth::user()->role, ['kaprodi', 'super-admin','kepala_pustaka']))
                <li class="sidebar-item {{ request()->is('admin/proses/kaprodi') ? 'active' : '' }}">
                    {{-- PERBAIKAN: Tambahkan d-flex align-items-center --}}
                    <a href="{{ route('admin.surat.proses.kaprodi') }}" class="sidebar-link d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span>Verifikasi Surat</span>
                    </a>
                </li>
                @endif

                {{-- 3. Verifikasi Lektor --}}
                @if (in_array(Auth::user()->role, ['lektor', 'super-admin']))
                <li class="sidebar-item {{ request()->is('admin/proses/lektor') ? 'active' : '' }}">
                    {{-- PERBAIKAN: Tambahkan d-flex align-items-center --}}
                    <a href="{{ route('admin.surat.proses.lektor') }}" class="sidebar-link d-flex align-items-center">
                        <i class="bi bi-pen-fill me-2"></i>
                        <span>Verifikasi Lektor</span>
                    </a>
                </li>
                @endif


                {{-- ============================================================== --}}
                {{-- SURAT KELUAR --}}
                {{-- ============================================================== --}}
                @if (in_array(Auth::user()->role, ['lektor', 'super-admin','kaprodi','kepala_pustaka']))
                <li class="sidebar-item {{ request()->is('admin/surat-keluar') ? 'active' : '' }}">
                    {{-- PERBAIKAN: Tambahkan d-flex align-items-center --}}
                    <a href="{{ route('admin.surat.keluar') }}" class="sidebar-link d-flex align-items-center">
                        <i class="bi bi-envelope-fill me-2"></i>
                        <span>Surat Keluar</span>
                    </a>
                </li>
                @endif

                {{-- ============================================================== --}}
                {{-- PENGATURAN --}}
                {{-- ============================================================== --}}
                <li class="sidebar-title">Pengaturan</li>

                @if (in_array(Auth::user()->role, ['lektor', 'super-admin','kaprodi','kepala_pustaka']))
                <li class="sidebar-item {{ request()->is('admin/pengaturan/tanda-tangan') ? 'active' : '' }}">
                    {{-- PERBAIKAN: Tambahkan d-flex align-items-center --}}
                    <a href="{{ route('admin.tanda-tangan.index') }}" class="sidebar-link d-flex align-items-center">
                        <i class="bi bi-pen-fill me-2"></i>
                        <span>Tanda Tangan</span>
                    </a>
                </li>
                @endif

                <li class="sidebar-item">
                    <form action="{{ url('logout') }}" method="POST" class="m-0 p-0">
                        @csrf
                        {{-- Tombol Logout sudah benar karena sudah ada d-flex align-items-center --}}
                        <button type="submit" id="btn-logout"
                            class="sidebar-link border-0 bg-transparent w-100 text-start d-flex align-items-center">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <button class="sidebar-toggler btn x">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
</div>