@extends('admin.partials.layout')
@section('title', 'Edit Tendik')

@section('content')
<div id="main">
    <div class="page-heading">
        <h3>Edit Tenaga Kependidikan</h3>
    </div>
    <div class="page-content">
        <section class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Form Edit Tendik</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.user.tendik.update', $tendik->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" value="{{ $tendik->name }}"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Username / NIP / NIK</label>
                                    <input type="text" name="username" class="form-control"
                                        value="{{ $tendik->username }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ $tendik->email }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tempat, Tanggal Lahir</label>
                                    <input type="text" name="ttl" class="form-control" value="{{ $tendik->ttl }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" name="alamat" class="form-control" value="{{ $tendik->alamat }}">
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">Update Data</button>
                                <a href="{{ route('admin.user.tendik.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection