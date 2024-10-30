<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Admingudang\KoleksiModel;
use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $faker = Factory::create();
        User::create([
            'name'      => $faker->name,
            'username'  => 'admingudang',
            'email'     => "admingudang@bisamedia.com",
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'admingudang'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'manager',
            'email'     => "manager@bisamedia.com",
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'manager'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'kasir',
            'email'     => "kasir@bisamedia.com",
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'kasir'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'keuangan',
            'email'     => "keuangan@bisamedia.com",
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'keuangan'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'investor',
            'email'     => "investor@bisamedia.com",
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'investor'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'supplier',
            'email'     => "supplier@bisamedia.com",
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'supplier'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'user',
            'email'     => "user@bisamedia.com",
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'user'
        ]);

        for ($i = 0; $i < 10; $i++) {
            User::create([
                'name'      => $faker->name,
                'username'  => $faker->userName,
                'email'     => $faker->unique()->safeEmail(),
                'password'  => bcrypt('numart2024'),
                'phone'     => $faker->phoneNumber,
                'address'   => $faker->address,
                'role'      => 'user'
            ]);
        }

        // koleksi
        KoleksiModel::create([
            'nama'      => "Pakaian",
            'icon'      => 'default.jpg',
            'slug'      => "pakaian"
        ]);
        KoleksiModel::create([
            'nama'      => "Elektronik",
            'icon'      => 'default.jpg',
            'slug'      => "elektronik"
        ]);
        KoleksiModel::create([
            'nama'      => "makanan",
            'icon'      => 'default.jpg',
            'slug'      => "makanan"
        ]);
        KoleksiModel::create([
            'nama'      => "Otomotif",
            'icon'      => 'default.jpg',
            'slug'      => "otomotif"
        ]);
        KoleksiModel::create([
            'nama'      => "Perabotan",
            'icon'      => 'default.jpg',
            'slug'      => "perabotan"
        ]);
        KoleksiModel::create([
            'nama'      => "Kesehatan",
            'icon'      => 'default.jpg',
            'slug'      => "kesehatan"
        ]);
        KoleksiModel::create([
            'nama'      => "Buku",
            'icon'      => 'default.jpg',
            'slug'      => "buku"
        ]);


        $this->call([
            ContentSeeder::class,
            KoleksiSeeder::class,
            JasapengirimanSeeder::class,
            ProductSeeder::class,
            FotoProdukSeeder::class,
            VariantSeeder::class,
            SubVariantSeeder::class,
        ]);
    }
}
