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
            $table->string('twitter')->nullable()->after('facebook_followers');
            $table->string('twitter_followers')->nullable()->after('twitter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profile_mitras', function (Blueprint $table) {
            $table->dropColumn(['twitter', 'twitter_followers']);
        });
    }
};
