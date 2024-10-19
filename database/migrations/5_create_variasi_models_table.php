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
        Schema::create('variasi_models', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('produk_id')->references('id')->on('produk_models')->onDelete('cascade');
            $table->string('varian')->default('single-variant');
            $table->string('sub_varian')->nullable();
            $table->string('stok')->default('0')->nullable();
            $table->string('harga_jual')->default('0')->nullable();
            $table->string('harga_beli')->default('0')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variasi_models');
    }
};
