<?php

namespace Database\Seeders;

use App\Models\Admingudang\KoleksiModel;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class KoleksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $koleksi = [
            'Elektronik',    // Electronics
            'Pakaian',       // Clothing
            'Makanan',       // Food
            'Kecantikan',    // Beauty
            'Olahraga',      // Sports
            'Kesehatan',     // Health
            'Perabotan',     // Furniture
            'Otomotif',      // Automotive
            'Pertanian',     // Agriculture
            'Pendidikan'     // Education
        ];

        foreach ($koleksi as $nama) {
            KoleksiModel::firstOrCreate(
                ['nama' => $nama], // Cek jika ada nama ini
                [
                    'icon' => 'default.jpg',
                    'slug' => Str::slug($nama)
                ]
            );
        }
    }
}
