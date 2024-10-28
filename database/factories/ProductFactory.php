<?php

namespace Database\Factories;

use App\Models\Admingudang\FotoProdukModel;
use App\Models\Admingudang\KoleksiModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $userId = User::where('role', 'supplier')->inRandomOrder()->first()->id;
        $koleksiId = KoleksiModel::inRandomOrder()->first()->id;
        $namaProduk = fake()->name;
        // Set produk_id setelah produk dibuat
        $this->afterCreating(function ($product) {
            $product->foto_produk = FotoProdukModel::where('produk_id', $product->id)->value('nama');
        });

        return [
            "user_id" => $userId,
            "koleksi_id" => $koleksiId,
            // "video_produk" => ,
            "nama" => $namaProduk,
            "slug" => Str::slug($namaProduk, '-'),
            "barcode" => fake()->numberBetween(100000, 999999),
            "tgl_kadaluarsa" => fake()->dateTimeBetween('+1 year', '+5 years')->format('Y-m-d'),
            "deskripsi" => fake()->paragraph,
            "berat" => fake()->numberBetween(100, 10000),
            "panjang" => fake()->numberBetween(10, 100),
            "lebar" => fake()->numberBetween(10, 100),
            "tinggi" => fake()->numberBetween(10, 100),
        ];
    }
}
