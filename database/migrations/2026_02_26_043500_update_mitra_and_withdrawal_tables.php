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
            $table->decimal('balance', 15, 2)->default(0)->after('status');
        });

        Schema::table('withdrawals', function (Blueprint $table) {
            $table->string('bukti_transfer')->nullable()->after('admin_note');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mitras', function (Blueprint $table) {
            $table->dropColumn('balance');
        });

        Schema::table('withdrawals', function (Blueprint $table) {
            $table->dropColumn('bukti_transfer');
        });
    }
};
