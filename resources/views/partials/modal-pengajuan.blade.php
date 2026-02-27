{{-- MODAL PENGAJUAN --}}
<div class="modal fade" id="modalPengajuan" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('welcome.surat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Formulir Pengajuan Surat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-black">
                    <input type="hidden" name="jenis_surat_id" id="jenisSuratId">
                    <input type="hidden" id="jenisSuratKode">

                    <div class="mb-3">
                        <label class="form-label">Jenis Surat</label>
                        <input type="text" id="jenisSuratNama" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="keperluan" class="form-label">Keperluan</label>
                        <textarea name="keperluan" id="keperluan" class="form-control" required></textarea>
                    </div>

                    {{-- Dynamic Section for Research Letter (SKP) --}}
                    <div id="form_penelitian_modal" style="display: none;" class="border p-3 mb-3 rounded bg-light">
                        <h6 class="mb-3">Data Tambahan untuk Surat Penelitian</h6>
                        <div class="mb-3">
                            <label for="judul_penelitian" class="form-label">Judul Penelitian/Skripsi</label>
                            <textarea class="form-control" name="data_tambahan[judul_penelitian]" id="judul_penelitian" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="tempat_penelitian" class="form-label">Tujuan / Tempat Penelitian</label>
                            <input type="text" class="form-control" name="data_tambahan[tempat_penelitian]" id="tempat_penelitian">
                        </div>
                        <div class="mb-3">
                            <label for="pembimbing_1" class="form-label">Dosen Pembimbing 1</label>
                            <select class="form-select" name="data_tambahan[pembimbing_1]" id="pembimbing_1">
                                <option value="" selected disabled>-- Pilih Dosen Pembimbing 1 --</option>
                                @if(isset($dosenProdi) && count($dosenProdi) > 0)
                                    @foreach($dosenProdi as $dosen)
                                        <option value="{{ $dosen->name }}">{{ $dosen->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="pembimbing_2" class="form-label">Dosen Pembimbing 2 (Opsional)</label>
                            <select class="form-select" name="data_tambahan[pembimbing_2]" id="pembimbing_2">
                                <option value="" selected>-- Pilih Dosen Pembimbing 2 (Jika Ada) --</option>
                                @if(isset($dosenProdi) && count($dosenProdi) > 0)
                                    @foreach($dosenProdi as $dosen)
                                        <option value="{{ $dosen->name }}">{{ $dosen->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="file_pendukung" class="form-label">File Pendukung (Opsional)</label>
                        <input class="form-control" type="file" name="file_pendukung" id="file_pendukung">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Ajukan</button>
                </div>
            </div>
        </form>
    </div>
</div>