<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi
        $rules = [
            'name'   => 'required|string|max:255',
            'ttl'    => 'required|string|max:255', // Satu kolom string
            'alamat' => 'nullable|string|max:500',
            'email' => 'nullable|string|max:500',
        ];

        // Validasi Password (Jika diisi)
        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $request->validate($rules);

        // 2. Simpan Data Profil
        // Kita gunakan mass assignment karena field sudah didefinisikan di Model
        $user->name   = $request->name;
        $user->ttl    = $request->ttl;
        $user->alamat = $request->alamat;
        $user->email = $request->email;

        // 3. Simpan Password Baru (Jika ada)
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil dan pengaturan akun berhasil diperbarui!');
    }
}