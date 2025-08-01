<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tarif; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session; 

class TarifController extends Controller
{
    /**
     * Menampilkan daftar semua tarif.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil semua data tarif, diurutkan dari yang terbaru
        $tarifs = Tarif::latest()->get();
        return view('admin.tarifs.index', compact('tarifs'));
    }


    /**
     * Menampilkan form untuk membuat tarif baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.tarifs.create');
    }

    /**
     * Menyimpan tarif baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
         // Ganti koma dengan titik pada tarif_perkwh sebelum validasi
        $request->merge([
            'tarif_perkwh' => str_replace(',', '.', $request->input('tarif_perkwh'))
        ]);

        $request->validate([
            'daya' => 'required|integer|unique:tarif,daya',
            'tarif_perkwh' => 'required|numeric|min:0', // Sekarang akan divalidasi sebagai angka dengan titik
        ]);

        Tarif::create([
            'daya' => $request->daya,
            'tarif_perkwh' => $request->tarif_perkwh,
        ]);

        Session::flash('success', 'Tarif berhasil ditambahkan.');
        return redirect()->route('admin.tarifs.index');
    }
    /**
     * Menampilkan detail satu tarif.
     *
     * @param  \App\Models\Tarif  $tarif
     * @return \Illuminate\View\View
     */
    public function show(Tarif $tarif)
    {
        return view('admin.tarifs.show', compact('tarif'));
    }

    /**
     * Menampilkan form untuk mengedit tarif.
     *
     * @param  \App\Models\Tarif  $tarif
     * @return \Illuminate\View\View
     */
    public function edit(Tarif $tarif) // Menggunakan Route Model Binding
    {
        // Pastikan Anda meneruskan variabel $tarif (tunggal)
        return view('admin.tarifs.edit', compact('tarif'));
    }

    /**
     * Memperbarui tarif di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tarif  $tarif
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Tarif $tarif)
   {// Ganti koma dengan titik pada tarif_perkwh sebelum validasi
        $request->merge([
            'tarif_perkwh' => str_replace(',', '.', $request->input('tarif_perkwh'))
        ]);

        $request->validate([
            'daya' => 'required|integer|unique:tarif,daya,' . $tarif->id_tarif . ',id_tarif',
            'tarif_perkwh' => 'required|numeric|min:0', // Sekarang akan divalidasi sebagai angka dengan titik
        ]);

        $tarif->daya = $request->daya;
        $tarif->tarif_perkwh = $request->tarif_perkwh;

        $tarif->save();

        Session::flash('success', 'Tarif berhasil diperbarui.');
        return redirect()->route('admin.tarifs.index');
    }
    /**
     * Menghapus tarif dari database.
     * Berhati-hatilah saat menghapus tarif jika ada pelanggan yang menggunakan tarif ini.
     *
     * @param  \App\Models\Tarif  $tarif
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Tarif $tarif)
    {
        try {
            $tarif->delete();
            return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus tarif. Pastikan tidak ada pelanggan yang menggunakan tarif ini.']);
        }
    }
}