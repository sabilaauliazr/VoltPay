<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarif; // Import model Tarif untuk dropdown pendaftaran

class WelcomeController extends Controller
{
    /**
     * Menampilkan halaman selamat datang dengan opsi login dan register.
     */
    public function index()
    {
         $tarifs = Tarif::all(); // Ambil semua data tarif untuk dropdown di form register
        return view('welcome', compact('tarifs'));
    }
}