<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FotoProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all product IDs
        $productIds = DB::table('produk_models')->pluck('id')->toArray();

        // For each product, add 3 default photos
        foreach ($productIds as $productId) {
            // Add 3 photos for each product
            for ($i = 0; $i < 3; $i++) {
                DB::table('foto_produk_models')->insert([
                    'id' => Str::uuid(),
                    'produk_id' => $productId,
                    'nama' => 'default.jpg',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
