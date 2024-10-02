<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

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
            'username'  => 'superadmin',
            'email'     => $faker->unique()->safeEmail(),
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'superadmin'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'manager',
            'email'     => $faker->unique()->safeEmail(),
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'manager'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'admin',
            'email'     => $faker->unique()->safeEmail(),
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'admin'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'kasir',
            'email'     => $faker->unique()->safeEmail(),
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'kasir'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'keuangan',
            'email'     => $faker->unique()->safeEmail(),
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'keuangan'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'investor',
            'email'     => $faker->unique()->safeEmail(),
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'investor'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'supplier',
            'email'     => $faker->unique()->safeEmail(),
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'supplier'
        ]);

        User::create([
            'name'      => $faker->name,
            'username'  => 'user',
            'email'     => $faker->unique()->safeEmail(),
            'password'  => bcrypt('numart2024'),
            'phone'     => $faker->phoneNumber,
            'address'   => $faker->address,
            'role'      => 'user'
        ]);

        for ($i=0; $i < 50; $i++) {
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
    }
}
