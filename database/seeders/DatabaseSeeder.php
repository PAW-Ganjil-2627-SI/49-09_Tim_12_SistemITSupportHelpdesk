<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (!User::where('email', 'admin@helpdesk.com')->exists()) {
            User::create([
                'name'     => 'Admin',
                'email'    => 'admin@helpdesk.com',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]);
        }

        if (!User::where('email', 'user@helpdesk.com')->exists()) {
            User::create([
                'name'     => 'User Demo',
                'email'    => 'user@helpdesk.com',
                'password' => Hash::make('password'),
                'role'     => 'user',
            ]);
        }

        $this->call([
            KategoriMasalahSeeder::class,
            TeknisiSeeder::class,
            ArtikelSeeder::class,
            LaporanMasalahSeeder::class,
        ]);
    }
}