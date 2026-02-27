<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckProfileComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Cek hanya jika user login dan role-nya mahasiswa
        if ($user && $user->role == 'mahasiswa') {

            // PERBAIKAN DI SINI:
            // Cek 'ttl' dan 'alamat' sesuai database Anda yang baru.
            // Jangan cek 'nama_ayah' atau 'nisn' karena kolom itu sudah dihapus.
            $profileBelumLengkap = empty($user->ttl) || empty($user->alamat) || empty($user->email);

            if ($profileBelumLengkap) {
                // Jika sedang di halaman update profile, biarkan lewat agar tidak loop
                if ($request->routeIs('profile.edit') || $request->routeIs('profile.update')) {
                    return $next($request);
                }

                // Redirect ke halaman profil dengan pesan
                return redirect()->route('profile.edit')
                    ->with('warning', 'Mohon lengkapi data profil (TTL dan Alamat) sebelum melanjutkan!');
            }
        }

        return $next($request);
    }
}