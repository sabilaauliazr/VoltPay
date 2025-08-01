<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Opsional, jika ingin menampilkan nama admin

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Contoh data yang bisa dilewatkan ke view
        $adminName = Auth::user()->nama_admin; // Mengambil nama admin yang sedang login
        return view('admin.dashboard', compact('adminName'));
    }
}