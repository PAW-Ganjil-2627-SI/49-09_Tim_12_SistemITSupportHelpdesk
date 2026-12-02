<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_masalah', function (Blueprint $table) {
            $table->enum('prioritas', ['6 Jam', '24 Jam', '48 Jam'])
                ->default('24 Jam')
                ->after('kategori_masalah_id');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_masalah', function (Blueprint $table) {
            $table->dropColumn('prioritas');
        });
    }
};
