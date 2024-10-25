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
        Schema::create('penyesuaian_stok_models', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('produk_id')->nullable()->references('id')->on('produk_models')->nullOnDelete();
            $table->foreignUuid('user_id')->nullable()->references('id')->on('users')->nullOnDelete();
            $table->foreignUuid('varian_id')->nullable()->references('id')->on('variasi_models')->nullOnDelete();
            $table->foreignUuid('sub_varian_id')->nullable()->references('id')->on('sub_variasi_models')->nullOnDelete();
            $table->integer('kuantitas');
            $table->enum('alasan', ['kadaluarsa', 'rusak']);
            $table->enum('status', ['Digudang', 'Dikembalikan']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyesuaian_stok_models');
    }
};
