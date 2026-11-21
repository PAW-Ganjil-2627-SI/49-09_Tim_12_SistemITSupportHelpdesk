<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teknisi;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Teknisi::create([
            'nama_teknisi' => 'Mytha Ananda',
            'keahlian' => 'Network',
            'kontak_internal' => '@mythaans',
        ]);

        Teknisi::create([
            'nama_teknisi' => 'Budi Santoso',
            'keahlian' => 'Hardware',
            'kontak_internal' => '@budi',
        ]);
    }
}