<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Menggunakan Authenticatable
use Illuminate\Notifications\Notifiable;

class Pelanggan extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_pelanggan';
    protected $table = 'pelanggan';

    protected $fillable = [
        'nomor_kwh',
        'username',
        'password',
        'nama_pelanggan',
        'alamat',
        'id_tarif',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getAuthIdentifierName()
    {
        return 'username'; // Atau 'nomor_kwh' jika itu yang digunakan untuk login
    }

    public function getAuthPassword()
    {
        return $this->password;
    }

    // Relasi dengan model Tarif
    public function tarif()
    {
        return $this->belongsTo(Tarif::class, 'id_tarif', 'id_tarif');
    }

    // Relasi dengan model Penggunaan
    public function penggunaan()
    {
        return $this->hasMany(Penggunaan::class, 'id_pelanggan', 'id_pelanggan');
    }

    // Relasi dengan model Tagihan (melalui penggunaan)
    // Atau langsung jika id_pelanggan ada di tabel tagihan
    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'id_pelanggan', 'id_pelanggan');
    }

    // Relasi dengan model Pembayaran (langsung jika id_pelanggan ada di tabel pembayaran)
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_pelanggan', 'id_pelanggan');
    }

    // Untuk fitur remember me
    public function getRememberToken()
    {
        return $this->remember_token;
    }

    public function setRememberToken($value)
    {
        $this->remember_token = $value;
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }
}
