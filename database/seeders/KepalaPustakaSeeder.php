<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KepalaPustakaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // =======================================================
        // KEPALA PERPUSTAKAAN (ROLE BARU)
        // =======================================================
        User::create([
            'name'     => 'Nama Kepala Pustaka, S.IP, M.IP', // Silakan sesuaikan nama
            'username' => '198508172010011005', // Silakan sesuaikan NIK/NIP
            'password' => Hash::make('198508172010011005'),
            'role'     => 'kepala_pustaka', // Menggunakan role spesifik
        ]);
    }
}