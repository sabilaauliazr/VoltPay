<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pembayaran; // Pastikan model Pembayaran diimpor
use App\Models\Tagihan;    // Pastikan model Tagihan diimpor
use App\Models\Pelanggan;  // Pastikan model Pelanggan diimpor
use Carbon\Carbon; // Untuk bekerja dengan tanggal

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan pembayaran.
     */
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', Carbon::now()->format('m'));
        $tahun = $request->input('tahun', Carbon::now()->format('Y'));

        // Ambil total pembayaran yang sudah dikonfirmasi untuk bulan dan tahun yang dipilih
        $totalPembayaran = Pembayaran::whereMonth('tanggal_bayar', $bulan)
                                     ->whereYear('tanggal_bayar', $tahun)
                                     ->where('status', 'Dikonfirmasi') // Hanya pembayaran yang sudah dikonfirmasi
                                     ->sum('jumlah_bayar');

        // Ambil total tagihan yang belum lunas untuk bulan dan tahun yang dipilih
        $totalTagihanBelumBayar = Tagihan::whereMonth('created_at', $bulan) // Asumsi created_at relevan untuk bulan tagihan
                                         ->whereYear('created_at', $tahun)
                                         ->where('status', 'Belum Lunas')
                                         ->sum('total_bayar');

        // Ambil jumlah tagihan yang belum lunas untuk bulan dan tahun yang dipilih
        $jumlahTagihanBelumBayar = Tagihan::whereMonth('created_at', $bulan)
                                          ->whereYear('created_at', $tahun)
                                          ->where('status', 'Belum Lunas')
                                          ->count();

        // Ambil total pelanggan terdaftar
        $totalPelanggan = Pelanggan::count();

        // KOREKSI: Ambil daftar pembayaran detail untuk tabel
        // Pastikan relasi tagihan dan penggunaan dimuat agar bulan/tahun tagihan bisa diakses
        $daftarPembayaran = Pembayaran::with(['tagihan.penggunaan.pelanggan'])
                                     ->whereMonth('tanggal_bayar', $bulan)
                                     ->whereYear('tanggal_bayar', $tahun)
                                     ->latest('tanggal_bayar') // Urutkan berdasarkan tanggal pembayaran terbaru
                                     ->get();


        // Definisi daftar bulan untuk dropdown di view
        $listBulan = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        ];

        // Ambil daftar tahun (misalnya, 5 tahun terakhir dan 5 tahun ke depan)
        $currentYear = Carbon::now()->year;
        $listTahun = range($currentYear - 5, $currentYear + 5);


        return view('admin.laporan.index', compact(
            'totalPembayaran',
            'totalTagihanBelumBayar',
            'jumlahTagihanBelumBayar',
            'totalPelanggan',
            'daftarPembayaran',
            'bulan',
            'tahun',
            'listBulan',
            'listTahun'
        ));
    }

    // Anda bisa menambahkan metode lain untuk laporan yang lebih spesifik
}
