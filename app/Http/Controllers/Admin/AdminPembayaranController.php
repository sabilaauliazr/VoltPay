<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Tagihan;

class AdminPembayaranController extends Controller // Nama kelas harus sesuai dengan nama file
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembayarans = Pembayaran::with('tagihan.penggunaan.pelanggan')->latest()->get();
        return view('admin.pembayarans.index', compact('pembayarans'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load('tagihan.penggunaan.pelanggan.tarif');
        return view('admin.pembayarans.show', compact('pembayaran'));
    }

    /**
     * Mengkonfirmasi status pembayaran.
     */
    public function confirm(Pembayaran $pembayaran)
    {
        if ($pembayaran->status === 'Menunggu Konfirmasi') {
            $pembayaran->status = 'Dikonfirmasi';
            $pembayaran->save();
            return redirect()->route('admin.pembayarans.index')->with('success', 'Pembayaran berhasil dikonfirmasi.');
        }
        return redirect()->route('admin.pembayarans.index')->with('error', 'Pembayaran tidak dapat dikonfirmasi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pembayaran $pembayaran)
    {
        try {
            $pembayaran->delete();
            return redirect()->route('admin.pembayarans.index')->with('success', 'Pembayaran berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.pembayarans.index')->with('error', 'Gagal menghapus pembayaran: ' . $e->getMessage());
        }
    }
}