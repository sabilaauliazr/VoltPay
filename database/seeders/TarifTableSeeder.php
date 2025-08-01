<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Tarif; // Pastikan Anda memiliki model Tarif

class TarifTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Nonaktifkan pengecekan foreign key sementara
        // Ini penting jika tabel 'tarif' direferensikan oleh tabel lain
        // atau jika Anda menggunakan truncate() dan ada masalah foreign key.
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Kosongkan tabel 'tarif' sebelum mengisi data baru
        // Ini memastikan tidak ada duplikasi jika seeder dijalankan berkali-kali.
        DB::table('tarif')->truncate();

        // Aktifkan kembali pengecekan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Masukkan data tarif menggunakan Eloquent Model
        // Pastikan nama kolom sesuai dengan nama kolom di database Anda (tarif_perkwh)
        Tarif::create([
            'daya' => 900,
            'tarif_perkwh' => 1352, // KOREKSI: gunakan 'tarif_perkwh'
        ]);

        Tarif::create([
            'daya' => 1300,
            'tarif_perkwh' => 1444.70, // KOREKSI: gunakan 'tarif_perkwh'
        ]);

        Tarif::create([
            'daya' => 2200,
            'tarif_perkwh' => 1444.70, // KOREKSI: gunakan 'tarif_perkwh'
        ]);

        Tarif::create([
            'daya' => 3500, // Golongan R2
            'tarif_perkwh' => 1444.70, // KOREKSI: gunakan 'tarif_perkwh'
        ]);

        // Tambahkan tarif lain sesuai kebutuhan
    }
}
