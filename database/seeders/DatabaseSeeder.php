<?php

namespace Database\Seeders;

// Pastikan semua seeder yang Anda gunakan diimpor di sini
use Illuminate\Database\Seeder;
use Database\Seeders\LevelsTableSeeder;
use Database\Seeders\TarifTableSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\PelangganTableSeeder;
use Database\Seeders\PenggunaanTableSeeder; // KOREKSI: Pastikan ini diimpor
use Database\Seeders\TagihanTableSeeder;   // KOREKSI: Pastikan ini diimpor
use Database\Seeders\PembayaranTableSeeder; // KOREKSI: Pastikan ini diimpor

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LevelsTableSeeder::class,
            TarifTableSeeder::class,
            UserSeeder::class,
            PelangganTableSeeder::class,
            PenggunaanTableSeeder::class, // KOREKSI: Pastikan dipanggil di sini
            TagihanTableSeeder::class,   // KOREKSI: Pastikan dipanggil di sini
            PembayaranTableSeeder::class, // KOREKSI: Pastikan dipanggil di sini
        ]);
    }
}
