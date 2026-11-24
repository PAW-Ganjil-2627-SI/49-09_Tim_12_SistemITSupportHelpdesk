<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriMasalah extends Model
{
    protected $table = 'kategori_masalah';

    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'prioritas',
    ];
}