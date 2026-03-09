<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('mitra_id');
            $table->unsignedBigInteger('layanan_branding_id'); // Matches UserOrderController usage
            $table->string('paket')->nullable();
            $table->integer('jumlah')->default(1);
            $table->decimal('total_harga', 15, 2);
            $table->string('status')->default('menunggu_pembayaran'); // menunggu_pembayaran, dibayar, diproses, selesai, dibatalkan
            $table->decimal('total', 15, 2); // Seems redundant with total_harga but kept for consistency with controller
            $table->string('metode_pembayaran')->default('bank_transfer');
            $table->timestamp('expired_at')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('mitra_id')->references('id')->on('mitras')->onDelete('cascade');
            $table->foreign('layanan_branding_id')->references('id')->on('layanans')->onDelete('cascade');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pesanan_id'); // Matches UserOrderController usage
            $table->unsignedBigInteger('layanan_id');
            $table->string('jenis_layanan')->nullable();
            $table->integer('qty')->default(1);
            $table->decimal('harga', 15, 2);
            $table->timestamps();

            $table->foreign('pesanan_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('layanan_id')->references('id')->on('layanans')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
