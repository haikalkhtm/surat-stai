<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User Super Admin (sudah ada dari kode Anda)
        User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin', // NIP/NIDN/Username unik
            'password' => Hash::make('password'),
            'role' => 'super-admin',
        ]);

        // =======================================================
        // PIMPINAN
        // =======================================================
        User::create([
            'name' => 'Dr. M. Hatta, M.Pd',
            'username' => '2117078601', // NIDN dari template surat
            'password' => Hash::make('2117078601'),
            'role' => 'lektor', // Sesuai alur, Lektor adalah approval terakhir
        ]);

        // =======================================================
        // KAPRODI (KEPALA PROGRAM STUDI)
        // =======================================================
        User::create([
            'name' => 'Dr. Iwan Syahputra, M.Pd.I',
            'username' => '198505102015031002', // Contoh NIDN
            'password' => Hash::make('198505102015031002'),
            'program_study' => 'Pendidikan Agama Islam',
            'kode_prodi' => 'PAI',
            'role' => 'kaprodi',
        ]);

        // =======================================================
        // DOSEN
        // =======================================================
        User::create([
            'name' => 'Yessy Septrimadonna, S.P, M.E',
            'username' => '209009122018022001', // Contoh NIDN
            'password' => Hash::make('209009122018022001'),
            'program_study' => 'Ekonomi Syariah',
            'kode_prodi' => 'ES',
            'role' => 'dosen',
        ]);

        User::create([
            'name' => 'Wiwik Indra Mariana, M.Ak',
            'username' => '198801152019032003', // Contoh NIDN
            'password' => Hash::make('198801152019032003'),
            'program_study' => 'Ekonomi Syariah',
            'kode_prodi' => 'ES',
            'role' => 'dosen',
        ]);

        // =======================================================
        // TENDIK (TATA USAHA)
        // =======================================================
        User::create([
            'name' => 'Siti Aisyah Adelina, S.E',
            'username' => '199002012020122001', // Contoh NIP
            'password' => Hash::make('199002012020122001'),
            'role' => 'tendik', // 'tendik' untuk Tenaga Kependidikan/TU
        ]);
    }
}