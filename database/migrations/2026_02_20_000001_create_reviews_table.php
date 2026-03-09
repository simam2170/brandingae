<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Assuming users table uses bigIncrements
            $table->unsignedBigInteger('mitra_id');
            $table->unsignedBigInteger('layanan_id');
            $table->unsignedBigInteger('order_id')->nullable(); // Optional if review is not strictly tied to an order, but usually is
            $table->integer('rating');
            $table->text('review')->nullable();
            $table->text('custom_response')->nullable(); // For mitra response
            $table->timestamps();

            // Foreign keys - adjusting based on assumed table names. 
            // If tables are 'users', 'mitras', 'layanans', 'orders'
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('mitra_id')->references('id')->on('mitras')->onDelete('cascade');
            $table->foreign('layanan_id')->references('id')->on('layanans')->onDelete('cascade');
            // $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null'); // Optional
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
