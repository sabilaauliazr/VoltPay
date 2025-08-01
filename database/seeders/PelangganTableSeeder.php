<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PelangganTableSeeder extends Seeder // PASTIKAN NAMA CLASS INI BENAR
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('pelanggan')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('pelanggan')->insert([
            [
                // 'id_pelanggan' => 1, // Jika auto-increment, ini bisa dihilangkan
                'id_tarif' => 1, // Pastikan id_tarif ini ada di tabel tarif
                'username' => 'budi_santoso',
                'password' => Hash::make('passwordbudi'),
                'nomor_kwh' => '1234567890',
                'nama_pelanggan' => 'Budi Santoso',
                'alamat' => 'Jl. Merdeka No. 10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                // 'id_pelanggan' => 2, // Jika auto-increment, ini bisa dihilangkan
                'id_tarif' => 2, // Pastikan id_tarif ini ada di tabel tarif
                'username' => 'siti_aminah',
                'password' => Hash::make('passwordsiti'),
                'nomor_kwh' => '0987654321',
                'nama_pelanggan' => 'Siti Aminah',
                'alamat' => 'Jl. Pahlawan No. 25',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}