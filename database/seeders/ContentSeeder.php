<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'kategori' => 'Teknologi',
                'judul_artikel' => 'Perkembangan Artificial Intelligence di Tahun 2024',
                'thumbnail' => null,
                'video_artikel' => null,
                'deskripsi' => 'Artificial Intelligence (AI) telah mengalami perkembangan yang sangat pesat di tahun 2024. Dari chatbot yang semakin pintar hingga sistem automation yang lebih canggih, teknologi AI terus memberikan dampak yang signifikan dalam berbagai sektor kehidupan.',
            ],
            [
                'kategori' => 'Teknologi',
                'judul_artikel' => 'Tutorial Dasar Programming untuk Pemula',
                'thumbnail' => null,
                'video_artikel' => 'https://youtu.be/W6NZfCO5SIk',
                'deskripsi' => 'Belajar programming tidak sesulit yang dibayangkan! Dalam video tutorial ini, kita akan membahas dasar-dasar programming yang perlu dikuasai oleh pemula.',
            ],
            [
                'kategori' => 'Bisnis',
                'judul_artikel' => 'Strategi Digital Marketing untuk UKM',
                'thumbnail' => null,
                'video_artikel' => 'https://www.youtube.com/watch?v=HXV3zeQKqGY',
                'deskripsi' => 'Di era digital ini, strategi marketing yang tepat sangat penting untuk kesuksesan bisnis. Video ini akan membahas berbagai strategi digital marketing yang efektif untuk UKM.',
            ],
            [
                'kategori' => 'Pendidikan',
                'judul_artikel' => 'Belajar Laravel untuk Pemula',
                'thumbnail' => null,
                'video_artikel' => 'https://youtube.com/embed/bkyjiXSx6WE',
                'deskripsi' => 'Tutorial lengkap Laravel untuk pemula. Membahas konsep dasar, instalasi, routing, controller, model, dan database.',
            ],
        ];

        foreach ($articles as $article) {
            DB::table('konten')->insert([
                'id' => Str::uuid(),
                'kategori' => $article['kategori'],
                'judul_artikel' => $article['judul_artikel'],
                'slug' => Str::slug($article['judul_artikel']),
                'thumbnail' => $article['thumbnail'],
                'video_artikel' => $article['video_artikel'],
                'deskripsi' => $article['deskripsi'],
                'created_at' => Carbon::now()->subDays(rand(1, 30)),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
