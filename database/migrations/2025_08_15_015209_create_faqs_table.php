<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->unsignedBigInteger('bidang_id');
            $table->unsignedBigInteger('layanan_id');
            $table->timestamps();

            // Relasi ke tabel layanans
            $table->foreign('layanan_id')
                ->references('id')
                ->on('layanans')
                ->onDelete('cascade'); // hapus layanan -> hapus faq otomatis

            // Relasi ke tabel bidangs
            $table->foreign('bidang_id')
                ->references('id')
                ->on('bidangs')
                ->onDelete('restrict'); // bidang tidak bisa dihapus kalau ada faq
        });
    }

    public function down(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropForeign(['layanan_id']);
            $table->dropForeign(['bidang_id']);
        });

        Schema::dropIfExists('faqs');
    }
};
