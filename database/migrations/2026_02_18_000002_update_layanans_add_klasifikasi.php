<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            // Add klasifikasi column after kategori
            $table->string('klasifikasi')->nullable()->after('kategori');
            // Add detail_klasifikasi as JSON after klasifikasi
            $table->json('detail_klasifikasi')->nullable()->after('klasifikasi');
        });
    }

    public function down(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            $table->dropColumn(['klasifikasi', 'detail_klasifikasi']);
        });
    }
};
