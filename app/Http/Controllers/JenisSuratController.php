<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use Illuminate\Http\Request;

class JenisSuratController extends Controller
{
    // Menampilkan daftar jenis surat
    public function index()
    {
        $jenisSurat = JenisSurat::latest()->get();
        return view('admin.surat.jenis.index', compact('jenisSurat'));
    }

    // Menampilkan form tambah jenis surat
    public function create()
    {
        return view('admin.surat.jenis.create');
    }

    // Menyimpan data jenis surat baru
    public function store(Request $request)
    {
        // 1. Validasi semua field yang ada di tabel jenis_surats
        $validated = $request->validate([
            'nama_surat'            => 'required|string|max:255',
            'kode_surat'            => 'nullable|string|max:255', // Nullable karena akan digenerate otomatis
            'deskripsi'             => 'nullable|string',
            'template_file'         => 'nullable|string|max:255',
            
            // Kebutuhan Form & Penomoran
            'form_fields'           => 'nullable|array', 
            'format_nomor'          => 'nullable|string|max:255',
            'offset_nomor'          => 'nullable|integer',
            
            // Kebutuhan Isi Surat
            'kalimat_pembuka'       => 'nullable|string',
            'pihak_pertama_fields'  => 'nullable|array',
            'kalimat_penghubung'    => 'nullable|string',
            'pihak_kedua_fields'    => 'nullable|array',
            'paragraf_isi'          => 'nullable|string',
            'kalimat_penutup'       => 'nullable|string',
            'jabatan_penandatangan' => 'nullable|string|max:255',
        ]);

        // 2. Generate Otomatis Kode Surat (Ambil Huruf Depan dari Nama Surat)
        // Contoh: "Surat Keterangan Aktif Kuliah" menjadi "SKAK"
        if (empty($validated['kode_surat'])) {
            $words = explode(' ', $validated['nama_surat']);
            $kode = '';
            foreach ($words as $word) {
                if (preg_match('/[a-zA-Z]/', $word)) {
                    $kode .= strtoupper($word[0]);
                }
            }
            $validated['kode_surat'] = $kode;
        }

        // 3. Set default offset_nomor jika tidak diisi admin
        $validated['offset_nomor'] = $validated['offset_nomor'] ?? 0;

        // 4. Ubah input array (dari form dinamis) menjadi format JSON sebelum masuk database
        $validated['form_fields']          = !empty($validated['form_fields']) ? json_encode($validated['form_fields']) : null;
        $validated['pihak_pertama_fields'] = !empty($validated['pihak_pertama_fields']) ? json_encode($validated['pihak_pertama_fields']) : null;
        $validated['pihak_kedua_fields']   = !empty($validated['pihak_kedua_fields']) ? json_encode($validated['pihak_kedua_fields']) : null;

        // 5. Simpan ke database
        JenisSurat::create($validated);

        return redirect()->route('admin.jenis-surat.index')
            ->with('success', 'Data Jenis Surat berhasil ditambahkan.');
    }

    // Menampilkan form edit jenis surat
    public function edit($id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);
        
        // Decode JSON kembali menjadi array agar mudah di-looping di form HTML/Blade
        $jenisSurat->form_fields          = json_decode($jenisSurat->form_fields, true) ?? [];
        $jenisSurat->pihak_pertama_fields = json_decode($jenisSurat->pihak_pertama_fields, true) ?? [];
        $jenisSurat->pihak_kedua_fields   = json_decode($jenisSurat->pihak_kedua_fields, true) ?? [];

        return view('admin.surat.jenis.edit', compact('jenisSurat'));
    }

    // Mengupdate data jenis surat
    public function update(Request $request, $id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);

        $validated = $request->validate([
            'nama_surat'            => 'required|string|max:255',
            'kode_surat'            => 'nullable|string|max:255',
            'deskripsi'             => 'nullable|string',
            'template_file'         => 'nullable|string|max:255',
            'form_fields'           => 'nullable|array',
            'format_nomor'          => 'nullable|string|max:255',
            'offset_nomor'          => 'nullable|integer',
            'kalimat_pembuka'       => 'nullable|string',
            'pihak_pertama_fields'  => 'nullable|array',
            'kalimat_penghubung'    => 'nullable|string',
            'pihak_kedua_fields'    => 'nullable|array',
            'paragraf_isi'          => 'nullable|string',
            'kalimat_penutup'       => 'nullable|string',
            'jabatan_penandatangan' => 'nullable|string|max:255',
        ]);

        // Generate ulang kode surat jika admin mengubah nama surat dan mengosongkan inputan kode
        if (empty($validated['kode_surat'])) {
            $words = explode(' ', $validated['nama_surat']);
            $kode = '';
            foreach ($words as $word) {
                if (preg_match('/[a-zA-Z]/', $word)) {
                    $kode .= strtoupper($word[0]);
                }
            }
            $validated['kode_surat'] = $kode;
        }

        $validated['offset_nomor'] = $validated['offset_nomor'] ?? 0;

        // Ubah input array menjadi JSON
        $validated['form_fields']          = !empty($validated['form_fields']) ? json_encode($validated['form_fields']) : null;
        $validated['pihak_pertama_fields'] = !empty($validated['pihak_pertama_fields']) ? json_encode($validated['pihak_pertama_fields']) : null;
        $validated['pihak_kedua_fields']   = !empty($validated['pihak_kedua_fields']) ? json_encode($validated['pihak_kedua_fields']) : null;

        $jenisSurat->update($validated);

        return redirect()->route('admin.jenis-surat.index')
            ->with('success', 'Data Jenis Surat berhasil diperbarui.');
    }

    // Menghapus data jenis surat
    public function destroy($id)
    {
        $jenisSurat = JenisSurat::findOrFail($id);
        $jenisSurat->delete();

        return redirect()->route('admin.jenis-surat.index')
            ->with('success', 'Data Jenis Surat berhasil dihapus.');
    }
}