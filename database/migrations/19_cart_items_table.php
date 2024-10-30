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
        Schema::create('cart_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('cart_id')->references('id')->on('carts')->onDelete('cascade');
            $table->foreignUuid('product_id')->references('id')->on('produk_models')->onDelete('cascade');
            $table->foreignUuid('variant_id')->references('id')->on('variasi_models')->onDelete('cascade');
            $table->foreignUuid('sub_variant_id')->references('id')->on('sub_variasi_models')->onDelete('cascade');
            $table->integer('qty');
            $table->decimal('price', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->boolean('selected')->default(false);
            $table->enum('status', ['available', 'out_of_stock'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
