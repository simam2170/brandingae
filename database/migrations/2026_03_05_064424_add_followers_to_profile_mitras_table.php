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
            $table->string('instagram_followers')->nullable()->after('instagram');
            $table->string('tiktok_followers')->nullable()->after('tiktok');
            $table->string('youtube_followers')->nullable()->after('youtube');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profile_mitras', function (Blueprint $table) {
            $table->dropColumn(['instagram_followers', 'tiktok_followers', 'youtube_followers']);
        });
    }
};
