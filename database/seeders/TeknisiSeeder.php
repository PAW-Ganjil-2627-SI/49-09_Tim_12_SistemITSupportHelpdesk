<?php

namespace Database\Seeders;

use App\Models\Teknisi;
use Illuminate\Database\Seeder;

class TeknisiSeeder extends Seeder
{
    public function run(): void
    {
        $daftarTeknisi = [
            [
                'nama_teknisi' => 'Andi Pratama',
                'keahlian' => 'Hardware',
                'kontak_internal' => '081234567801',
                'ketersediaan' => 6,
            ],
            [
                'nama_teknisi' => 'Bima Saputra',
                'keahlian' => 'Hardware',
                'kontak_internal' => '081234567802',
                'ketersediaan' => 24,
            ],
            [
                'nama_teknisi' => 'Citra Lestari',
                'keahlian' => 'Hardware',
                'kontak_internal' => '081234567803',
                'ketersediaan' => 48,
            ],
            [
                'nama_teknisi' => 'Dimas Ramadhan',
                'keahlian' => 'Network',
                'kontak_internal' => '081234567804',
                'ketersediaan' => 6,
            ],
            [
                'nama_teknisi' => 'Fajar Nugraha',
                'keahlian' => 'Network',
                'kontak_internal' => '081234567805',
                'ketersediaan' => 24,
            ],
            [
                'nama_teknisi' => 'Gita Maharani',
                'keahlian' => 'Network',
                'kontak_internal' => '081234567806',
                'ketersediaan' => 48,
            ],
            [
                'nama_teknisi' => 'Hana Putri',
                'keahlian' => 'DB',
                'kontak_internal' => '081234567807',
                'ketersediaan' => 6,
            ],
            [
                'nama_teknisi' => 'Iqbal Maulana',
                'keahlian' => 'DB',
                'kontak_internal' => '081234567808',
                'ketersediaan' => 24,
            ],
            [
                'nama_teknisi' => 'Jihan Aulia',
                'keahlian' => 'DB',
                'kontak_internal' => '081234567809',
                'ketersediaan' => 48,
            ],
        ];

        foreach ($daftarTeknisi as $data) {
            Teknisi::firstOrCreate(
                ['nama_teknisi' => $data['nama_teknisi']],
                $data
            );
        }
    }
}
