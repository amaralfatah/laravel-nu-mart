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
        Schema::create('inventori_produk_pembelian_models', function (Blueprint $table) {
            $table->uuid('id');
            $table->foreignUuid('inventori_pembelian_id')->references('id')->on('invetori_pembelian_models')->onDelete('cascade');
            $table->foreignUuid('produk_id')->references('id')->on('produk_models')->onDelete('cascade');
            $table->foreignUuid('varian_id')->references('id')->on('variasi_models')->onDelete('cascade');
            $table->foreignUuid('sub_varian_id')->references('id')->on('sub_variasi_models')->onDelete('cascade');
            $table->integer('kuantitas');
            $table->decimal('harga', 10, 2);
            $table->decimal('total_harga', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventori_produk_pembelians');
    }
};
