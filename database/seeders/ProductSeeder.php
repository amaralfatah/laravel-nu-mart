<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing user IDs
        $userIds = DB::table('users')->pluck('id')->toArray();

        // Get existing collection IDs
        $koleksiIds = DB::table('koleksi_models')->pluck('id')->toArray();

        $products = [
            [
                'nama' => 'Laptop Gaming ROG Strix G15',
                'deskripsi' => 'Laptop gaming dengan performa tinggi, layar 15.6 inch 144Hz, RTX 3060, RAM 16GB',
                'berat' => 2.3,
                'panjang' => 36,
                'lebar' => 27.5,
                'tinggi' => 2.1
            ],
            [
                'nama' => 'Smartphone Galaxy S23 Ultra',
                'deskripsi' => 'Smartphone flagship dengan kamera 108MP, S Pen, layar Dynamic AMOLED 6.8 inch',
                'berat' => 0.234,
                'panjang' => 16.3,
                'lebar' => 7.8,
                'tinggi' => 0.89
            ],
            [
                'nama' => 'Headphone Sony WH-1000XM4',
                'deskripsi' => 'Headphone wireless dengan noise cancelling, battery life 30 jam, dan Multi-device pairing',
                'berat' => 0.254,
                'panjang' => 18.7,
                'lebar' => 7.3,
                'tinggi' => 25.1
            ],
            [
                'nama' => 'Smart TV Samsung Neo QLED 65"',
                'deskripsi' => 'Smart TV dengan teknologi Neo QLED, 4K resolution, dan gaming features',
                'berat' => 23.5,
                'panjang' => 144.9,
                'lebar' => 83.1,
                'tinggi' => 2.7
            ],
            [
                'nama' => 'iPad Pro M2 11-inch',
                'deskripsi' => 'Tablet dengan chip M2, layar Liquid Retina, dan Apple Pencil 2 support',
                'berat' => 0.466,
                'panjang' => 24.76,
                'lebar' => 17.85,
                'tinggi' => 0.59
            ]
        ];

        foreach ($products as $product) {
            DB::table('produk_models')->insert([
                'id' => Str::uuid(),
                'user_id' => $userIds[array_rand($userIds)],
                'koleksi_id' => $koleksiIds[array_rand($koleksiIds)],
                'video_produk' => null,
                'nama' => $product['nama'],
                'slug' => Str::slug($product['nama']),
                'barcode' => 'BRC' . strtoupper(Str::random(8)),
                'tgl_kadaluarsa' => Carbon::now()->addYears(2),
                'deskripsi' => $product['deskripsi'],
                'berat' => $product['berat'],
                'panjang' => $product['panjang'],
                'lebar' => $product['lebar'],
                'tinggi' => $product['tinggi'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
