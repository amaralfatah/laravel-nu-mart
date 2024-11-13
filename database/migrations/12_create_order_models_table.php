<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_models', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('invoice')->default('0');
            $table->string('catatan')->nullable();
            $table->decimal('total_price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->decimal('final_price', 10, 2);
            $table->string('payment_method')->nullable();
            $table->string('shipping_method')->nullable();
            $table->enum('status', [
                'belum_bayar',
                'menunggu_konfirmasi',
                'dikemas',
                'dikirim',
                'selesai',
                'pengembalian_selesai',
                'pengembalian_diterima',
                'pengembalian_ditolak',
                'pengembalian_pending',
                'pengembalian_diproses',
                'pembatalan_pending',
                'pembatalan_diterima',
                'pembatalan_ditolak',
            ]);
            $table->enum("status_bayar", [
                "PAID",
                "PENDING",
                "FAILED",
                "EXPIRED",
                "SETTLED"
            ]);
            $table->string('payment_url')->nullable();
            $table->enum('type', ['online', 'pos']);
            $table->string('external_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_models');
    }
};
