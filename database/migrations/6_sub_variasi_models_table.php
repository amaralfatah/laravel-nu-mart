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
        Schema::create('sub_variasi_models', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('variasi_id')->references('id')->on('variasi_models')->onDelete('cascade');
            $table->string('nama')->default('single-variant');
            $table->string('stok')->default('0')->nullable();
            $table->string('stok_minimal')->default('5')->nullable();
            $table->decimal('harga_jual')->default('0')->nullable();
            $table->decimal('harga_beli')->default('0')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_variasi_models');
    }
};
