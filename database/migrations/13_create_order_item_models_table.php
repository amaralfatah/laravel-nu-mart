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
        Schema::create('order_item_models', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->references('id')->on('order_models')->onDelete('cascade');
            $table->foreignUuid('product_id')->references('id')->on('produk_models')->onDelete('cascade');
            $table->foreignUuid('subvariant_id')->references('id')->on('sub_variasi_models')->onDelete('restrict');
            $table->string('product_name');
            $table->string('variant_name');
            $table->string('subvariant_name');
            $table->integer('qty');
            $table->decimal('price', 10, 2);
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item_models');
    }
};
