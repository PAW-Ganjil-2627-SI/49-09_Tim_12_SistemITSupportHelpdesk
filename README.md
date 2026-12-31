# Sistem IT Support Helpdesk

**Tugas Besar Pemrograman Aplikasi Web (PAW) · Tim 12 · SI-49-09**

## 1. Deskripsi Project

Sistem IT Support Helpdesk membantu pengguna melaporkan gangguan perangkat keras, jaringan, dan aplikasi melalui satu layanan berbasis web. Pengguna dapat membaca panduan penanganan masalah atau mengirim laporan dan memilih teknisi yang sesuai dengan kebutuhan mereka.

Administrator dapat memantau status laporan, mengelola data teknisi, dan memperbarui panduan. Dengan informasi yang terpusat, administrator dapat melihat siapa yang menangani setiap laporan dan masalah mana yang masih memerlukan tindak lanjut.

## 2. Anggota Kelompok dan Pembagian Modul

| Posisi | Nama Lengkap | NIM | Modul Individual |
| --- | --- | --- | --- |
| Individu A | Meli Aulia | 102022500048 | Modul Kategori Masalah IT |
| Individu B | Mytha Ananda | 102022500148 | Modul Teknisi / Support Staff |
| Individu C | Adelia Nagisa Antasia Br Ginting | 102022500139 | Modul Knowledge Base / FAQ |

## 3. Teknologi yang Digunakan

| Teknologi | Penggunaan |
| --- | --- |
| PHP dan Laravel | PHP `^8.3` dan Laravel `^13.17` sesuai [composer.json](composer.json). Versi Laravel yang terkunci di [composer.lock](composer.lock) adalah 13.43.0. |
| MySQL dan Eloquent ORM | Penyimpanan data dan relasi antarmodel. Laravel menggunakan migration untuk membuat tabel dan seeder untuk mengisi data awal. |
| Blade, HTML, CSS, dan JavaScript | Tampilan aplikasi menggunakan Blade dan CSS di `public/css`. JavaScript menangani interaksi formulir, termasuk tombol tampilkan kata sandi. |
| Font Awesome 6.5.2 | Ikon pada halaman autentikasi dan sidebar, dimuat melalui CDN. |
| Composer dan PHPUnit | Composer mengelola dependensi PHP. PHPUnit 12.5.45 menjalankan pengujian otomatis. |

## 4. Modul Individual

### 4.1 Modul Kategori Masalah IT

> Dokumentasi modul ini akan dilengkapi oleh Meli Aulia.

### 4.2 Modul Teknisi / Support Staff

Administrator mengelola data teknisi melalui menu **Kelola Teknisi** di `/admin/teknisi`. Setiap teknisi memiliki nama, keahlian, nomor kontak internal, dan ketersediaan penanganan selama 6, 24, atau 48 jam.

**Pengelolaan data teknisi (CRUD)**

| Operasi | Tindakan administrator |
| --- | --- |
| Create | Menambahkan teknisi melalui tombol **Tambah Teknisi**. |
| Read | Melihat jumlah teknisi dan daftar lengkap beserta keahlian, kontak, dan ketersediaannya. |
| Update | Mengubah data teknisi melalui tombol **Edit**. |
| Delete | Menghapus data melalui tombol **Hapus** setelah menyetujui dialog konfirmasi. |

Semua kolom wajib diisi. Nomor kontak harus terdiri dari 10–255 digit. Jika administrator menghapus teknisi yang sudah menangani laporan, laporan tetap tersimpan dan kolom teknisi pada daftar laporan menampilkan **Belum dipilih**.

**Pemilihan teknisi**

Setelah pengguna mengisi formulir **Laporkan Masalah**, sistem menyimpan data sementara sebagai draf dalam sesi dan membuka halaman **Pilih Teknisi**. Sistem menyaring teknisi berdasarkan dua kriteria berikut.

| Kategori masalah | Keahlian teknisi |
| --- | --- |
| Hardware | Hardware |
| Network | Network |
| Software | DB, ditampilkan sebagai **Software / DB** |

| Prioritas penanganan | Ketersediaan teknisi yang memenuhi syarat |
| --- | --- |
| 6 Jam | 6 jam |
| 24 Jam | 6 atau 24 jam |
| 48 Jam | 6, 24, atau 48 jam |

Pilihan diurutkan dari durasi terpendek. Sebagai contoh, untuk masalah **Network** dengan prioritas **24 Jam**, pengguna dapat memilih teknisi Network dengan ketersediaan 6 atau 24 jam. Jika tidak ada teknisi yang sesuai, pengguna dapat kembali ke formulir laporan.

**Konfirmasi dan penyimpanan laporan**

**Setiap laporan baru wajib memiliki teknisi yang dipilih pengguna saat disimpan ke database.** Mengisi formulir saja belum menghasilkan laporan di database.

1. Pengguna memilih satu teknisi dan menekan **Konfirmasi Pilihan**.
2. Sistem memeriksa kepemilikan dan masa berlaku draf, memvalidasi ulang data laporan, serta memastikan teknisi masih memenuhi kriteria keahlian dan ketersediaan.
3. Jika valid, sistem menyimpan laporan beserta `teknisi_id` dalam satu transaksi dengan status **On Progress**, lalu menghapus draf dari sesi.
4. Halaman konfirmasi menampilkan kategori, prioritas, nama dan keahlian teknisi, serta kontak teknisi dan pengguna. Tombol **Selesai** mengarahkan pengguna kembali ke formulir laporan.

Jika pengguna meninggalkan halaman sebelum konfirmasi atau memilih teknisi yang tidak sesuai, sistem tidak menyimpan laporan. Jika draf hilang, kedaluwarsa, atau sudah digunakan, sistem mengarahkan pengguna kembali ke formulir dengan pesan penjelasan.

Implementasi utama tersedia di [TeknisiController](app/Http/Controllers/TeknisiController.php), [LaporanMasalahController](app/Http/Controllers/LaporanMasalahController.php), dan [halaman pemilihan teknisi](resources/views/teknisi/pilih.blade.php).

### 4.3 Modul Knowledge Base / FAQ

> Dokumentasi modul ini akan dilengkapi oleh Adelia Nagisa Antasia Br Ginting.

## 5. Fitur Pendukung dan Integrasi Sistem

### 5.1 Laporan Masalah IT

> Dokumentasi fitur ini akan dilengkapi oleh Meli Aulia.

### 5.2 Authentication dan Hak Akses

> Dokumentasi fitur ini akan dilengkapi oleh Meli Aulia.

## 6. Panduan Instalasi

Panduan ini menggunakan Windows dan terminal bawaan Laragon (CMD/Cmder). Buka **Terminal** dari jendela Laragon dan jalankan perintah berikut.

### Langkah 1 — Siapkan lingkungan lokal

Pastikan Git, PHP 8.3 yang kompatibel dengan `composer.json`, Composer, dan MySQL tersedia. Aktifkan ekstensi PHP `pdo_mysql` untuk aplikasi dan `pdo_sqlite` untuk pengujian otomatis. Jalankan MySQL melalui Laragon.

```cmd
git --version
php -v
composer -V
mysql --version
```

Jika Composer belum tersedia, instal melalui [Composer untuk Windows](https://getcomposer.org/download/) dan pilih executable PHP yang digunakan Laragon. Buka kembali terminal setelah instalasi.

### Langkah 2 — Clone repository dan instal dependensi

```cmd
cd /d C:\laragon\www
git clone https://github.com/PAW-Ganjil-2627-SI/49-09_Tim_12_SistemITSupportHelpdesk.git
cd 49-09_Tim_12_SistemITSupportHelpdesk
composer install
```

Jalankan langkah berikutnya dari folder project yang berisi `artisan` dan `composer.json`.

**`npm install` dan `npm run build` tidak diperlukan untuk menjalankan halaman utama aplikasi.** Layout aktif memuat CSS dari `public/css` dan JavaScript dari template Blade. Vite dan Tailwind CSS tersedia untuk pengembangan aset di `resources/css` dan `resources/js`.

### Langkah 3 — Konfigurasi environment dan application key

Salin contoh konfigurasi untuk instalasi baru. Jika file `.env` sudah ada, sesuaikan isinya tanpa menimpa file tersebut.

```cmd
copy .env.example .env
```

Atur koneksi ke MySQL lokal di `.env`. Ganti placeholder nama pengguna dan kata sandi sesuai instalasi MySQL Anda. Jika akun lokal tidak memakai kata sandi, kosongkan nilai `DB_PASSWORD`.

```dotenv
APP_NAME="Sistem IT Support Helpdesk"
APP_ENV=local
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=it_helpdesk_tim12
DB_USERNAME=<nama_pengguna_mysql>
DB_PASSWORD=<kata_sandi_mysql>

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Buat kunci aplikasi untuk instalasi baru dan bersihkan cache konfigurasi. Simpan `.env` secara lokal di luar version control.

```cmd
php artisan key:generate
php artisan config:clear
```

### Langkah 4 — Buat database dan jalankan migration

Gunakan MySQL karena migration memakai sintaks `ALTER TABLE ... MODIFY ... ENUM` dan aplikasi menggunakan fungsi `FIELD()` untuk mengurutkan kategori. Jalankan SQL berikut melalui klien MySQL atau pengelola database Laragon.

```sql
CREATE DATABASE it_helpdesk_tim12
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Jika menggunakan nama database lain, sesuaikan `DB_DATABASE` di `.env`. Setelah itu, buat tabel aplikasi dan isi data awal.

```cmd
php artisan migrate
php artisan db:seed
```

> **Peringatan:** `php artisan migrate:fresh --seed` menghapus seluruh tabel pada database yang sedang digunakan sebelum membuat ulang tabel dan mengisi data awal. Gunakan hanya pada database baru atau database pengujian yang boleh dikosongkan. Untuk instalasi biasa, gunakan dua perintah di atas.

### Langkah 5 — Jalankan aplikasi

```cmd
php artisan serve
```

Buka [http://localhost:8000](http://localhost:8000). Pengunjung yang belum login diarahkan ke halaman **Login**. Setelah login, administrator masuk ke **Kelola Laporan Masalah** dan pengguna masuk ke **Laporkan Masalah**.

## 7. Data Awal dan Akun Demo

[DatabaseSeeder](database/seeders/DatabaseSeeder.php) menyiapkan dua akun demo dan menjalankan empat seeder modul. Berikut jumlah data pada database baru setelah seeding.

| Data | Jumlah | Keterangan |
| --- | ---: | --- |
| Kategori Masalah IT | 3 | Hardware, Network, dan Software. |
| Teknisi | 9 | Tiga teknisi per keahlian, masing-masing dengan ketersediaan 6, 24, dan 48 jam. |
| Artikel Knowledge Base / FAQ | 4 | Panduan reset kata sandi, koneksi WiFi, printer, dan aplikasi yang tidak bisa dibuka. |
| Laporan Masalah IT | 5 | Tiga laporan **On Progress** dan dua laporan **Selesai**, semuanya memiliki teknisi. |
| Pengguna | 2 | Satu administrator dan satu pengguna demo. |

**Akun demo untuk penggunaan lokal**

| Peran | Nama | Email | Kata sandi |
| --- | --- | --- | --- |
| Administrator | Admin | `admin@helpdesk.com` | `password` |
| Pengguna | User Demo | `user@helpdesk.com` | `password` |

Akun ini disediakan oleh seeder untuk demonstrasi lokal. Menjalankan seeder kembali tidak mereset kata sandi akun yang sudah ada.

## 8. Pengujian Sistem

### Pengujian instalasi dari clone baru

Pengujian dilakukan pada **31 Desember 2026** menggunakan branch `main` commit [`e8e1f5f`](https://github.com/PAW-Ganjil-2627-SI/49-09_Tim_12_SistemITSupportHelpdesk/commit/e8e1f5f) dengan PHP 8.3.30 dan MySQL 8.4.3.

| Tahap | Hasil |
| --- | --- |
| Instalasi dependensi | `composer install` berhasil. |
| Konfigurasi database | Koneksi ke database MySQL baru berhasil. |
| Migration | Seluruh 13 migration berhasil dijalankan. |
| Seeder | Keempat seeder modul berhasil dijalankan. Jumlah data dan akun demo sesuai dengan tabel pada bagian 7. |
| Pembuatan ulang database | Pengujian `php artisan migrate:fresh --seed` berhasil. Perhatikan peringatan pada bagian 6 sebelum menjalankan perintah ini. |
| Aplikasi | Website dari hasil clone baru berhasil dijalankan. |

### Pengujian otomatis

Jalankan PHPUnit melalui Artisan dari folder project.

```cmd
php artisan config:clear
php artisan test
```

[Konfigurasi PHPUnit](phpunit.xml) menggunakan SQLite dalam memori (`:memory:`) serta sesi dan cache berbasis array. Pastikan variabel lingkungan pada terminal tidak menimpa konfigurasi pengujian dengan koneksi database utama.

[Feature test](tests/Feature/ExampleTest.php) memeriksa bahwa pengunjung yang belum login diarahkan dari `/` ke halaman Login. [Unit test](tests/Unit/ExampleTest.php) masih berupa contoh bawaan. Cakupan pengujian otomatis saat ini terbatas pada kedua tes tersebut. Pengujian instalasi di atas dilakukan secara terpisah.
