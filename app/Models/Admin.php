<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    // Pastikan ini mengarah ke tabel admin Anda, yaitu 'users'
    protected $table = 'users';

    // Pastikan ini adalah primary key di tabel 'users' untuk admin, yaitu 'id_user'
    protected $primaryKey = 'id_user';

    // Laravel secara default menganggap primary key adalah auto-increment integer.
    // Jika id_user bukan integer atau bukan auto-increment, set public $incrementing = false;
    // public $incrementing = false; // Hanya jika id_user bukan auto-increment integer
    // protected $keyType = 'string'; // Hanya jika id_user adalah string (misal UUID)

    // Karena ada created_at dan updated_at di tabel users Anda
    public $timestamps = true;

    protected $fillable = [
        'username',   // Ada di screenshot database Anda
        'password',
        'nama_admin', // Ada di screenshot database Anda
        'level',      // Asumsi ada kolom 'level' untuk membedakan role admin
    ];

    protected $hidden = [
        'password',
        'remember_token', // Jika Anda menggunakan fitur "remember me"
    ];

    protected $casts = [
        'email_verified_at' => 'datetime', // Jika Anda punya kolom ini
    ];

    // Fungsi untuk mendapatkan nama guard yang digunakan oleh model ini
    public function guardName()
    {
        return 'admin';
    }
}