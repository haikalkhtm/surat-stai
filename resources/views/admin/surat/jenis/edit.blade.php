@extends('admin.partials.layout')
@section('title', 'Edit Jenis Surat: ' . $jenisSurat->nama_surat)

{{-- Style khusus untuk Accordion agar bersih tanpa border bawaan template --}}
@push('styles')
<style>
    .accordion-button {
        background-color: transparent !important;
        box-shadow: none !important;
        border: none !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        color: #444 !important;
        font-weight: 600;
    }

    .accordion-body {
        padding-left: 0 !important;
        padding-right: 0 !important;
        padding-top: 0 !important;
    }

    .accordion-item {
        border: none !important;
        background-color: transparent !important;
    }
</style>
@endpush

@section('content')
<div id="main">
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Edit Jenis Surat Dinamis</h3>
                    <p class="text-subtitle text-muted">Perbarui konfigurasi template untuk surat <strong>{{ $jenisSurat->nama_surat }}</strong>.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="page-content">
        <form action="{{ route('admin.surat.jenis.update', $jenisSurat->id) }}" method="POST">
            @csrf
            @method('PUT')
            <section class="row">
                {{-- KOLOM KIRI: FORMULIR UTAMA --}}
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title">Edit Template</h4>
                            <a href="{{ route('admin.surat.jenis.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                        </div>
                        <div class="card-body">
                            {{-- BAGIAN 1: INFORMASI DASAR --}}
                            <h5 class="mb-3 text-primary border-bottom pb-2"><i class="bi bi-info-circle me-2"></i>1. Informasi Dasar</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nama Surat <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_surat" class="form-control" value="{{ $jenisSurat->nama_surat }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Kode Surat</label>
                                    <input type="text" name="kode_surat" class="form-control" value="{{ $jenisSurat->kode_surat }}">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-bold">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="2">{{ $jenisSurat->deskripsi }}</textarea>
                                </div>
                            </div>

                            {{-- BAGIAN 2: FORMAT PENOMORAN --}}
                            <h5 class="mt-4 mb-3 text-primary border-bottom pb-2"><i class="bi bi-hash me-2"></i>2. Format Penomoran</h5>
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-bold">Format Nomor Surat</label>
                                    <input type="text" name="format_nomor" class="form-control" value="{{ $jenisSurat->format_nomor }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Urutan Mulai (Offset)</label>
                                    <input type="number" name="offset_nomor" class="form-control" value="{{ $jenisSurat->offset_nomor }}">
                                </div>
                            </div>

                            {{-- BAGIAN 3: TEKS SURAT --}}
                            <h5 class="mt-4 mb-3 text-primary border-bottom pb-2"><i class="bi bi-file-text me-2"></i>3. Narasi Surat</h5>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kalimat Pembuka</label>
                                <textarea name="kalimat_pembuka" class="form-control" rows="2">{{ $jenisSurat->kalimat_pembuka }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kalimat Penghubung</label>
                                <textarea name="kalimat_penghubung" class="form-control" rows="2">{{ $jenisSurat->kalimat_penghubung }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Paragraf Isi</label>
                                <textarea name="paragraf_isi" class="form-control" rows="4">{{ $jenisSurat->paragraf_isi }}</textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Kalimat Penutup</label>
                                    <textarea name="kalimat_penutup" class="form-control" rows="2">{{ $jenisSurat->kalimat_penutup }}</textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Jabatan Penandatangan</label>
                                    <input type="text" name="jabatan_penandatangan" class="form-control" value="{{ $jenisSurat->jabatan_penandatangan }}">
                                </div>
                            </div>

                            {{-- BAGIAN 4: FORM TAMBAHAN --}}
                            <h5 class="mt-4 mb-3 text-primary border-bottom pb-2"><i class="bi bi-list-check me-2"></i>4. Form Tambahan (Diisi Mahasiswa)</h5>
                            <div class="table-responsive mb-2">
                                <table class="table table-bordered table-sm" id="table-form-fields">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Label</th>
                                            <th>Nama Variabel</th>
                                            <th>Jenis</th>
                                            <th width="50px"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($jenisSurat->form_fields ?? [] as $index => $field)
                                        <tr id="row-form-fields-old-{{ $index }}">
                                            <td><input type="text" name="form_fields[{{ $index }}][label]" value="{{ $field['label'] ?? '' }}" class="form-control form-control-sm" required></td>
                                            <td><input type="text" name="form_fields[{{ $index }}][name]" value="{{ $field['name'] ?? '' }}" class="form-control form-control-sm" required></td>
                                            <td>
                                                <select name="form_fields[{{ $index }}][type]" class="form-select form-select-sm">
                                                    <option value="text" {{ ($field['type'] ?? '') == 'text' ? 'selected' : '' }}>Singkat</option>
                                                    <option value="textarea" {{ ($field['type'] ?? '') == 'textarea' ? 'selected' : '' }}>Panjang</option>
                                                    <option value="date" {{ ($field['type'] ?? '') == 'date' ? 'selected' : '' }}>Tanggal</option>
                                                </select>
                                            </td>
                                            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow('row-form-fields-old-{{ $index }}')"><i class="bi bi-trash"></i></button></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="addRow('form-fields')">+ Tambah Field</button>

                            {{-- BAGIAN 5 & 6: TABEL PIHAK --}}
                            <div class="row mt-4">
                                <div class="col-md-12 mb-4">
                                    <h5 class="text-primary border-bottom pb-2"><i class="bi bi-person-badge me-2"></i>5. Tabel Pihak Pertama (Pimpinan)</h5>
                                    <table class="table table-bordered table-sm" id="table-pihak-pertama">
                                        <thead>
                                            <tr>
                                                <th>Label</th>
                                                <th>Sumber</th>
                                                <th>Field</th>
                                                <th width="50px"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($jenisSurat->pihak_pertama_fields ?? [] as $index => $field)
                                            <tr id="row-pihak-pertama-old-{{ $index }}">
                                                <td><input type="text" name="pihak_pertama_fields[{{ $index }}][label]" value="{{ $field['label'] ?? '' }}" class="form-control form-control-sm" required></td>
                                                <td>
                                                    <select name="pihak_pertama_fields[{{ $index }}][sumber]" class="form-select form-select-sm">
                                                        <option value="lektor" {{ ($field['sumber'] ?? '') == 'lektor' ? 'selected' : '' }}>Lektor</option>
                                                        <option value="statis" {{ ($field['sumber'] ?? '') == 'statis' ? 'selected' : '' }}>Teks Bebas</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" name="pihak_pertama_fields[{{ $index }}][field]" value="{{ $field['field'] ?? '' }}" class="form-control form-control-sm" required></td>
                                                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow('row-pihak-pertama-old-{{ $index }}')"><i class="bi bi-trash"></i></button></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="addRow('pihak-pertama')">+ Tambah Baris</button>
                                </div>
                                <div class="col-md-12">
                                    <h5 class="text-primary border-bottom pb-2"><i class="bi bi-people me-2"></i>6. Tabel Pihak Kedua (Mahasiswa)</h5>
                                    <table class="table table-bordered table-sm" id="table-pihak-kedua">
                                        <thead>
                                            <tr>
                                                <th>Label</th>
                                                <th>Sumber</th>
                                                <th>Field</th>
                                                <th width="50px"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($jenisSurat->pihak_kedua_fields ?? [] as $index => $field)
                                            <tr id="row-pihak-kedua-old-{{ $index }}">
                                                <td><input type="text" name="pihak_kedua_fields[{{ $index }}][label]" value="{{ $field['label'] ?? '' }}" class="form-control form-control-sm" required></td>
                                                <td>
                                                    <select name="pihak_kedua_fields[{{ $index }}][sumber]" class="form-select form-select-sm">
                                                        <option value="mahasiswa" {{ ($field['sumber'] ?? '') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                                        <option value="data_tambahan" {{ ($field['sumber'] ?? '') == 'data_tambahan' ? 'selected' : '' }}>Form Tambahan</option>
                                                        <option value="statis" {{ ($field['sumber'] ?? '') == 'statis' ? 'selected' : '' }}>Teks Bebas</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" name="pihak_kedua_fields[{{ $index }}][field]" value="{{ $field['field'] ?? '' }}" class="form-control form-control-sm" required></td>
                                                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow('row-pihak-kedua-old-{{ $index }}')"><i class="bi bi-trash"></i></button></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="addRow('pihak-kedua')">+ Tambah Baris</button>
                                </div>
                            </div>

                            <div class="mt-5 p-3 bg-light rounded text-end">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save me-2"></i>Perbarui Jenis Surat</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: CARD PANDUAN --}}
                <div class="col-md-4">
                    <div class="card sticky-top" style="top: 20px;">
                        <div class="card-header bg-info">
                            <h4 class="card-title text-white m-0"><i class="bi bi-question-circle me-2"></i>Bantuan</h4>
                        </div>
                        <div class="card-body">
                            <div class="accordion accordion-flush" id="panduan">
                                <div class="accordion-item">
                                    <p class="accordion-header my-2"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#p1"><i class="bi bi-hash me-2 text-info"></i> Penomoran</button></p>
                                    <div id="p1" class="accordion-collapse collapse show">
                                        <div class="accordion-body small text-muted"><code>{nomor}</code>, <code>{prodi}</code>, <code>{kode}</code>, <code>{bulan}</code>, <code>{tahun}</code>.</div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <p class="accordion-header my-2"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p2"><i class="bi bi-type me-2 text-info"></i> Narasi Dinamis</button></p>
                                    <div id="p2" class="accordion-collapse collapse show">
                                        <div class="accordion-body small text-muted">Tag <b>[TAHUN]</b> (2026) & <b>[TAHUN_DEPAN]</b> (2027).</div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <p class="accordion-header my-2"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p3"><i class="bi bi-database me-2 text-info"></i> Field DB</button></p>
                                    <div id="p3" class="accordion-collapse collapse show">
                                        <div class="accordion-body small text-muted"><code>name</code>, <code>username</code>, <code>ttl</code>, <code>program_study</code>, <code>alamat</code>.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-warning mt-3 small"><i class="bi bi-exclamation-triangle"></i> Nama Variabel di bagian 4 dilarang menggunakan spasi!</div>
                        </div>
                    </div>
                </div>
            </section>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let counters = {
        'form-fields': 100,
        'pihak-pertama': 100,
        'pihak-kedua': 100
    };

    function addRow(tableId) {
        let index = counters[tableId]++;
        let tbody = document.querySelector(`#table-${tableId} tbody`);
        let html = '';
        if (tableId === 'form-fields') {
            html = `<tr id="row-${tableId}-${index}"><td><input type="text" name="form_fields[${index}][label]" class="form-control form-control-sm" required></td><td><input type="text" name="form_fields[${index}][name]" class="form-control form-control-sm" required></td><td><select name="form_fields[${index}][type]" class="form-select form-select-sm"><option value="text">Singkat</option><option value="textarea">Panjang</option><option value="date">Tgl</option></select></td><td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow('row-${tableId}-${index}')"><i class="bi bi-trash"></i></button></td></tr>`;
        } else if (tableId === 'pihak-pertama') {
            html = `<tr id="row-${tableId}-${index}"><td><input type="text" name="pihak_pertama_fields[${index}][label]" class="form-control form-control-sm" required></td><td><select name="pihak_pertama_fields[${index}][sumber]" class="form-select form-select-sm"><option value="lektor">Lektor</option><option value="statis">Teks</option></select></td><td><input type="text" name="pihak_pertama_fields[${index}][field]" class="form-control form-control-sm" required></td><td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow('row-${tableId}-${index}')"><i class="bi bi-trash"></i></button></td></tr>`;
        } else if (tableId === 'pihak-kedua') {
            html = `<tr id="row-${tableId}-${index}"><td><input type="text" name="pihak_kedua_fields[${index}][label]" class="form-control form-control-sm" required></td><td><select name="pihak_kedua_fields[${index}][sumber]" class="form-select form-select-sm"><option value="mahasiswa">Mhs</option><option value="data_tambahan">Form</option><option value="statis">Bebas</option></select></td><td><input type="text" name="pihak_kedua_fields[${index}][field]" class="form-control form-control-sm" required></td><td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow('row-${tableId}-${index}')"><i class="bi bi-trash"></i></button></td></tr>`;
        }
        tbody.insertAdjacentHTML('beforeend', html);
    }

    function removeRow(rowId) {
        document.getElementById(rowId).remove();
    }
</script>
@endpush