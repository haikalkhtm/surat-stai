<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class AdminDosenController extends Controller
{
    public function index()
    {
        // Mengambil user dengan role dosen (bisa ditambahkan 'kaprodi' atau 'lektor' jika ingin digabung)
        $dosens = User::whereIn('role', ['dosen', 'kaprodi', 'lektor'])->get();
        return view('admin.user.dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.user.dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username', // NIDN biasanya digunakan sebagai username
            // Tambahkan validasi lain sesuai kebutuhan
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'ttl' => $request->ttl,
            'alamat' => $request->alamat,
            // 'angkatan' => $request->angkatan, // Dosen biasanya tidak butuh angkatan
            'program_study' => $request->program_study, // Dosen terikat prodi
            'kode_prodi' => $request->kode_prodi, // Penting untuk filter surat kaprodi
            'role' => 'dosen', // Default role saat create manual
            'password' => Hash::make($request->username), // Password default NIDN
        ]);

        return redirect()->back()->with('success', 'Data Dosen berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $dosen = User::findOrFail($id);
        return view('admin.user.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $id,
            'email' => 'nullable|unique:users,email,' . $id,
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'ttl' => $request->ttl,
            'alamat' => $request->alamat,
            'program_study' => $request->program_study,
            'kode_prodi' => $request->kode_prodi,
            // Role tidak diupdate di sini untuk keamanan, atau bisa ditambahkan jika perlu
        ]);

        return redirect()->back()->with('success', 'Data Dosen berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'Data Dosen berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        // Pastikan UsersImport Anda bisa menangani role dinamis atau buat DosenImport khusus
        Excel::import(new UsersImport(), $request->file('file'));

        return back()->with('success', 'Data Dosen berhasil diimport.');
    }
}