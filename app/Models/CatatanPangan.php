<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanPangan extends Model
{
    use HasFactory;

    // Pastikan user_id masuk ke dalam array fillable ini
    protected $fillable = [
        'user_id',
        'komoditas_id',
        'harga_harian',
        'stok_tersedia',
        'tanggal_lapor',
        'pasar',
    ];

    // Relasi ke Model Komoditas
    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class);
    }
}
