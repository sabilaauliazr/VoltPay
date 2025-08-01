<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Penggunaan; // Import model Penggunaan untuk mengambil ID

class TagihanTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // Nonaktifkan foreign key checks sementara
        DB::table('tagihan')->truncate(); // Kosongkan tabel sebelum mengisi
        DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // Aktifkan kembali

        // Ambil ID Penggunaan yang sudah ada dari seeder PenggunaanTableSeeder
        $penggunaanBudi = Penggunaan::whereHas('pelanggan', function($query) {
            $query->where('username', 'budi_santoso');
        })->where('bulan', 'Juni')->where('tahun', 2025)->first();

        $penggunaanSiti = Penggunaan::whereHas('pelanggan', function($query) {
            $query->where('username', 'siti_aminah');
        })->where('bulan', 'Juni')->where('tahun', 2025)->first();

        if ($penggunaanBudi) {
            DB::table('tagihan')->insert([
                [
                    'id_penggunaan' => $penggunaanBudi->id_penggunaan,
                    'id_pelanggan' => $penggunaanBudi->id_pelanggan,
                    'bulan' => 'Juni', // PASTIKAN INI ADA DAN BENAR
                    'tahun' => 2025,   // PASTIKAN INI ADA DAN BENAR
                    'jumlah_meter' => $penggunaanBudi->jumlah_meter,
                    'total_bayar' => 216600,
                    'status' => 'Belum Lunas',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        if ($penggunaanSiti) {
            DB::table('tagihan')->insert([
                [
                    'id_penggunaan' => $penggunaanSiti->id_penggunaan,
                    'id_pelanggan' => $penggunaanSiti->id_pelanggan,
                    'bulan' => 'Juni', // PASTIKAN INI ADA DAN BENAR
                    'tahun' => 2025,   // PASTIKAN INI ADA DAN BENAR
                    'jumlah_meter' => $penggunaanSiti->jumlah_meter,
                    'total_bayar' => 173280,
                    'status' => 'Lunas',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }
    }
}
