<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Penggunaan; // Pastikan model Penggunaan diimpor
use App\Models\Pelanggan; // Pastikan model Pelanggan diimpor

class PenggunaanTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada pelanggan yang sudah ada untuk dihubungkan
        $pelanggan1 = Pelanggan::where('username', 'budi_santoso')->first(); // Ambil pelanggan dengan username ini
        $pelanggan2 = Pelanggan::where('username', 'siti_aminah')->first(); // Ambil pelanggan dengan username ini

        if ($pelanggan1) {
            // Data penggunaan untuk pelanggan pertama
            $meterAwal1 = 100;
            $meterAkhir1 = 250;
            $jumlahMeter1 = $meterAkhir1 - $meterAwal1;

            Penggunaan::create([
                'id_pelanggan' => $pelanggan1->id_pelanggan,
                'bulan' => 'Juni',
                'tahun' => 2025,
                'meter_awal' => $meterAwal1,
                'meter_akhir' => $meterAkhir1,
                'jumlah_meter' => $jumlahMeter1,
            ]);

            $meterAwal2 = 250;
            $meterAkhir2 = 400;
            $jumlahMeter2 = $meterAkhir2 - $meterAwal2;

            Penggunaan::create([
                'id_pelanggan' => $pelanggan1->id_pelanggan,
                'bulan' => 'Juli',
                'tahun' => 2025,
                'meter_awal' => $meterAwal2,
                'meter_akhir' => $meterAkhir2,
                'jumlah_meter' => $jumlahMeter2,
            ]);
        } else {
            $this->command->info('Pelanggan budi_santoso tidak ditemukan. Lewati seeding Penggunaan untuknya.');
        }

        if ($pelanggan2) {
            // Data penggunaan untuk pelanggan kedua (contoh)
            $meterAwal3 = 50;
            $meterAkhir3 = 170;
            $jumlahMeter3 = $meterAkhir3 - $meterAwal3;

            Penggunaan::create([
                'id_pelanggan' => $pelanggan2->id_pelanggan,
                'bulan' => 'Juni',
                'tahun' => 2025,
                'meter_awal' => $meterAwal3,
                'meter_akhir' => $meterAkhir3,
                'jumlah_meter' => $jumlahMeter3,
            ]);
        } else {
            $this->command->info('Pelanggan siti_aminah tidak ditemukan. Lewati seeding Penggunaan untuknya.');
        }
    }
}
