<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Tambahkan ini jika ada password

class ProfilController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        return view('pelanggan.profil.index', compact('pelanggan'));
    }

    public function edit()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        return view('pelanggan.profil.edit', compact('pelanggan'));
    }

    public function update(Request $request)
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:pelanggan,username,' . $pelanggan->id_pelanggan . ',id_pelanggan',
            // 'password' => 'nullable|string|min:8|confirmed', // Jika ada fitur ubah password
        ]);

        $pelanggan->nama_pelanggan = $request->nama_pelanggan;
        $pelanggan->alamat = $request->alamat;
        $pelanggan->username = $request->username;

        // Jika ada fitur ubah password
        // if ($request->filled('password')) {
        //     $pelanggan->password = Hash::make($request->password);
        // }

        $pelanggan->save();

        return redirect()->route('pelanggan.dashboard')->with('success', 'Profil berhasil diperbarui!');
    }
}