<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanMasalah extends Model
{
    protected $table = 'laporan_masalah';

    protected $fillable = [
        'user_id',
        'kategori_masalah_id',
        'teknisi_id',
        'judul',
        'deskripsi',
        'status',
        'kontak_user',
    ];

    // Relasi ke pengguna yang membuat laporan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke kategori masalah (Meli)
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMasalah::class, 'kategori_masalah_id');
    }

    // Relasi alternatif untuk kompatibilitas kode Mytha
    public function kategoriMasalah(): BelongsTo
    {
        return $this->belongsTo(KategoriMasalah::class, 'kategori_masalah_id');
    }

    // Relasi ke teknisi (Mytha)
    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(Teknisi::class, 'teknisi_id');
    }
}
