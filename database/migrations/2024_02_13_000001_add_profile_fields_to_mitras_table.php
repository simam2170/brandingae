<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mitras', function (Blueprint $table) {
            $table->string('nama_mitra')->nullable()->after('name');
            $table->text('deskripsi')->nullable()->after('nama_mitra');
            $table->string('foto_profil')->nullable()->after('deskripsi');
            $table->string('kota')->nullable()->after('foto_profil');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mitras', function (Blueprint $table) {
            $table->dropColumn(['nama_mitra', 'deskripsi', 'foto_profil', 'kota']);
        });
    }
};
