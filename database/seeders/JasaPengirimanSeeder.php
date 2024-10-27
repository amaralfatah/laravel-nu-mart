<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JasaPengirimanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jasaPengiriman = [
            ['nama' => 'JNE', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama' => 'J&T', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama' => 'SiCepat', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama' => 'TIKI', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['nama' => 'AnterAja', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ];

        DB::table('jasa_pengirimans')->insert($jasaPengiriman);
    }
}
