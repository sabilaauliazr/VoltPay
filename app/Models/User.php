<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Pastikan nama tabel jika tidak sesuai konvensi Laravel (yaitu 'users')
    protected $table = 'users';

    // Pastikan primary key jika tidak 'id'
    protected $primaryKey = 'id_user'; // Sesuaikan dengan primary key di tabel users Anda

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'password',
        'nama_admin', // PASTIKAN INI ADA DI SINI
        'id_level',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi dengan model Level
    public function level()
    {
        return $this->belongsTo(Level::class, 'id_level', 'id_level');
    }

    // Jika Anda menggunakan getRouteKeyName() untuk model User, tambahkan ini
    public function getRouteKeyName()
    {
        return 'id_user'; // Sesuaikan dengan primary key di tabel users Anda
    }
}

