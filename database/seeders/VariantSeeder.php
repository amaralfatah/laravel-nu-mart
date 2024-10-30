<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class VariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Definisi variasi untuk berbagai jenis produk
        $variasiPerProduk = [
            'Laptop Gaming ROG Strix G15' => ['Kapasitas RAM', 'Kapasitas SSD', 'Warna'],
            'Smartphone Galaxy S23 Ultra' => ['Storage', 'Warna', 'RAM'],
            'Headphone Sony WH-1000XM4' => ['Warna'],
            'Smart TV Samsung Neo QLED 65"' => ['Ukuran'],
            'iPad Pro M2 11-inch' => ['Storage', 'Konektivitas', 'Warna']
        ];

        // Get all products
        $products = DB::table('produk_models')->get();

        foreach ($products as $product) {
            // Get variasi options for this product or default to single-varian
            $variasiOptions = $variasiPerProduk[$product->nama] ?? ['Tipe'];

            // Create each variasi for the product
            foreach ($variasiOptions as $variasiNama) {
                DB::table('variasi_models')->insert([
                    'id' => Str::uuid(),
                    'produk_id' => $product->id,
                    'nama' => $variasiNama,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
