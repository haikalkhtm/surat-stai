<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function username()
    {
        return 'username';
    }

    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        if (method_exists($this, 'hasTooManyLoginAttempts') && $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }
            return $this->sendLoginResponse($request);
        }

        $this->incrementLoginAttempts($request);
        return $this->sendFailedLoginResponse($request);
    }

    protected function validateLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
    }

    /**
     * Method ini dipanggil otomatis setelah user berhasil login.
     * Di sini kita cek apakah profil sudah lengkap atau belum.
     */
    protected function authenticated(Request $request, $user)
    {
        // KITA HAPUS ATAU KOMENTAR BAGIAN INI AGAR TIDAK LANGSUNG REDIRECT
        /*
        if (in_array($user->role, ['mahasiswa', 'dosen', 'tendik', 'user', 'guru'])) {
            $profileBelumLengkap = empty($user->tempat_lahir) || 
                                   empty($user->tanggal_lahir) || 
                                   empty($user->nama_ayah);

            if ($user->role == 'mahasiswa' && empty($user->nisn)) {
                $profileBelumLengkap = true;
            }

            if ($profileBelumLengkap) {
                return redirect()->route('profile.edit')->with('warning', '...');
            }
        }
        */

        // Cukup tampilkan notifikasi Login Berhasil
        session()->flash('success', 'Login Berhasil! Selamat Datang, ' . $user->name);
        
        // Laravel akan lanjut menjalankan redirectPath() yang mengarah ke '/'
    }

    // redirect setelah logout
    protected function loggedOut(Request $request)
    {
        // Pesan Logout Berhasil
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Custom redirect path after login
     * (Hanya dijalankan jika authenticated() tidak me-return redirect lain)
     */
    protected function redirectPath()
    {
        $user = Auth::user();

        if (in_array($user->role, ['super-admin', 'dosen', 'tendik', 'lektor', 'kaprodi'])) {
            return '/admin/dashboard';
        } elseif ($user->role === 'mahasiswa') {
            return '/';
        } else {
            return '/';
        }
    }
}