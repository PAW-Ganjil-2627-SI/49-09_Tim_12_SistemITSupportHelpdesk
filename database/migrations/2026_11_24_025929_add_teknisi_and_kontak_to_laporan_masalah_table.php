<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('laporan_masalah', function (Blueprint $table) {
            $table->unsignedBigInteger('teknisi_id')->nullable();
            $table->string('kontak_user')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_masalah', function (Blueprint $table) {
            $table->dropColumn(['teknisi_id', 'kontak_user']);
        });
    }
};
