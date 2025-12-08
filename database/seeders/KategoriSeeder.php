<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategori')->insert([
            ['nama' => 'Sekolah', 'slug' => 'sekolah'],
            ['nama' => 'Kerja Kantoran', 'slug' => 'kerja'],
            ['nama' => 'Gaming', 'slug' => 'gaming'],
            ['nama' => 'Desain Grafis', 'slug' => 'desain'],
            ['nama' => 'Editing Video', 'slug' => 'editing'],
            ['nama' => 'Programming', 'slug' => 'programming'],
            ['nama' => 'Multimedia', 'slug' => 'multimedia'],
            ['nama' => 'Mobilitas Tinggi', 'slug' => 'mobilitas'],
            ['nama' => 'Budget Murah', 'slug' => 'budget'],
            ['nama' => 'Performa Tinggi', 'slug' => 'performa'],
        ]);
    }
}
