<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Purge dirty/test data — clean slate
        DB::table('chat_messages')->delete();
        DB::table('conversations')->delete();

        // Add UNIQUE constraint so one user can NEVER have two conversations
        Schema::table('conversations', function (Blueprint $table) {
            $table->unique(['user_id', 'user_type'], 'conversations_user_unique');
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropUnique('conversations_user_unique');
        });
    }
};
