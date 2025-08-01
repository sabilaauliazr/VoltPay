<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan Anda memiliki model User (untuk admin)
use App\Models\Level; // Pastikan Anda memiliki model Level
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Pastikan tabel users kosong sebelum seeding
        // DB::table('users')->truncate(); // Gunakan jika Anda ingin membersihkan tabel setiap kali seed

        // Cari ID level 'Administrator'
        $adminLevel = Level::where('nama_level', 'Administrator')->first();

        if ($adminLevel) {
            User::create([
                'id_level' => $adminLevel->id_level,
                'username' => 'admin',
                'password' => Hash::make('password'), // Ganti dengan password yang kuat!
                'nama_admin' => 'Administrator Utama',
            ]);

            // Anda bisa tambahkan user admin lain jika diperlukan
        } else {
            $this->command->info('Level "Administrator" tidak ditemukan. Pastikan LevelSeeder dijalankan terlebih dahulu.');
        }
    }
}

