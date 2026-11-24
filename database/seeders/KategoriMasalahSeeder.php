<?php

namespace Database\Seeders;

use App\Models\KategoriMasalah;
use Illuminate\Database\Seeder;

class KategoriMasalahSeeder extends Seeder
{
    public function run(): void
    {
        if (KategoriMasalah::query()->exists()) {
            return;
        }

        $data = [
            ['nama_kategori' => 'Hardware', 'deskripsi' => 'Masalah perangkat keras seperti PC, printer, atau monitor.', 'prioritas' => '24 Jam'],
            ['nama_kategori' => 'Software', 'deskripsi' => 'Masalah aplikasi, instalasi, atau sistem operasi.', 'prioritas' => '48 Jam'],
            ['nama_kategori' => 'Network',  'deskripsi' => 'Masalah jaringan, WiFi, atau koneksi internet.', 'prioritas' => '6 Jam'],
        ];

        foreach ($data as $item) {
            KategoriMasalah::create($item);
        }
    }
}
