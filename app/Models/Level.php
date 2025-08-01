<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    use HasFactory;

    protected $table = 'levels'; // Nama tabel di database
    protected $primaryKey = 'id_level'; // <<<--- PASTIKAN INI ADA JIKA PK BUKAN 'id'
    public $incrementing = true; // Jika PK auto-increment
    protected $keyType = 'int'; // Tipe data PK

    protected $fillable = ['nama_level']; // Kolom yang boleh diisi
    public $timestamps = true; // Jika ada created_at dan updated_at

    public function getRouteKeyName()
    {
        return 'id_level';
    }

}
