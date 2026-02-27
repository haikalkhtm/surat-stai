<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use App\Models\User; // Tambahkan Model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WelcomeController extends Controller
{
    /**
     * Menampilkan halaman depan (Landing Page) & Form Pengajuan.
     */
    public function index()
    {
        // 1. Ambil semua jenis surat untuk ditampilkan di modal/pilihan
        $jenisSurats = JenisSurat::all();

        // 2. Siapkan variabel dosenProdi (default kosong jika belum login)
        $dosenProdi = [];

        // 3. Logika Filter Dosen Berdasarkan Prodi User Login
        if (Auth::check()) {
            $user = Auth::user();

            // Hanya ambil user dengan role dosen/kaprodi/lektor
            // DAN memiliki kode_prodi yang SAMA dengan user yang login
            if ($user->kode_prodi) {
                $dosenProdi = User::whereIn('role', ['dosen', 'kaprodi', 'lektor'])
                    ->where('kode_prodi', $user->kode_prodi)
                    ->orderBy('name', 'asc') // Urutkan nama abjad A-Z agar rapi
                    ->get();
            } else {
                // Opsional: Jika user tidak punya prodi (misal admin), 
                // bisa dikosongkan atau dimunculkan semua (tergantung kebijakan).
                // Di sini saya kosongkan agar aman.
                $dosenProdi = collect([]);
            }
        }

        // Kirim $jenisSurats DAN $dosenProdi ke view welcome
        return view('welcome', compact('jenisSurats', 'dosenProdi'));
    }

    /**
     * Menyimpan data pengajuan surat ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'jenis_surat_id' => 'required|exists:jenis_surats,id',
            'keperluan'      => 'required|string',
            // File pendukung opsional, tapi jika ada harus format dokumen/gambar
            'file_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png,docx|max:5120', // Max 5MB
            'data_tambahan'  => 'nullable|array', // Pastikan data tambahan dikirim sebagai array
        ]);

        // 2. Handle Upload File Pendukung (Jika ada)
        $fileName = null;
        if ($request->hasFile('file_pendukung')) {
            $file = $request->file('file_pendukung');
            // Simpan dengan nama unik agar tidak bentrok
            $fileName = $file->storeAs(
                'file_pendukung',
                time() . '_' . $file->getClientOriginalName(),
                'public'
            );
        }

        // 3. Simpan ke Database
        PengajuanSurat::create([
            'user_id'           => Auth::id(),
            'jenis_surat_id'    => $request->jenis_surat_id,
            'tanggal_pengajuan' => now(),
            'keperluan'         => $request->keperluan,
            'data_tambahan'     => $request->data_tambahan, // Laravel otomatis mengubah array ke JSON jika kolom tipe JSON/Longtext
            'file_pendukung'    => $fileName,
            'status'            => 'Proses',
        ]);

        // 4. Redirect kembali dengan pesan sukses
        // Mengarahkan ke route 'surat.saya' (atau 'surat.index' tergantung route Anda) agar user bisa langsung lihat statusnya
        return redirect()->route('surat.index')->with('success', 'Pengajuan surat berhasil dikirim. Silakan pantau status di sini.');
    }

    /**
     * Menampilkan daftar surat yang diajukan oleh mahasiswa yang sedang login.
     */
    public function suratSaya()
    {
        // Ambil Jenis Surat (diperlukan jika view surat.index menggunakan modal pengajuan juga)
        $jenisSurats = JenisSurat::all();

        // Ambil Data Dosen (diperlukan jika view surat.index memiliki fitur edit/ajukan ulang)
        $dosenProdi = [];
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->kode_prodi) {
                $dosenProdi = User::whereIn('role', ['dosen', 'kaprodi', 'lektor'])
                    ->where('kode_prodi', $user->kode_prodi)
                    ->orderBy('name', 'asc')
                    ->get();
            }
        }

        // Ambil riwayat surat user
        $surats = PengajuanSurat::where('user_id', Auth::id())
            ->with(['jenisSurat', 'persetujuan.approver']) // Eager load relasi agar query ringan
            ->latest() // Urutkan dari yang terbaru
            ->get();

        return view('surat.index', compact('surats', 'jenisSurats', 'dosenProdi'));
    }
}