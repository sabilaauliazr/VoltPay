<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PelangganLoginController;
use App\Http\Controllers\Auth\PelangganRegisterController;

// Controller Admin 
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PenggunaanController as AdminPenggunaanController;
use App\Http\Controllers\Admin\TagihanController as AdminTagihanController;
use App\Http\Controllers\Admin\AdminPembayaranController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\Admin\PelangganController as AdminPelangganController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;

// Controller Pelanggan
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\Pelanggan\TagihanController as PelangganTagihanController;
use App\Http\Controllers\Pelanggan\ProfilController;
use App\Http\Controllers\Pelanggan\PenggunaanController as PelangganPenggunaanController;
use App\Http\Controllers\Pelanggan\PelangganPembayaranController;

// Rute Utama
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Admin Routes 
Route::prefix('admin')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [LoginController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::resource('penggunaans', AdminPenggunaanController::class, ['as' => 'admin']);
        Route::resource('tagihans', AdminTagihanController::class, ['except' => ['create', 'store'], 'as' => 'admin']);
        Route::resource('pembayarans', AdminPembayaranController::class, ['as' => 'admin']);
        Route::post('pembayarans/{pembayaran}/confirm', [AdminPembayaranController::class, 'confirm'])->name('admin.pembayarans.confirm');
        Route::resource('levels', LevelController::class, ['as' => 'admin']);
        Route::resource('users', UserController::class, ['as' => 'admin']);
        Route::resource('tarifs', TarifController::class, ['as' => 'admin']);
        Route::resource('pelanggans', AdminPelangganController::class, ['as' => 'admin']);
        Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('admin.laporan.index');
    });
});

// Pelanggan Routes
Route::prefix('pelanggan')->group(function () {
    Route::get('/register', [PelangganRegisterController::class, 'showRegistrationForm'])->name('pelanggan.register');
    Route::post('/register', [PelangganRegisterController::class, 'register'])->name('pelanggan.register.post');
    Route::get('/login', [PelangganLoginController::class, 'showLoginForm'])->name('pelanggan.login');
    Route::post('/login', [PelangganLoginController::class, 'login'])->name('pelanggan.login.post');
    Route::post('/logout', [PelangganLoginController::class, 'logout'])->name('pelanggan.logout');

    Route::middleware('auth:pelanggan')->group(function () {
        Route::get('/dashboard', [PelangganDashboardController::class, 'index'])->name('pelanggan.dashboard');

        // Tagihan
        Route::get('/tagihan', [PelangganTagihanController::class, 'index'])->name('pelanggan.tagihan.index');
        Route::get('/tagihan/{tagihan}', [PelangganTagihanController::class, 'show'])->name('pelanggan.tagihan.show');

        // Profil
        Route::get('/profil', [ProfilController::class, 'index'])->name('pelanggan.profil.index');
        // Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('pelanggan.profil.edit'); // Jika butuh halaman edit terpisah
        Route::put('/profil', [ProfilController::class, 'update'])->name('pelanggan.profil.update');

        // Penggunaan (hanya index)
        Route::get('penggunaan', [PelangganPenggunaanController::class, 'index'])->name('pelanggan.penggunaan.index');

        // Pembayaran (hanya index)
        Route::get('pembayaran', [PelangganPembayaranController::class, 'index'])->name('pelanggan.pembayaran.index');

        // Fungsi pembayaran dari dashboard
        Route::get('/cek-tagihan-form', [PelangganDashboardController::class, 'cekTagihanForm'])->name('pelanggan.cek_tagihan_form'); // Ini mungkin tidak terpakai jika cek tagihan langsung di dashboard
        Route::post('/cek-tagihan', [PelangganDashboardController::class, 'cekTagihan'])->name('pelanggan.cek_tagihan');
        Route::post('/bayar-tagihan', [PelangganDashboardController::class, 'bayarTagihan'])->name('pelanggan.bayar_tagihan');

        // Riwayat dari dashboard (sudah ada di controller masing-masing)
        // Route::get('/riwayat-penggunaan', [PelangganDashboardController::class, 'riwayatPenggunaan'])->name('pelanggan.riwayat_penggunaan');
        // Route::get('/riwayat-pembayaran', [PelangganDashboardController::class, 'riwayatPembayaran'])->name('pelanggan.riwayat_pembayaran');
    });
});