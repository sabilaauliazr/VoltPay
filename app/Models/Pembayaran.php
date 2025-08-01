<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $incrementing = true;
    public $timestamps = true; // Jika tidak menggunakan created_at dan updated_at

    protected $fillable = [
        'id_tagihan',
        'id_pelanggan',
        'tanggal_bayar',
        'bulan_bayar',
        'tahun_bayar',
        'jumlah_bayar',
        'biaya_admin',
        'total_bayar',
        'status',
        'bukti_pembayaran',
        'metode_pembayaran',
    ];

    // *** KOREKSI PASTI: Pastikan 'updated_at' ada di casts ***
    protected $casts = [
        'tanggal_bayar' => 'datetime', // Ini sudah kita tambahkan sebelumnya
        'created_at' => 'datetime',    // Ini sudah kita tambahkan sebelumnya
        'updated_at' => 'datetime',    // <--- TAMBAHKAN BARIS INI
    ];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'id_tagihan', 'id_tagihan');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }
}