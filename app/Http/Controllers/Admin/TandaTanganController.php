<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TandaTangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TandaTanganController extends Controller
{
    public function index()
    {
        $tandaTangan = TandaTangan::where('user_id', Auth::id())->first();
        return view('admin.pengaturan.tanda-tangan', compact('tandaTangan'));
    }

    public function store(Request $request)
    {
        // HAPUS validasi 'signed' => 'required'
        // GANTI menjadi 'nullable'
        $request->validate([
            'signed'   => 'nullable|string',
            'qr_image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ]);

        // Validasi Manual: Pastikan User tidak mengirim form kosong melompong
        // Cek apakah canvas kosong DAN tidak ada file yang diupload
        if (!$request->filled('signed') && !$request->hasFile('qr_image')) {
            return response()->json(['error' => 'Mohon isi Tanda Tangan atau Upload QR Code (salah satu wajib).'], 422);
        }

        $dataToUpdate = [];
        $userId = Auth::id();

        // 1. PROSES GAMBAR TANDA TANGAN (CANVAS)
        // Cek dulu apakah ada datanya
        if ($request->filled('signed')) {
            $imageData = $request->input('signed');

            // Cek apakah stringnya valid (bukan canvas kosong yang tidak sengaja terkirim)
            if (!empty($imageData) && $imageData != 'data:,') {
                $imageData = str_replace('data:image/png;base64,', '', $imageData);
                $imageData = str_replace(' ', '+', $imageData);
                $imageDecoded = base64_decode($imageData);

                $ttdName = 'ttd_' . $userId . '_' . time() . '.png';
                $ttdPath = 'tanda_tangan/' . $ttdName;

                Storage::disk('public')->put($ttdPath, $imageDecoded);
                $dataToUpdate['file_tanda_tangan'] = $ttdPath;
            }
        }

        // 2. PROSES UPLOAD FILE QR CODE
        if ($request->hasFile('qr_image')) {
            $file = $request->file('qr_image');
            $qrName = 'qr_' . $userId . '_' . time() . '.' . $file->getClientOriginalExtension();

            $qrPath = $file->storeAs('tanda_tangan', $qrName, 'public');
            $dataToUpdate['file_qr_code'] = $qrPath;
        }

        // 3. SIMPAN KE DATABASE
        TandaTangan::updateOrCreate(
            ['user_id' => $userId],
            $dataToUpdate
        );

        return response()->json(['success' => 'Data berhasil disimpan!']);
    }
}
