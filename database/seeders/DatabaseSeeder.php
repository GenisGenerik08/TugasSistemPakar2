<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // ⬅️ INI WAJIB

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            KategoriSeeder::class,
            PertanyaanSeeder::class,
            LaptopSeeder::class,
        ]);
    }
}