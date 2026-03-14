<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('mitra_id')->constrained('mitras')->onDelete('cascade');
            $table->enum('platform', ['youtube', 'instagram']);
            $table->string('post_link');
            $table->string('judul_konten')->nullable();
            $table->text('keterangan')->nullable();
            $table->date('tanggal_publish');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_posts');
    }
};
