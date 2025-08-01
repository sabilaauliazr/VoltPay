<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Pastikan ini ada
use App\Models\Level; // Pastikan ini ada

class LevelsTableSeeder extends Seeder // Pastikan nama kelas ini adalah LevelsTableSeeder
{
    /**
     * Jalankan seed database.
     *
     * @return void
     */
    public function run()
    {
        // Nonaktifkan pengereman foreign key (opsional, tapi bagus untuk truncate)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Lakukan truncate (mengosongkan tabel sebelum mengisi ulang)
        // Ini akan menghapus semua data yang ada di tabel 'levels' sebelum menambahkan yang baru.
        DB::table('levels')->truncate(); // Pastikan nama tabel di sini adalah 'levels'

        // Aktifkan kembali pengecekan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Kode untuk menambahkan level yang sudah kita diskusikan sebelumnya
        // Menggunakan firstOrCreate agar tidak duplikat jika sudah ada
        Level::firstOrCreate(['nama_level' => 'Admin']);
        Level::firstOrCreate(['nama_level' => 'Pelanggan']);
        Level::firstOrCreate(['nama_level' => 'Petugas']);
    }
}
