<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_tarif'; // PASTIKAN INI
    protected $table = 'tarif'; // PASTIKAN INI 'tarif' (tunggal)

    protected $fillable = [
        'daya',
        'tarif_perkwh',
    ];

    public $timestamps = true;

    // Penting untuk Route Model Binding jika primary key bukan 'id'
    public function getRouteKeyName()
    {
        return 'id_tarif';
    }
}