<?php

namespace Database\Seeders;

use App\Models\Admingudang\KoleksiModel;
use Faker\Factory;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class KoleksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create();
        for ($i = 0; $i < 10; $i++) {
            $nama = $faker->word;
            $slug = Str::slug(collect(explode(' ', $nama))->take(15)->join(' '));

            KoleksiModel::create([
                'nama'      => $nama,
                'icon'      => 'default.jpg',
                'slug'      => $slug
            ]);
        }

    }
}
