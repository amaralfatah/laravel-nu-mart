<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->decimal('total_price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->decimal('final_price', 10, 2);
            $table->string('payment_method')->nullable();
            $table->string('shipping_method')->nullable();
            $table->enum('status', [
                'm_konfirmasi',
                'diproses',
                'dikirim',
                'selesai',
                'dikembalikan',
                'dibatalkan'
            ]);
            $table->enum('type', ['online', 'pos']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
