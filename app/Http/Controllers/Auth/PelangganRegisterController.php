<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Tarif;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PelangganRegisterController extends Controller
{
    /**
     * Menampilkan form pendaftaran pelanggan.
     */
    public function showRegistrationForm()
    {
        $tarifs = Tarif::all();
        // KOREKSI: Ubah nama view ke lokasi yang benar (misal: 'pelanggan_register')
        return view('pelanggan_register', compact('tarifs')); // Asumsi file ada di resources/views/pelanggan_register.blade.php
    }

    /**
     * Menangani proses pendaftaran pelanggan baru.
     */
    public function register(Request $request)
    {
        // KOREKSI: Hapus validasi 'email' dari field 'username'
        $request->validate([
            'nomor_kwh' => 'required|string|max:255|unique:pelanggan,nomor_kwh',
            'username' => 'required|string|max:255|unique:pelanggan,username', // Mengizinkan username biasa
            'password' => 'required|string|min:8|confirmed',
            'nama_pelanggan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'id_tarif' => 'required|exists:tarif,id_tarif',
        ]);

        try {
            $pelanggan = Pelanggan::create([
                'nomor_kwh' => $request->nomor_kwh,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'nama_pelanggan' => $request->nama_pelanggan,
                'alamat' => $request->alamat,
                'id_tarif' => $request->id_tarif,
                'status' => 'Aktif',
            ]);

            Session::flash('success', 'Pendaftaran berhasil! Silakan login dengan akun Anda.');
            return redirect()->route('pelanggan.login');
        } catch (\Exception $e) {
            Session::flash('error', 'Pendaftaran gagal: ' . $e->getMessage());
            $tarifs = Tarif::all(); // Muat ulang tarif untuk dropdown
            // KOREKSI: Ubah nama view ke lokasi yang benar di sini juga
            return view('pelanggan_register', compact('tarifs'))->withErrors($request->all())->withInput();
        }
    }
}
