<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanMasalah extends Model
{
    protected $table = 'laporan_masalah';

    protected $fillable = [
        'user_id',
        'kategori_masalah_id',
        'teknisi_id',
        'judul',
        'deskripsi',
        'kontak_user',
        'status',
    ];

    public function kategoriMasalah()
    {
        return $this->belongsTo(KategoriMasalah::class, 'kategori_masalah_id');
    }

    public function teknisi()
    {
        return $this->belongsTo(Teknisi::class, 'teknisi_id');
    }
}