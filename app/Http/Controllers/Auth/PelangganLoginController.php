<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // KOREKSI: Pastikan fasad Auth diimpor
use Illuminate\Support\Facades\Session; // Untuk flash message

class PelangganLoginController extends Controller
{
    /**
     * Menampilkan form login pelanggan.
     */
    public function showLoginForm()
    {
        // KOREKSI: Pastikan nama view sesuai dengan lokasi file Anda
        return view('auth.pelanggan_login');
    }

    /**
     * Menangani proses login pelanggan.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        // Coba autentikasi menggunakan guard 'pelanggan'
        if (Auth::guard('pelanggan')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            Session::flash('success', 'Login berhasil! Selamat datang.');
            return redirect()->intended(route('pelanggan.dashboard')); // Arahkan ke dashboard pelanggan
        }

        // Jika autentikasi gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    /**
     * Menangani proses logout pelanggan.
     */
    public function logout(Request $request)
    {
        Auth::guard('pelanggan')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Session::flash('success', 'Anda telah logout.');
        return redirect()->route('welcome'); // Arahkan kembali ke halaman welcome
    }
}
