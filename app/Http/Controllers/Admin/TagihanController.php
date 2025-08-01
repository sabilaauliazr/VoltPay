<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tagihan;
use Carbon\Carbon; // Pastikan Carbon diimpor

class TagihanController extends Controller
{
    /**
     * Menampilkan daftar tagihan.
     */
    public function index()
    {
        // KOREKSI: Memuat relasi 'penggunaan' dan 'pelanggan'
        $tagihans = Tagihan::with(['penggunaan.pelanggan', 'pelanggan.tarif'])->latest()->paginate(10);
        return view('admin.tagihans.index', compact('tagihans'));
    }

    /**
     * Menampilkan detail tagihan tertentu.
     */
    public function show(Tagihan $tagihan)
    {
        // KOREKSI: Memuat relasi yang diperlukan untuk tampilan detail
        $tagihan->load(['penggunaan.pelanggan.tarif', 'pembayaran']);
        return view('admin.tagihans.show', compact('tagihan'));
    }

    /**
     * Menampilkan form untuk mengedit tagihan.
     */
    public function edit(Tagihan $tagihan)
    {
        // KOREKSI: Memuat relasi yang diperlukan untuk form edit
        $tagihan->load('penggunaan.pelanggan');
        return view('admin.tagihans.edit', compact('tagihan'));
    }

    /**
     * Memperbarui tagihan di database.
     */
    public function update(Request $request, Tagihan $tagihan)
    {
        $request->validate([
            'status' => 'required|string|in:Belum Lunas,Menunggu Konfirmasi,Lunas',
            // Kolom lain seperti total_bayar, jumlah_meter biasanya dihitung dari penggunaan,
            // jadi tidak boleh diubah langsung di sini kecuali ada alasan khusus.
            // Jika Anda ingin admin bisa mengubah total_bayar secara manual, tambahkan validasinya.
            // 'total_bayar' => 'required|numeric|min:0',
        ]);

        $tagihan->status = $request->status;
        // Jika Anda ingin mengizinkan update total_bayar secara manual, uncomment baris ini:
        // $tagihan->total_bayar = $request->total_bayar;
        $tagihan->save();

        return redirect()->route('admin.tagihans.index')->with('success', 'Status tagihan berhasil diperbarui.');
    }

    /**
     * Menghapus tagihan dari database.
     */
    public function destroy(Tagihan $tagihan)
    {
        try {
            // Hapus pembayaran terkait terlebih dahulu jika ada
            $tagihan->pembayaran()->delete();
            $tagihan->delete();
            return redirect()->route('admin.tagihans.index')->with('success', 'Tagihan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.tagihans.index')->with('error', 'Gagal menghapus tagihan: ' . $e->getMessage());
        }
    }
}