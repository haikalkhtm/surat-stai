<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\JenisSurat;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // View Composer: Mengirim data ke SEMUA view (*)
        View::composer('*', function ($view) {
            // 1. Ambil data Jenis Surat untuk Dropdown
            $jenisSurats = JenisSurat::all();
            
            // 2. Ambil data Dosen & Kaprodi untuk Pilihan Pembimbing di Modal
            // Sesuaikan role dengan yang ada di database Anda ('dosen', 'kaprodi')
            $dosenProdi = User::whereIn('role', ['dosen', 'kaprodi'])->get();

            $view->with('jenisSurats', $jenisSurats)
                 ->with('dosenProdi', $dosenProdi);
        });
    }
}