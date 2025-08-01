<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TagihanController extends Controller
{
    public function index()
    {
        // Ambil ID pelanggan yang sedang login (menggunakan guard 'pelanggan')
        $idPelanggan = Auth::guard('pelanggan')->user()->id_pelanggan;

        // Ambil semua tagihan untuk pelanggan yang sedang login
        // Eager load relasi yang dibutuhkan (penggunaan, pelanggan, pembayaran)
        $tagihan = Tagihan::where('id_pelanggan', $idPelanggan)
                            ->with(['penggunaan', 'pelanggan.tarif', 'pembayaran'])
                            ->latest()
                            ->get();

        return view('pelanggan.tagihan.index', compact('tagihan'));
    }

    public function show(Tagihan $tagihan)
    {
        // Pastikan tagihan yang diakses adalah milik pelanggan yang login
        if ($tagihan->id_pelanggan !== Auth::guard('pelanggan')->user()->id_pelanggan) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Load relasi yang diperlukan untuk detail
        $tagihan->load(['penggunaan', 'pelanggan.tarif', 'pembayaran']);

        return view('pelanggan.tagihan.show', compact('tagihan'));
    }
}
