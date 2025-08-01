<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penggunaan;
use App\Models\Pelanggan;
use App\Models\Tagihan;
use Carbon\Carbon;

class PenggunaanController extends Controller
{
    /**
     * Menampilkan daftar penggunaan.
     */
    public function index()
    {
        $penggunaans = Penggunaan::with('pelanggan.tarif')->latest()->paginate(10);
        $pelanggans = Pelanggan::all();
        return view('admin.penggunaans.index', compact('penggunaans', 'pelanggans'));
        
    }

    /**
     * Menyimpan penggunaan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'bulan' => 'required|string|in:Januari,Februari,Maret,April,Mei,Juni,Juli,Agustus,September,Oktober,November,Desember',
            'tahun' => 'required|integer|min:2000|max:' . (Carbon::now()->year + 1),
            'meter_awal' => 'required|numeric|min:0',
            'meter_akhir' => 'required|numeric|min:0|gt:meter_awal',
        ]);

        $existingPenggunaan = Penggunaan::where('id_pelanggan', $request->id_pelanggan)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->first();

        if ($existingPenggunaan) {
            return redirect()->back()->withInput()->with('error', 'Penggunaan untuk pelanggan ini pada bulan dan tahun yang sama sudah ada.');
        }

        $jumlahMeter = $request->meter_akhir - $request->meter_awal;

        $penggunaan = Penggunaan::create([
            'id_pelanggan' => $request->id_pelanggan,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'meter_awal' => $request->meter_awal,
            'meter_akhir' => $request->meter_akhir,
            'jumlah_meter' => $jumlahMeter,
            // HAPUS BARIS INI KARENA KOLOM 'tanggal_cek' TIDAK ADA DI DB
            // 'tanggal_cek' => Carbon::now(),
        ]);

        $pelanggan = Pelanggan::find($request->id_pelanggan);
        if ($pelanggan && $pelanggan->tarif) {
            $totalBayar = $jumlahMeter * $pelanggan->tarif->tarif_perkwh;

            Tagihan::create([
                'id_penggunaan' => $penggunaan->id_penggunaan,
                'id_pelanggan' => $request->id_pelanggan,
                'bulan' => $request->bulan,
                'tahun' => $request->tahun,
                'jumlah_meter' => $jumlahMeter,
                'status' => 'Belum Lunas',
                'total_bayar' => $totalBayar,
            ]);
        } else {
            return redirect()->route('admin.penggunaans.index')->with('warning', 'Penggunaan berhasil ditambahkan, tetapi tagihan tidak dapat dibuat karena tarif pelanggan tidak ditemukan.');
        }

        return redirect()->route('admin.penggunaans.index')->with('success', 'Penggunaan dan tagihan berhasil ditambahkan!');
    }

    /**
     * Memperbarui penggunaan di database.
     */
    public function update(Request $request, Penggunaan $penggunaan)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'bulan' => 'required|string|in:Januari,Februari,Maret,April,Mei,Juni,Juli,Agustus,September,Oktober',
            'tahun' => 'required|integer|min:2000|max:' . (Carbon::now()->year + 1),
            'meter_awal' => 'required|numeric|min:0',
            'meter_akhir' => 'required|numeric|min:0|gt:meter_awal',
        ]);

        $existingPenggunaan = Penggunaan::where('id_pelanggan', $request->id_pelanggan)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->where('id_penggunaan', '!=', $penggunaan->id_penggunaan)
            ->first();

        if ($existingPenggunaan) {
            return redirect()->back()->withInput()->with('error', 'Penggunaan untuk pelanggan ini pada bulan dan tahun yang sama sudah ada.');
        }

        $jumlahMeterBaru = $request->meter_akhir - $request->meter_awal;

        $penggunaan->update([
            'id_pelanggan' => $request->id_pelanggan,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'meter_awal' => $request->meter_awal,
            'meter_akhir' => $request->meter_akhir,
            'jumlah_meter' => $jumlahMeterBaru,
            // 'tanggal_cek' tidak diupdate otomatis saat edit, jadi tidak perlu diubah di sini
        ]);

        $tagihan = Tagihan::where('id_penggunaan', $penggunaan->id_penggunaan)->first();
        if ($tagihan) {
            $pelanggan = Pelanggan::find($request->id_pelanggan);
            if ($pelanggan && $pelanggan->tarif) {
                $totalBayarBaru = $jumlahMeterBaru * $pelanggan->tarif->tarif_perkwh;
                $tagihan->update([
                    'jumlah_meter' => $jumlahMeterBaru,
                    'total_bayar' => $totalBayarBaru,
                    'status' => ($tagihan->status === 'Lunas' || $tagihan->status === 'Dikonfirmasi') ? $tagihan->status : 'Belum Lunas',
                ]);
            }
        }

        return redirect()->route('admin.penggunaans.index')->with('success', 'Penggunaan berhasil diperbarui!');
    }

    // ... metode show, edit, destroy lainnya
    public function show(Penggunaan $penggunaan)
    {
        $penggunaan->load('pelanggan.tarif');
        return view('admin.penggunaans.show', compact('penggunaan'));
    }

    public function edit(Penggunaan $penggunaan)
    {
        $pelanggans = Pelanggan::all();
        return view('admin.penggunaans.edit', compact('penggunaan', 'pelanggans'));
    }

    public function destroy(Penggunaan $penggunaan)
    {
        try {
            Tagihan::where('id_penggunaan', $penggunaan->id_penggunaan)->delete();
            $penggunaan->delete();
            return redirect()->route('admin.penggunaans.index')->with('success', 'Penggunaan dan tagihan terkait berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.penggunaans.index')->with('error', 'Gagal menghapus penggunaan: ' . $e->getMessage());
        }
    }
}