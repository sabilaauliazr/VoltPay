<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan; 
use App\Models\Tarif; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; 

class PelangganController extends Controller
{
    /**
     * Menampilkan daftar semua pelanggan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $pelanggans = Pelanggan::with('tarif')->latest()->get(); // Eager load relasi tarif
        return view('admin.pelanggans.index', compact('pelanggans'));
    }

    /**
     * Menampilkan form untuk membuat pelanggan baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $tarifs = Tarif::all(); // Ambil semua tarif untuk dropdown
        return view('admin.pelanggans.create', compact('tarifs'));
    }

    /**
     * Menyimpan pelanggan baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'username' => 'required|string|max:100|unique:pelanggan,username',
            'password' => 'required|string|min:8|confirmed',
            'nomor_kwh' => 'required|string|max:50|unique:pelanggan,nomor_kwh',
            'nama_pelanggan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'id_tarif' => 'required|exists:tarif,id_tarif',
        ]);

        Pelanggan::create([
            'username' => $validatedData['username'],
            'password' => Hash::make($validatedData['password']),
            'nomor_kwh' => $validatedData['nomor_kwh'],
            'nama_pelanggan' => $validatedData['nama_pelanggan'],
            'alamat' => $validatedData['alamat'],
            'id_tarif' => $validatedData['id_tarif'],
        ]);

        return redirect()->route('admin.pelanggans.index')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu pelanggan.
     *
     * @param  \App\Models\Pelanggan  $pelanggan
     * @return \Illuminate\View\View
     */
    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load('tarif'); // Eager load relasi tarif
        return view('admin.pelanggan.show', compact('pelanggan'));
    }

    /**
     * Menampilkan form untuk mengedit pelanggan.
     *
     * @param  \App\Models\Pelanggan  $pelanggan
     * @return \Illuminate\View\View
     */
    public function edit(Pelanggan $pelanggan)
    {
        $tarifs = Tarif::all();
        return view('admin.pelanggans.edit', compact('pelanggan', 'tarifs'));
    }

    /**
     * Memperbarui pelanggan di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pelanggan  $pelanggan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $rules = [
            'username' => 'required|string|max:100|unique:pelanggan,username,' . $pelanggan->id_pelanggan . ',id_pelanggan',
            'nomor_kwh' => 'required|string|max:50|unique:pelanggan,nomor_kwh,' . $pelanggan->id_pelanggan . ',id_pelanggan',
            'nama_pelanggan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'id_tarif' => 'required|exists:tarif,id_tarif',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        $validatedData = $request->validate($rules);

        $pelanggan->username = $validatedData['username'];
        $pelanggan->nomor_kwh = $validatedData['nomor_kwh'];
        $pelanggan->nama_pelanggan = $validatedData['nama_pelanggan'];
        $pelanggan->alamat = $validatedData['alamat'];
        $pelanggan->id_tarif = $validatedData['id_tarif'];

        if ($request->filled('password')) {
            $pelanggan->password = Hash::make($validatedData['password']);
        }

        $pelanggan->save();

        return redirect()->route('admin.pelanggans.index')->with('success', 'Pelanggan berhasil diperbarui!');
    }

    /**
     * Menghapus pelanggan dari database.
     * Hati-hati dengan penghapusan pelanggan, karena akan menghapus semua data terkait (penggunaan, tagihan, pembayaran).
     * Pastikan onDelete('cascade') sudah diatur di migrasi.
     *
     * @param  \App\Models\Pelanggan  $pelanggan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Pelanggan $pelanggan)
    {
        try {
            $pelanggan->delete();
            return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus pelanggan. Pastikan semua data terkait (penggunaan, tagihan, pembayaran) telah dihapus atau diatur cascade delete di migrasi.']);
        }
    }
}