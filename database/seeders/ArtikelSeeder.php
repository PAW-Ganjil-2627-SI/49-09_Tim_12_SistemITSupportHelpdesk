<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $daftarPanduan = [
            [
                'kategori' => 'SOFTWARE',
                'judul' => 'Cara Reset Password',
                'deskripsi' => 'Panduan untuk mengatur ulang password akun ketika pengguna lupa password atau ingin menggantinya.',
                'langkah' => "1. Buka halaman login aplikasi.\n2. Periksa kembali email dan password yang dimasukkan.\n3. Jika lupa password, hubungi administrator IT Support untuk bantuan reset password.\n4. Setelah password direset, masukkan password baru.\n5. Login kembali menggunakan akun tersebut.\n6. Pastikan berhasil masuk ke aplikasi."
            ],
            [
                'kategori' => 'NETWORK',
                'judul' => 'Cara Mengatasi WiFi Tidak Terhubung',
                'deskripsi' => 'Panduan mengatasi perangkat komputer atau laptop yang tidak dapat terhubung ke jaringan WiFi.',
                'langkah' => "1. Pastikan WiFi pada laptop sudah aktif.\n2. Periksa apakah jaringan WiFi tersedia.\n3. Pilih jaringan WiFi yang digunakan.\n4. Masukkan password WiFi dengan benar.\n5. Jika belum terhubung, matikan dan aktifkan kembali WiFi.\n6. Restart laptop apabila koneksi masih bermasalah.\n7. Hubungi IT Support jika masalah belum terselesaikan."
            ],
            [
                'kategori' => 'HARDWARE',
                'judul' => 'Cara Mengatasi Printer Tidak Mencetak',
                'deskripsi' => 'Panduan pemeriksaan awal ketika printer tidak merespons perintah cetak dari komputer.',
                'langkah' => "1. Pastikan printer dalam keadaan menyala.\n2. Periksa kabel daya dan kabel USB atau koneksi jaringan.\n3. Pastikan kertas tersedia di tempat kertas.\n4. Periksa apakah tinta atau toner masih tersedia.\n5. Periksa antrean dokumen pada komputer.\n6. Coba lakukan pencetakan ulang.\n7. Jika printer masih tidak berfungsi, hubungi IT Support."
            ],
            [
                'kategori' => 'SOFTWARE',
                'judul' => 'Cara Mengatasi Aplikasi Tidak Bisa Dibuka',
                'deskripsi' => 'Panduan pemeriksaan awal ketika aplikasi pada komputer tidak dapat dibuka atau mengalami error.',
                'langkah' => "1. Tutup aplikasi yang mengalami masalah.\n2. Coba buka kembali aplikasi tersebut.\n3. Periksa apakah komputer memiliki koneksi internet jika aplikasi membutuhkannya.\n4. Restart komputer.\n5. Pastikan aplikasi sudah diperbarui jika tersedia pembaruan.\n6. Jika masih mengalami kendala, buat laporan kepada IT Support."
            ],
        ];

        foreach ($daftarPanduan as $panduan) {
            Artikel::updateOrCreate(
                ['judul' => $panduan['judul']],
                $panduan
            );
        }
    }
}
