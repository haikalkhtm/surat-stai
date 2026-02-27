<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login'); // tampilkan halaman login
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'], // Sesuaikan dengan name input di form (username/nim)
            'password' => ['required'],
        ]);

        // Sesuaikan key array dengan kolom di database (misal: 'username' atau 'nim')
        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            // TAMBAHKAN ->with('success', ...) DI SINI
            return redirect()->intended('admin/dashboard')
                ->with('success', 'Login Berhasil! Selamat Datang ' . Auth::user()->name);
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // PENTING: Tambahkan ->with('success', 'Pesan...')
        return redirect('/login')->with('success', 'Anda berhasil logout!');
    }
}
