<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // ⬅️ INI WAJIB

class PertanyaanSeeder extends Seeder
{
    public function run()
    {
        DB::table('pertanyaan')->insert([
            ['pertanyaan' => 'Apakah laptop digunakan untuk sekolah?', 'kebutuhan' => 'Sekolah'],
            ['pertanyaan' => 'Apakah digunakan untuk gaming?', 'kebutuhan' => 'Gaming'],
            ['pertanyaan' => 'Apakah digunakan untuk programming?', 'kebutuhan' => 'Programming'],
            ['pertanyaan' => 'Apakah digunakan untuk desain grafis?', 'kebutuhan' => 'Desain Grafis'],
            ['pertanyaan' => 'Apakah sering dibawa bepergian?', 'kebutuhan' => 'Mobilitas Tinggi'],
        ]);
    }
}
