<?php
namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\JenisSuratSeeder;
use Database\Seeders\UsersExcelSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            KepalaPustakaSeeder::class,
            UsersExcelSeeder::class,
            JenisSuratSeeder::class,
        ]);
    }
}
