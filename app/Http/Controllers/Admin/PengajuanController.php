<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NotifikasiSurat;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use App\Models\PersetujuanSurat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PengajuanController extends Controller
{
    /**
     * Menampilkan daftar surat masuk berstatus 'Proses'
     */
    public function suratMasuk()
    {
        $userLogin = Auth::user();
        $query = PengajuanSurat::where('status', 'Proses')->with(['user', 'jenisSurat']);

        if (in_array($userLogin->role, ['kaprodi', 'dosen'])) {
            $query->whereHas('user', function ($q) use ($userLogin) {
                $q->where('kode_prodi', $userLogin->kode_prodi)
                  ->orWhere('program_study', $userLogin->program_study);
            });
        } elseif ($userLogin->role === 'kepala_pustaka') {
            $query->whereHas('jenisSurat', function ($q) {
                $q->where('kode_surat', 'SKBP');
            });
        }

        $pengajuans = $query->latest()->get();
        return view('admin.surat.masuk', compact('pengajuans'));
    }

    /**
     * Menampilkan daftar surat keluar berstatus 'Selesai'
     */
    public function suratKeluar()
    {
        $userLogin = Auth::user();
        $query = PengajuanSurat::where('status', 'Selesai')->with(['user', 'jenisSurat']);

        if (in_array($userLogin->role, ['kaprodi', 'dosen'])) {
            $query->whereHas('user', function ($q) use ($userLogin) {
                $q->where('kode_prodi', $userLogin->kode_prodi)
                  ->orWhere('program_study', $userLogin->program_study);
            });
        } elseif ($userLogin->role === 'kepala_pustaka') {
            $query->whereHas('jenisSurat', function ($q) {
                $q->where('kode_surat', 'SKBP');
            });
        }

        $pengajuans = $query->latest()->get();
        return view('admin.surat.keluar', compact('pengajuans'));
    }

    /**
     * Aksi Persetujuan oleh Tata Usaha (Tendik)
     */
    public function setujuiTU(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        $pengajuan->update(['status' => 'Disetujui TU']);

        // TRACKING: Catat jejak persetujuan TU
        $this->catatPersetujuan($pengajuan, 'tata_usaha', 'Disetujui');

        if ($pengajuan->user->email) {
            $dataEmail = [
                'nama' => $pengajuan->user->name,
                'jenis_surat' => $pengajuan->jenisSurat->nama_surat,
                'status' => 'Disetujui oleh Tata Usaha',
                'pesan_tambahan' => 'Pengajuan sedang diteruskan ke verifikator tahap 2 untuk diproses.'
            ];
            Mail::to($pengajuan->user->email)->send(new NotifikasiSurat($dataEmail));
        }

        return redirect()->back()->with('success', 'Surat berhasil diverifikasi TU dan tercatat di riwayat.');
    }

    public function tolakTU(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        $pengajuan->update([
            'status' => 'Ditolak',
            'catatan_penolakan' => $request->catatan_penolakan
        ]);

        // TRACKING: Catat penolakan TU
        $this->catatPersetujuan($pengajuan, 'tata_usaha', 'Ditolak', $request->catatan_penolakan);

        if ($pengajuan->user->email) {
            $dataEmail = [
                'nama' => $pengajuan->user->name,
                'jenis_surat' => $pengajuan->jenisSurat->nama_surat,
                'status' => 'DITOLAK',
                'pesan_tambahan' => 'Alasan: ' . $request->catatan_penolakan
            ];
            Mail::to($pengajuan->user->email)->send(new NotifikasiSurat($dataEmail));
        }

        return redirect()->back()->with('success', 'Surat ditolak dan tercatat di riwayat.');
    }

    /**
     * Menampilkan proses verifikasi untuk Kaprodi & Kepala Pustaka
     */
    public function prosesKaprodi()
    {
        $user = Auth::user();
        $query = PengajuanSurat::with(['user', 'jenisSurat'])->where('status', 'Disetujui TU');

        if ($user->role === 'kepala_pustaka') {
            $idSkbp = JenisSurat::where('kode_surat', 'SKBP')->pluck('id');
            $query->whereIn('jenis_surat_id', $idSkbp);
        } elseif ($user->role === 'kaprodi') {
            $idMahasiswaSatuProdi = User::where('kode_prodi', $user->kode_prodi)
                                        ->orWhere('program_study', $user->program_study)
                                        ->pluck('id');
            $idSuratSelainSkbp = JenisSurat::where('kode_surat', '!=', 'SKBP')->pluck('id');
            $query->whereIn('user_id', $idMahasiswaSatuProdi)
                  ->whereIn('jenis_surat_id', $idSuratSelainSkbp);
        }

        $pengajuans = $query->latest()->get();
        return view('admin.surat.proses-kaprodi', compact('pengajuans'));
    }

    /**
     * Aksi Persetujuan oleh Kaprodi atau Kepala Pustaka
     */
    public function setujuiKaprodi(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        $pengajuan->update(['status' => 'Disetujui Kaprodi']);

        $role = Auth::user()->role; // kaprodi atau kepala_pustaka
        $roleName = $role === 'kepala_pustaka' ? 'Kepala Perpustakaan' : 'Kaprodi';

        // TRACKING: Catat jejak persetujuan tahap 2
        $this->catatPersetujuan($pengajuan, $role, 'Disetujui');

        if ($pengajuan->user->email) {
            $dataEmail = [
                'nama' => $pengajuan->user->name,
                'jenis_surat' => $pengajuan->jenisSurat->nama_surat,
                'status' => 'Disetujui oleh ' . $roleName,
                'pesan_tambahan' => 'Menunggu verifikasi akhir oleh Ketua STAI.'
            ];
            Mail::to($pengajuan->user->email)->send(new NotifikasiSurat($dataEmail));
        }

        return redirect()->back()->with('success', "Surat disetujui oleh $roleName dan tercatat di riwayat.");
    }

    public function tolakKaprodi(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        $request->validate(['catatan_penolakan' => 'required|string']);
        
        $pengajuan->update([
            'status' => 'Ditolak', 
            'catatan_penolakan' => $request->catatan_penolakan
        ]);

        $role = Auth::user()->role;
        // TRACKING: Catat penolakan tahap 2
        $this->catatPersetujuan($pengajuan, $role, 'Ditolak', $request->catatan_penolakan);

        return redirect()->route('admin.surat.proses.kaprodi')->with('success', 'Surat telah ditolak dan tercatat di riwayat.');
    }

    /**
     * Menampilkan daftar proses untuk Lektor (Ketua STAI)
     */
    public function prosesLektor()
    {
        $pengajuans = PengajuanSurat::whereIn('status', ['Disetujui Kaprodi', 'Selesai'])
            ->with(['user', 'jenisSurat'])
            ->latest()
            ->get();

        return view('admin.surat.proses-lektor', compact('pengajuans'));
    }

    /**
     * Aksi Persetujuan Final oleh Lektor
     */
    public function setujuiLektor(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        $pengajuan->update(['status' => 'Selesai']);

        // TRACKING: Catat persetujuan final
        $this->catatPersetujuan($pengajuan, 'lektor', 'Disetujui');

        if ($pengajuan->user->email) {
            $dataEmail = [
                'nama' => $pengajuan->user->name,
                'jenis_surat' => $pengajuan->jenisSurat->nama_surat,
                'status' => 'SELESAI',
                'pesan_tambahan' => 'Surat Anda telah diterbitkan.',
                'link_download' => route('surat.cetak-pdf', $pengajuan->id)
            ];
            Mail::to($pengajuan->user->email)->send(new NotifikasiSurat($dataEmail));
        }

        return redirect()->back()->with('success', 'Surat selesai, diterbitkan, dan tercatat di riwayat.');
    }

    public function tolakLektor(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);
        $request->validate(['catatan_penolakan' => 'required|string']);
        
        $pengajuan->update([
            'status' => 'Ditolak', 
            'catatan_penolakan' => $request->catatan_penolakan
        ]);

        // TRACKING: Catat penolakan final
        $this->catatPersetujuan($pengajuan, 'lektor', 'Ditolak', $request->catatan_penolakan);

        return redirect()->route('admin.surat.proses.lektor')->with('success', 'Surat telah ditolak dan tercatat di riwayat.');
    }

    /**
     * Generate PDF Surat
     */
    public function generatePdf(PengajuanSurat $pengajuan)
    {
        $user = Auth::user();
        if ($user->id !== $pengajuan->user_id && !in_array($user->role, ['super-admin', 'admin', 'tendik', 'kaprodi', 'lektor', 'kepala_pustaka'])) {
            abort(403, 'Akses Ditolak');
        }

        if ($pengajuan->status !== 'Selesai') {
            return redirect()->back()->with('error', 'Surat ini belum disetujui sepenuhnya.');
        }

        try {
            if (!$pengajuan->nomor_surat) {
                $pengajuan->update(['nomor_surat' => $this->generateNomorSurat($pengajuan)]);
            }

            $mahasiswa = $pengajuan->user;
            $lektor = User::where('role', 'lektor')->first();
            $kaprodi = User::where('role', 'kaprodi')
                ->where(function ($q) use ($mahasiswa) {
                    $q->where('kode_prodi', $mahasiswa->kode_prodi)
                      ->orWhere('program_study', $mahasiswa->program_study);
                })->first();
            $kepalaPustaka = User::where('role', 'kepala_pustaka')->first();

            $data = [
                'pengajuan' => $pengajuan,
                'mahasiswa' => $mahasiswa,
                'kaprodi' => $kaprodi,
                'kepalaPustaka' => $kepalaPustaka,
                'lektor' => $lektor,
                'tanggalSurat' => Carbon::parse($pengajuan->updated_at)->translatedFormat('d F Y'),
            ];

            $viewName = 'surat_pdf.surat_dinamis';
            if (!view()->exists($viewName)) abort(404, "Template PDF tidak ditemukan.");

            $pdf = Pdf::loadView($viewName, $data)->setPaper('A4', 'portrait');
            return $pdf->stream('Surat_' . $pengajuan->jenisSurat->kode_surat . '_' . $mahasiswa->username . '.pdf');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }
    }

    // --- HELPER METHODS ---

    /**
     * Mencatat setiap aksi ke tabel riwayat persetujuan_surats
     */
    private function catatPersetujuan($pengajuan, $role, $status, $catatan = null)
    {
        PersetujuanSurat::create([
            'pengajuan_surat_id' => $pengajuan->id,
            'approver_id'        => Auth::id(),
            'role_approver'      => $role,
            'status'             => $status, // Sesuai ENUM: 'Disetujui' atau 'Ditolak'
            'catatan'            => $catatan,
            'tanggal_persetujuan'=> now(),
        ]);
    }

    private function generateNomorSurat(PengajuanSurat $pengajuan)
    {
        $year = Carbon::now()->year;
        $monthRoman = $this->convertToRoman(Carbon::now()->month);
        $jenisSurat = $pengajuan->jenisSurat;

        $count = PengajuanSurat::where('jenis_surat_id', $jenisSurat->id)
            ->whereYear('updated_at', $year)
            ->whereNotNull('nomor_surat')
            ->count();

        $nomorUrut = str_pad($count + ($jenisSurat->offset_nomor ?? 0) + 1, 3, '0', STR_PAD_LEFT);
        $kodeProdi = $pengajuan->user->kode_prodi ?? 'UMUM';
        $format = $jenisSurat->format_nomor ?? "{nomor}/UMUM/{kode}/STAI-SUSHA/{bulan}/{tahun}";

        return str_replace(
            ['{nomor}', '{prodi}', '{kode}', '{bulan}', '{tahun}'],
            [$nomorUrut, $kodeProdi, $jenisSurat->kode_surat, $monthRoman, $year],
            $format
        );
    }

    private function convertToRoman($number)
    {
        $map = ['M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1];
        $returnValue = '';
        while ($number > 0) {
            foreach ($map as $roman => $int) {
                if ($number >= $int) {
                    $number -= $int;
                    $returnValue .= $roman;
                    break;
                }
            }
        }
        return $returnValue;
    }
}