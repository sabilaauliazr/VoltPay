<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Level; // Pastikan Anda sudah membuat Model Level

class LevelController extends Controller
{
    /**
     * Display a listing of the resource.
     * Tampilkan daftar sumber daya.
     */
    public function index()
    {
        $levels = Level::all(); // Mengambil semua data level dari database
        return view('admin.levels.index', compact('levels')); // Mengirim data ke view
    }

    /**
     * Show the form for creating a new resource.
     * Tampilkan formulir untuk membuat sumber daya baru.
     */
    public function create()
    {
        return view('admin.levels.create'); // Tampilkan view form tambah level
    }

    /**
     * Store a newly created resource in storage.
     * Simpan sumber daya yang baru dibuat ke penyimpanan.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'nama_level' => 'required|string|max:255|unique:levels,nama_level', // 'levels' adalah nama tabel Anda
        ]);

        // Buat instance Level baru dan simpan ke database
        Level::create([
            'nama_level' => $request->nama_level,
        ]);

        // Redirect kembali ke halaman index dengan pesan sukses
        // Menggunakan flash() adalah cara modern untuk session one-time
        $request->session()->flash('success', 'Level berhasil ditambahkan!');
        return redirect()->route('admin.levels.index');
    }

    /**
     * Display the specified resource.
     * Tampilkan sumber daya yang ditentukan.
     * (Untuk method show biasanya tidak terlalu sering digunakan untuk CRUD sederhana)
     */
    // public function show(Level $level)
    // {
    //     // return view('admin.levels.show', compact('level'));
    // }

    /**
     * Show the form for editing the specified resource.
     * Tampilkan formulir untuk mengedit sumber daya yang ditentukan.
     */
    public function edit(Level $level) // Laravel akan otomatis mencari Level berdasarkan ID di URL
    {
        return view('admin.levels.edit', compact('level')); // Kirim data level yang akan diedit ke view
    }

    /**
     * Update the specified resource in storage.
     * Perbarui sumber daya yang ditentukan di penyimpanan.
     */
    public function update(Request $request, Level $level)
    {
        // Validasi input
        $request->validate([
           'nama_level' => 'required|string|max:255|unique:levels,nama_level,' . $level->id_level . ',id_level',
        ]);

        // Perbarui data level
        $level->update([
            'nama_level' => $request->nama_level,
        ]);
         return redirect()->route('admin.levels.index')->with('success', 'Level berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * Hapus sumber daya yang ditentukan dari penyimpanan.
     */
    public function destroy(Level $level)
    {
        try {
            $level->delete(); // Hapus data level
            $successMessage = 'Level berhasil dihapus!';
            return redirect()->route('admin.levels.index')->with('success', $successMessage);
        } catch (\Exception $e) {
            // Tangani error jika terjadi kendala (misal, karena ada relasi data)
            $errorMessage = 'Gagal menghapus level. Mungkin ada data lain yang terkait.';
            return redirect()->route('admin.levels.index')->with('error', $errorMessage);
        }
    }
}