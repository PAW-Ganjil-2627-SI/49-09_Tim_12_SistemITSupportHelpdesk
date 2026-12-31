<?php

namespace Database\Seeders;

use App\Models\KategoriMasalah;
use App\Models\LaporanMasalah;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaporanMasalahSeeder extends Seeder
{
    public function run(): void
    {
        $laporan = [
            [
                'kategori' => 'Hardware',
                'prioritas' => '24 Jam',
                'teknisi' => 'Bima Saputra',
                'status' => 'On Progress',
                'kontak_user' => '080000000001',
                'deskripsi' => 'Printer di ruang administrasi tidak merespons perintah cetak. Dokumen masih tertahan di antrean meskipun printer sudah dinyalakan ulang.',
            ],
            [
                'kategori' => 'Network',
                'prioritas' => '6 Jam',
                'teknisi' => 'Dimas Ramadhan',
                'status' => 'On Progress',
                'kontak_user' => '080000000002',
                'deskripsi' => 'Laptop tidak dapat terhubung ke WiFi kantor. Nama jaringan muncul, tetapi koneksi gagal setelah kata sandi dimasukkan.',
            ],
            [
                'kategori' => 'Software',
                'prioritas' => '48 Jam',
                'teknisi' => 'Jihan Aulia',
                'status' => 'Selesai',
                'kontak_user' => '080000000003',
                'deskripsi' => 'Aplikasi inventaris tidak dapat dibuka setelah pembaruan. Jendela aplikasi langsung tertutup saat ikon di desktop diklik.',
            ],
            [
                'kategori' => 'Hardware',
                'prioritas' => '24 Jam',
                'teknisi' => 'Andi Pratama',
                'status' => 'Selesai',
                'kontak_user' => '080000000004',
                'deskripsi' => 'Layar monitor tidak menampilkan gambar saat komputer dinyalakan. Lampu indikator menyala dan layar menampilkan pesan No Signal.',
            ],
            [
                'kategori' => 'Network',
                'prioritas' => '6 Jam',
                'teknisi' => 'Dimas Ramadhan',
                'status' => 'On Progress',
                'kontak_user' => '080000000005',
                'deskripsi' => 'Koneksi internet di ruang rapat sering terputus saat panggilan video. Beberapa perangkat mengalami gangguan yang sama setiap beberapa menit.',
            ],
        ];

        DB::transaction(function () use ($laporan) {
            $user = User::where('email', 'user@helpdesk.com')
                ->where('role', 'user')
                ->lockForUpdate()
                ->firstOrFail();

            foreach ($laporan as $contoh) {
                $kategori = KategoriMasalah::where('nama_kategori', $contoh['kategori'])->firstOrFail();
                $keahlian = $kategori->nama_kategori === 'Software' ? 'DB' : $kategori->nama_kategori;
                $teknisi = Teknisi::where('nama_teknisi', $contoh['teknisi'])
                    ->where('keahlian', $keahlian)
                    ->whereIn('ketersediaan', [6, 24, 48])
                    ->where('ketersediaan', '<=', (int) $contoh['prioritas'])
                    ->firstOrFail();

                // Kontak dummy per contoh tetap sama saat admin mengedit isi atau status laporan.
                LaporanMasalah::firstOrCreate([
                    'user_id' => $user->id,
                    'kontak_user' => $contoh['kontak_user'],
                ], [
                    'kategori_masalah_id' => $kategori->id,
                    'teknisi_id' => $teknisi->id,
                    'prioritas' => $contoh['prioritas'],
                    'judul' => 'Laporan: ' . $kategori->nama_kategori,
                    'deskripsi' => $contoh['deskripsi'],
                    'status' => $contoh['status'],
                ]);
            }
        });
    }
}
