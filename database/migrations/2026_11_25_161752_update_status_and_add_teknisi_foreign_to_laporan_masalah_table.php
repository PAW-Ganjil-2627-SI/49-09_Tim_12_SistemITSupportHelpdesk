<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ubah status lama agar sesuai ketentuan baru
        DB::statement("
            ALTER TABLE laporan_masalah
            MODIFY status ENUM(
                'Menunggu',
                'Sedang Diproses',
                'On Progress',
                'Selesai'
            ) NOT NULL DEFAULT 'On Progress'
        ");

        // 2. Sesuaikan data laporan yang sudah tersimpan
        DB::table('laporan_masalah')
            ->whereIn('status', ['Menunggu', 'Sedang Diproses'])
            ->update(['status' => 'On Progress']);

        // 3. Batasi pilihan status menjadi dua saja
        DB::statement("
            ALTER TABLE laporan_masalah
            MODIFY status ENUM(
                'On Progress',
                'Selesai'
            ) NOT NULL DEFAULT 'On Progress'
        ");

        // 4. Tambahkan relasi teknisi
        Schema::table('laporan_masalah', function (Blueprint $table) {
            $table->foreign('teknisi_id')
                ->references('id')
                ->on('teknisis')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        // Lepaskan relasi teknisi
        Schema::table('laporan_masalah', function (Blueprint $table) {
            $table->dropForeign(['teknisi_id']);
        });

        // Kembalikan definisi status lama
        DB::statement("
            ALTER TABLE laporan_masalah
            MODIFY status ENUM(
                'Menunggu',
                'Sedang Diproses',
                'Selesai'
            ) NOT NULL DEFAULT 'Menunggu'
        ");
    }
};
