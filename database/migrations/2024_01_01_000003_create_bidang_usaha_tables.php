<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bidang_usaha', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('bidang_usaha_mitra', function (Blueprint $table) {
            $table->foreignId('mitra_id')->constrained('mitras')->cascadeOnDelete();
            $table->foreignId('bidang_usaha_id')->constrained('bidang_usaha')->cascadeOnDelete();
            $table->primary(['mitra_id', 'bidang_usaha_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bidang_usaha_mitra');
        Schema::dropIfExists('bidang_usaha');
    }
};
