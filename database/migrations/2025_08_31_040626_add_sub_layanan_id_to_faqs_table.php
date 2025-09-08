<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->foreignId('sub_layanan_id')
                ->after('layanan_id')
                ->nullable() // kalau ingin sementara boleh kosong
                ->constrained('sub_layanans')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropForeign(['sub_layanan_id']);
            $table->dropColumn('sub_layanan_id');
        });
    }
};
