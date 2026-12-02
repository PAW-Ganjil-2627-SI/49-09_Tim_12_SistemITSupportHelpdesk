<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teknisi extends Model
{
    protected $fillable = [
        'nama_teknisi',
        'keahlian',
        'kontak_internal',
        'ketersediaan',
    ];

    // Satu teknisi dapat menangani banyak laporan
    public function laporanMasalah(): HasMany
    {
        return $this->hasMany(LaporanMasalah::class);
    }
}
