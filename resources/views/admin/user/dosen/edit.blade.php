@extends('admin.partials.layout')
@section('title', 'Edit Dosen')

@section('content')
<div id="main">
    <div class="page-heading">
        <h3>Edit Dosen</h3>
    </div>
    <div class="page-content">
        <section class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Form Edit Dosen</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.user.dosen.update', $dosen->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap & Gelar</label>
                                    <input type="text" name="name" class="form-control" value="{{ $dosen->name }}"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">NIDN (Username)</label>
                                    <input type="text" name="username" class="form-control"
                                        value="{{ $dosen->username }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ $dosen->email }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tempat, Tanggal Lahir</label>
                                    <input type="text" name="ttl" class="form-control" value="{{ $dosen->ttl }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" name="alamat" class="form-control" value="{{ $dosen->alamat }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Program Studi</label>
                                    <select name="program_study" class="form-control" required>
                                        <option value="">-- Pilih Prodi --</option>
                                        <option value="Pendidikan Agama Islam"
                                            {{ $dosen->program_study == 'Pendidikan Agama Islam' ? 'selected' : '' }}>
                                            Pendidikan Agama Islam</option>
                                        <option value="Ekonomi Syariah"
                                            {{ $dosen->program_study == 'Ekonomi Syariah' ? 'selected' : '' }}>Ekonomi
                                            Syariah</option>
                                        <option value="Perbankan Syariah"
                                            {{ $dosen->program_study == 'Perbankan Syariah' ? 'selected' : '' }}>
                                            Perbankan Syariah</option>
                                        <option value="Pendidikan Guru MI"
                                            {{ $dosen->program_study == 'Pendidikan Guru MI' ? 'selected' : '' }}>
                                            Pendidikan Guru MI</option>
                                        <option value="Pendidikan Islam Anak Usia Dini"
                                            {{ $dosen->program_study == 'Pendidikan Islam Anak Usia Dini' ? 'selected' : '' }}>
                                            Pendidikan Islam Anak Usia Dini</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kode Prodi (Singkatan)</label>
                                    <input type="text" name="kode_prodi" class="form-control"
                                        value="{{ $dosen->kode_prodi }}" required>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">Update Data</button>
                                <a href="{{ route('admin.user.dosen.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection