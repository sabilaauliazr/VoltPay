<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pembayaran;
use App\Models\Tagihan;

class PelangganPembayaranController extends Controller
{
    /**
     * Display a listing of the resource (Riwayat Pembayaran).
     */
    public function index()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        $pembayarans = Pembayaran::where('id_pelanggan', $pelanggan->id_pelanggan)
                                 ->with('tagihan')
                                 ->latest()
                                 ->paginate(10);
        return view('pelanggan.pembayaran.index', compact('pembayarans'));
    }

    // Metode 'show' dihapus karena tidak lagi digunakan.
    /*
    public function show(Pembayaran $pembayaran)
    {
        if ($pembayaran->id_pelanggan !== Auth::guard('pelanggan')->id()) {
            abort(403, 'Unauthorized action. Anda tidak memiliki akses ke pembayaran ini.');
        }
        $pembayaran->load('tagihan.penggunaan.pelanggan.tarif');
        return view('pelanggan.pembayaran.show', compact('pembayaran'));
    }
    */
}