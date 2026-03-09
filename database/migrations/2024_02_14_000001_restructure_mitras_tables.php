<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create profile_mitras table
        Schema::create('profile_mitras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_id')->constrained('mitras')->onDelete('cascade');
            $table->string('nama_mitra')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto_profil')->nullable();
            $table->string('kota')->nullable(); // Preserving kota
            $table->timestamps();
        });

        // 2. Create bank_mitras table
        Schema::create('bank_mitras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_id')->constrained('mitras')->onDelete('cascade');
            $table->string('nama_bank')->nullable();
            $table->string('nomor_rekening')->nullable();
            $table->string('nama_pemilik')->nullable();
            $table->timestamps();
        });

        // 3. Migrate data from mitras to profile_mitras
        $mitras = DB::table('mitras')->get();
        foreach ($mitras as $mitra) {
            // Check if profile fields have data to migrate
            if ($mitra->nama_mitra || $mitra->deskripsi || $mitra->foto_profil || $mitra->kota) {
                DB::table('profile_mitras')->insert([
                    'mitra_id' => $mitra->id,
                    'nama_mitra' => $mitra->nama_mitra,
                    'deskripsi' => $mitra->deskripsi,
                    'foto_profil' => $mitra->foto_profil,
                    'kota' => $mitra->kota,
                    'created_at' => now(), // Or use mitra's created_at if appropriate
                    'updated_at' => now(),
                ]);
            }
        }

        // 4. Drop columns from mitras table
        Schema::table('mitras', function (Blueprint $table) {
            $table->dropColumn(['nama_mitra', 'deskripsi', 'foto_profil', 'kota']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Add columns back to mitras
        Schema::table('mitras', function (Blueprint $table) {
            $table->string('nama_mitra')->nullable()->after('name');
            $table->text('deskripsi')->nullable()->after('nama_mitra');
            $table->string('foto_profil')->nullable()->after('deskripsi');
            $table->string('kota')->nullable()->after('foto_profil');
        });

        // 2. Migrate data back from profile_mitras to mitras
        $profiles = DB::table('profile_mitras')->get();
        foreach ($profiles as $profile) {
            DB::table('mitras')->where('id', $profile->mitra_id)->update([
                'nama_mitra' => $profile->nama_mitra,
                'deskripsi' => $profile->deskripsi,
                'foto_profil' => $profile->foto_profil,
                'kota' => $profile->kota,
            ]);
        }

        // 3. Drop tables
        Schema::dropIfExists('bank_mitras');
        Schema::dropIfExists('profile_mitras');
    }
};
