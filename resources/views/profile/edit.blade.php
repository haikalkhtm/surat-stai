@extends('partials.layout')
{{-- Pastikan ini mengarah ke layout frontend utama Anda --}}

@section('title', 'Profil Saya')

@section('content')
<main class="main">
    <section class="hero section dark-background" style="min-height: 100vh;">
        <div class="container" style="padding-top: 100px;">
            <div class="section-title" data-aos="fade-up">
                <h2>Profil Saya</h2>
                <p>Kelola informasi pribadi dan keamanan akun Anda di sini.</p>
            </div>

            {{-- Menampilkan Notifikasi Success / Warning --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible show fade" data-aos="fade-up" data-aos-delay="100">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('warning'))
            <div class="alert alert-warning alert-dismissible show fade" data-aos="fade-up" data-aos-delay="100">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible show fade" data-aos="fade-up" data-aos-delay="100">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="200">
                <div class="col-lg-8">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body p-5">

                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <h5 class="mb-4 text-primary fw-bold"><i class="bi bi-person-lines-fill me-2"></i>Data Diri</h5>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nama Lengkap</label>
                                        <input type="text" name="name" class="form-control bg-light" value="{{ old('name', $user->name) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Username / NIM</label>
                                        <input type="text" class="form-control bg-light" value="{{ $user->username }}" readonly disabled title="Username tidak dapat diubah">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Email</label>
                                        <input type="email" name="email" class="form-control bg-light" value="{{ $user->email }}">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Tempat, Tanggal Lahir (TTL) <span class="text-danger">*</span></label>
                                        <input type="text" name="ttl" class="form-control" value="{{ old('ttl', $user->ttl) }}" placeholder="Contoh: Pekanbaru, 20 Januari 2000" required>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Alamat Domisili</label>
                                        <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap saat ini">{{ old('alamat', $user->alamat) }}</textarea>
                                    </div>
                                </div>

                                {{-- Khusus Mahasiswa --}}
                                @if($user->role == 'mahasiswa')
                                <h5 class="mb-4 text-primary fw-bold border-top pt-4"><i class="bi bi-mortarboard-fill me-2"></i>Data Akademik</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Program Studi</label>
                                        <input type="text" class="form-control bg-light" value="{{ $user->program_study }}" readonly disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Kode Prodi</label>
                                        <input type="text" class="form-control bg-light" value="{{ $user->kode_prodi }}" readonly disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Angkatan</label>
                                        <input type="text" class="form-control bg-light" value="{{ $user->angkatan }}" readonly disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Keterangan</label>
                                        <input type="text" class="form-control bg-light" value="{{ $user->keterangan }}" readonly disabled>
                                    </div>
                                </div>
                                @endif

                                <h5 class="mb-4 text-primary fw-bold border-top pt-4"><i class="bi bi-shield-lock-fill me-2"></i>Keamanan Akun (Reset Password)</h5>
                                <div class="alert alert-info py-2 small">
                                    <i class="bi bi-info-circle me-1"></i> Biarkan kosong jika tidak ingin mengubah password.
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Password Baru</label>
                                        <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                                    </div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                                    <a href="/" class="btn btn-light me-md-2">Batal</a>
                                    <button type="submit" class="btn btn-primary px-5">Simpan Perubahan</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
</main>

@endsection