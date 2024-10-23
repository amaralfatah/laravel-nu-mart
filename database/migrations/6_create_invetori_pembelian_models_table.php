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
        Schema::create('invetori_pembelian_models', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // Kolom user_id dan produk_id harus nullable agar bisa di-set null
            $table->foreignUuid('user_id')->nullable()->references('id')->on('users')->nullOnDelete();
            $table->foreignUuid('produk_id')->nullable()->references('id')->on('produk_models')->nullOnDelete();

            $table->string('invoice');
            $table->date('tanggal_pembelian');
            $table->date('tanggal_jatuh_tempo');
            $table->decimal('harga', 10, 2);
            $table->decimal('total_harga', 10, 2);
            $table->decimal('total_semua_harga', 10, 2);
            $table->enum('status', ['proses', 'selesai'])->default('proses');
            $table->text('deskripsi')->nullable();
            $table->string('tanda_tangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invetori_pembelian_models');
    }
};
