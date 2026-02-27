<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $role = $user->role;

        // Inisialisasi variabel statistik surat
        $pending = 0;   // Perlu Tindakan / Menunggu
        $processed = 0; // Sedang Berjalan
        $completed = 0; // Selesai
        $rejected = 0;  // Ditolak

        // Base Query
        $query = PengajuanSurat::query();

        // --- LOGIKA STATISTIK BERDASARKAN ROLE ---
        if ($role === 'mahasiswa') {
            // Mahasiswa: Hanya melihat surat miliknya sendiri
            $query->where('user_id', $user->id);

            $pending = (clone $query)->where('status', 'Proses')->count();
            // Processed bagi mahasiswa adalah surat yang sudah disetujui TU atau Kaprodi tapi belum Selesai
            $processed = (clone $query)->whereIn('status', ['Disetujui TU', 'Disetujui Kaprodi'])->count();
            $completed = (clone $query)->where('status', 'Selesai')->count();
            $rejected = (clone $query)->where('status', 'Ditolak')->count();
        } elseif ($role === 'kaprodi') {
            // Kaprodi: Melihat surat dari mahasiswa di PRODI-nya
            // Asumsi: Relasi 'user' ada di model PengajuanSurat
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('kode_prodi', $user->kode_prodi);
            });

            // Pending: Surat yang sudah diverifikasi TU (Status: Disetujui TU), menunggu approval Kaprodi
            $pending = (clone $query)->where('status', 'Disetujui TU')->count();

            // Processed: Surat yang sudah disetujui Kaprodi (Status: Disetujui Kaprodi), lanjut ke Lektor
            $processed = (clone $query)->where('status', 'Disetujui Kaprodi')->count();

            $completed = (clone $query)->where('status', 'Selesai')->count();
            $rejected = (clone $query)->where('status', 'Ditolak')->count();
        } elseif ($role === 'lektor') {
            // Lektor (Ketua): Melihat semua surat yang sudah disetujui Kaprodi
            // Lektor tidak terikat prodi tertentu (biasanya global)

            // Pending: Menunggu TTD Lektor (Status: Disetujui Kaprodi)
            $pending = PengajuanSurat::where('status', 'Disetujui Kaprodi')->count();

            // Processed: 0 (karena setelah Lektor setuju, biasanya langsung Selesai/Cetak)
            $processed = 0;

            $completed = PengajuanSurat::where('status', 'Selesai')->count();
            $rejected = PengajuanSurat::where('status', 'Ditolak')->count();
        } else {
            // Tendik / Super Admin (Tata Usaha)

            // Pending: Surat baru masuk (Status: Proses) yang perlu diverifikasi awal
            $pending = PengajuanSurat::where('status', 'Proses')->count();

            // Processed: Surat yang sedang berjalan di tahap Kaprodi atau Lektor
            $processed = PengajuanSurat::whereIn('status', ['Disetujui TU', 'Disetujui Kaprodi'])->count();

            $completed = PengajuanSurat::where('status', 'Selesai')->count();
            $rejected = PengajuanSurat::where('status', 'Ditolak')->count();
        }

        // --- STATISTIK PENGGUNA (Hanya untuk Admin/Tendik) ---
        $totalMahasiswa = 0;
        $totalDosen = 0;
        $totalTendik = 0;

        if (in_array($role, ['tendik', 'super-admin'])) {
            $totalMahasiswa = User::where('role', 'mahasiswa')->count();
            $totalDosen = User::where('role', 'dosen')->count();
            $totalTendik = User::where('role', 'tendik')->count();
        }

        return view('admin.dashboard', compact(
            'pending',
            'processed',
            'completed',
            'rejected',
            'totalMahasiswa',
            'totalDosen',
            'totalTendik',
            'role'
        ));
    }
}
