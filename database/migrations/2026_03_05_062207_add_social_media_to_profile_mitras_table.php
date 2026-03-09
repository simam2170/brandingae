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
        Schema::table('profile_mitras', function (Blueprint $table) {
            $table->string('instagram')->nullable()->after('kota');
            $table->string('tiktok')->nullable()->after('instagram');
            $table->string('youtube')->nullable()->after('tiktok');
            $table->string('website')->nullable()->after('youtube');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profile_mitras', function (Blueprint $table) {
            $table->dropColumn(['instagram', 'tiktok', 'youtube', 'website']);
        });
    }
};
