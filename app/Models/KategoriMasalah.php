<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriMasalah extends Model
{
    protected $table = 'kategori_masalah';

    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'prioritas',
    ];

    // Satu kategori dapat digunakan oleh banyak laporan
    public function laporanMasalah(): HasMany
    {
        return $this->hasMany(
            LaporanMasalah::class,
            'kategori_masalah_id'
        );
    }
}
