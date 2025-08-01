<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Tagihan; // Pastikan model Tagihan diimpor
use App\Models\Pelanggan; // Pastikan model Pelanggan diimpor

class PembayaranTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // Nonaktifkan foreign key checks sementara
        DB::table('pembayaran')->truncate(); // Kosongkan tabel sebelum mengisi
        DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // Aktifkan kembali

        // Ambil tagihan yang sudah lunas dari seeder TagihanTableSeeder
        // Untuk pelanggan 'siti_aminah' dan bulan 'Juni'
        $tagihanLunasSiti = Tagihan::whereHas('penggunaan.pelanggan', function($query) {
            $query->where('username', 'siti_aminah');
        })
        ->where('bulan', 'Juni')
        ->where('tahun', 2025)
        ->where('status', 'Lunas')
        ->first();

        if ($tagihanLunasSiti) {
            // Asumsi jumlah_bayar adalah total tagihan tanpa biaya admin
            $jumlahBayar = $tagihanLunasSiti->total_bayar;
            $biayaAdmin = 2500;
            $totalAkhirPembayaran = $jumlahBayar + $biayaAdmin;

            DB::table('pembayaran')->insert([
                'id_tagihan' => $tagihanLunasSiti->id_tagihan,
                'id_pelanggan' => $tagihanLunasSiti->id_pelanggan, // KOREKSI: Tambahkan id_pelanggan
                'tanggal_bayar' => now(), // KOREKSI: Ubah dari 'tanggal_pembayaran' ke 'tanggal_bayar'
                'bulan_bayar' => 'Juni',
                'tahun_bayar' => 2025, // KOREKSI: Tambahkan tahun_bayar
                'jumlah_bayar' => $jumlahBayar, // KOREKSI: Gunakan jumlah_bayar
                'biaya_admin' => $biayaAdmin,   // KOREKSI: Tambahkan biaya_admin
                'total_bayar' => $totalAkhirPembayaran, // KOREKSI: Ubah dari 'total_akhir' ke 'total_bayar'
                'status' => 'Dikonfirmasi', // Contoh status pembayaran
                'bukti_pembayaran' => null, // Atau path ke bukti pembayaran jika ada
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $this->command->info('Tagihan Lunas untuk Siti Aminah bulan Juni 2025 tidak ditemukan. Lewati seeding Pembayaran untuknya.');
        }

        // Anda bisa menambahkan data pembayaran lain di sini jika diperlukan
    }
}
