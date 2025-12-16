<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        DB::table('kategori')->insert([
            ['nama' => 'Gaming'],
            ['nama' => 'Programming'],
            ['nama' => 'Desain Grafis'],
            ['nama' => 'Sekolah'],
            ['nama' => 'Casual'],
            ['nama' => 'Mobilitas Tinggi'],
            ['nama' => 'Perkantoran'],
        ]);
    }
}
