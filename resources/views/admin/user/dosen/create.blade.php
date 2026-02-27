@extends('admin.partials.layout')
@section('title', 'Tambah Dosen')

@section('content')
<div id="main">
    <div class="page-heading">
        <h3>Tambah Dosen</h3>
    </div>
    <div class="page-content">
        <section class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Form Tambah Dosen</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.user.dosen.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap & Gelar</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">NIDN (Username)</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tempat, Tanggal Lahir</label>
                                    <input type="text" name="ttl" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" name="alamat" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Program Studi</label>
                                    <select name="program_study" class="form-control" required>
                                        <option value="">-- Pilih Prodi --</option>
                                        <option value="Pendidikan Agama Islam">Pendidikan Agama Islam</option>
                                        <option value="Ekonomi Syariah">Ekonomi Syariah</option>
                                        <option value="Perbankan Syariah">Perbankan Syariah</option>
                                        <option value="Pendidikan Guru MI">Pendidikan Guru MI</option>
                                        <option value="Pendidikan Islam Anak Usia Dini">Pendidikan Islam Anak Usia Dini
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kode Prodi (Singkatan)</label>
                                    <input type="text" name="kode_prodi" class="form-control"
                                        placeholder="Contoh: PAI, ES, PS" required>
                                    <small class="text-muted">Wajib diisi agar surat menyurat terfilter dengan
                                        benar.</small>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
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