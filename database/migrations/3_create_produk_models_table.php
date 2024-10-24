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
        Schema::create('produk_models', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignUuid('koleksi_id')->nullable()->references('id')->on('koleksi_models')->nullOnDelete();
            $table->string('video_produk')->nullable();
            $table->string('nama');
            $table->string('slug');
            $table->string('barcode');
            $table->date('tgl_kadaluarsa');
            $table->text('deskripsi');
            $table->decimal('berat');
            $table->decimal('panjang');
            $table->decimal('lebar');
            $table->decimal('tinggi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk_models');
    }
};
