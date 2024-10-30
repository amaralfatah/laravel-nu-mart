<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SubVariantSeeder extends Seeder
{
    // Helper method to generate random price within range
    private function generatePrice($min, $max)
    {
        return strval(round(rand($min, $max) / 1000) * 1000);
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Definisi sub-variasi untuk setiap jenis variasi
        $subVariasiOptions = [
            'Kapasitas RAM' => [
                ['nama' => '8GB', 'harga_modifier' => 0],
                ['nama' => '16GB', 'harga_modifier' => 1000000],
                ['nama' => '32GB', 'harga_modifier' => 2000000]
            ],
            'Kapasitas SSD' => [
                ['nama' => '512GB', 'harga_modifier' => 0],
                ['nama' => '1TB', 'harga_modifier' => 1500000],
                ['nama' => '2TB', 'harga_modifier' => 3000000]
            ],
            'Storage' => [
                ['nama' => '128GB', 'harga_modifier' => 0],
                ['nama' => '256GB', 'harga_modifier' => 1000000],
                ['nama' => '512GB', 'harga_modifier' => 2000000],
                ['nama' => '1TB', 'harga_modifier' => 3000000]
            ],
            'Warna' => [
                ['nama' => 'Hitam', 'harga_modifier' => 0],
                ['nama' => 'Putih', 'harga_modifier' => 0],
                ['nama' => 'Silver', 'harga_modifier' => 200000],
                ['nama' => 'Gold', 'harga_modifier' => 500000]
            ],
            'Ukuran' => [
                ['nama' => '55"', 'harga_modifier' => 0],
                ['nama' => '65"', 'harga_modifier' => 5000000],
                ['nama' => '75"', 'harga_modifier' => 10000000]
            ],
            'Konektivitas' => [
                ['nama' => 'WiFi', 'harga_modifier' => 0],
                ['nama' => 'WiFi + Cellular', 'harga_modifier' => 2000000]
            ],
            'Tipe' => [
                ['nama' => 'Regular', 'harga_modifier' => 0],
                ['nama' => 'Premium', 'harga_modifier' => 500000]
            ]
        ];

        // Get all variants
        $variasi = DB::table('variasi_models')->get();

        foreach ($variasi as $variant) {
            // Get sub-variasi options for this variant type
            $subOptions = $subVariasiOptions[$variant->nama] ?? $subVariasiOptions['Tipe'];

            // Base price will vary by product
            $baseHargaBeli = rand(1000000, 5000000);

            foreach ($subOptions as $subOption) {
                $hargaBeli = strval($baseHargaBeli + $subOption['harga_modifier']);
                $hargaJual = strval($baseHargaBeli + $subOption['harga_modifier'] * 1.2); // 20% markup

                DB::table('sub_variasi_models')->insert([
                    'id' => Str::uuid(),
                    'variasi_id' => $variant->id,
                    'nama' => $subOption['nama'],
                    'stok' => strval(rand(5, 50)),
                    'stok_minimal' => '5',
                    'harga_jual' => $hargaJual,
                    'harga_beli' => $hargaBeli,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
