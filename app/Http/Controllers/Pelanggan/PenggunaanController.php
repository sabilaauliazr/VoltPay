<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Penggunaan;

class PenggunaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        $penggunaans = Penggunaan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                 ->latest()
                                 ->paginate(10);
        return view('pelanggan.penggunaan.index', compact('penggunaans'));
    }
}