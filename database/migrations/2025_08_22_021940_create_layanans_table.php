<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->unsignedBigInteger('bidang_id');
            $table->timestamps();

            // Relasi ke tabel bidangs
            $table->foreign('bidang_id')
                ->references('id')
                ->on('bidangs')
                ->onDelete('restrict'); // 🚫 Cegah hapus bidang kalau ada layanan
        });
    }

    public function down(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            $table->dropForeign(['bidang_id']); // Hapus relasi dulu
        });

        Schema::dropIfExists('layanans');
    }
};
