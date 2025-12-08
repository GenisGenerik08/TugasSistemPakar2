<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaptopSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('laptop')->insert([
            [
                'merek' => 'Acer',
                'model' => 'Aspire 3 A314',
                'harga' => 5500000,
                'cpu_merek' => 'Intel',
                'cpu_tier' => 'Core i3',
                'ram' => 8,
                'penyimpanan_jenis' => 'SSD',
                'penyimpanan_kapasitas' => 256,
                'gpu_jenis' => 'integrated',
            ],
            [
                'merek' => 'Asus',
                'model' => 'Vivobook 15',
                'harga' => 7500000,
                'cpu_merek' => 'Intel',
                'cpu_tier' => 'Core i5',
                'ram' => 8,
                'penyimpanan_jenis' => 'SSD',
                'penyimpanan_kapasitas' => 512,
                'gpu_jenis' => 'integrated',
            ],
            [
                'merek' => 'Lenovo',
                'model' => 'Legion 5',
                'harga' => 18000000,
                'cpu_merek' => 'AMD',
                'cpu_tier' => 'Ryzen 7',
                'ram' => 16,
                'penyimpanan_jenis' => 'SSD',
                'penyimpanan_kapasitas' => 512,
                'gpu_jenis' => 'dedicated',
            ],
        ]);
    }
}
