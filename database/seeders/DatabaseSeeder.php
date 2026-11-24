<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teknisi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data awal User (Meli)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Data awal Teknisi (Mytha)

        // Teknisi Network
        Teknisi::firstOrCreate(
            ['nama_teknisi' => 'Mytha Ananda'],
            [
                'keahlian' => 'Network',
                'kontak_internal' => '@mythaans',
                'ketersediaan' => 24,
            ]
        );

        // Teknisi Hardware
        Teknisi::firstOrCreate(
            ['nama_teknisi' => 'Budi Santoso'],
            [
                'keahlian' => 'Hardware',
                'kontak_internal' => '@budi',
                'ketersediaan' => 6,
            ]
        );

        // Teknisi DB (untuk kategori Software)
        Teknisi::firstOrCreate(
            ['nama_teknisi' => 'Husnul'],
            [
                'keahlian' => 'DB',
                'kontak_internal' => '081234567890',
                'ketersediaan' => 24,
            ]
        );
    }
}
