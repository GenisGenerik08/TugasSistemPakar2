<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AturanKategoriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            // 1. SEKOLAH / KULIAH
            ['kategori_id' => 1, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 4, 'cf_nilai' => 0.60],
            ['kategori_id' => 1, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 8, 'cf_nilai' => 0.80],
            ['kategori_id' => 1, 'atribut' => 'penyimpanan_jenis', 'operator' => '=', 'nilai' => 'SSD', 'cf_nilai' => 0.80],
            ['kategori_id' => 1, 'atribut' => 'harga', 'operator' => '<=', 'nilai' => 7500000, 'cf_nilai' => 0.80],
            ['kategori_id' => 1, 'atribut' => 'gpu_jenis', 'operator' => '=', 'nilai' => 'integrated', 'cf_nilai' => 0.70],

            // 2. KERJA KANTORAN
            ['kategori_id' => 2, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 8, 'cf_nilai' => 0.70],
            ['kategori_id' => 2, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'i5', 'cf_nilai' => 0.80],
            ['kategori_id' => 2, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'Ryzen 5', 'cf_nilai' => 0.80],
            ['kategori_id' => 2, 'atribut' => 'penyimpanan_jenis', 'operator' => '=', 'nilai' => 'SSD', 'cf_nilai' => 0.90],
            ['kategori_id' => 2, 'atribut' => 'harga', 'operator' => '<=', 'nilai' => 10000000, 'cf_nilai' => 0.70],

            // 3. GAMING
            ['kategori_id' => 3, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 16, 'cf_nilai' => 0.80],
            ['kategori_id' => 3, 'atribut' => 'gpu_jenis', 'operator' => '=', 'nilai' => 'dedicated', 'cf_nilai' => 0.90],
            ['kategori_id' => 3, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'i5', 'cf_nilai' => 0.70],
            ['kategori_id' => 3, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'i7', 'cf_nilai' => 0.90],
            ['kategori_id' => 3, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'Ryzen 5', 'cf_nilai' => 0.70],
            ['kategori_id' => 3, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'Ryzen 7', 'cf_nilai' => 0.90],

            // 4. DESAIN GRAFIS
            ['kategori_id' => 4, 'atribut' => 'gpu_jenis', 'operator' => '=', 'nilai' => 'dedicated', 'cf_nilai' => 0.90],
            ['kategori_id' => 4, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 16, 'cf_nilai' => 0.80],
            ['kategori_id' => 4, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'i5', 'cf_nilai' => 0.60],
            ['kategori_id' => 4, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'i7', 'cf_nilai' => 0.80],
            ['kategori_id' => 4, 'atribut' => 'penyimpanan_jenis', 'operator' => '=', 'nilai' => 'SSD', 'cf_nilai' => 0.80],

            // 5. EDITING VIDEO
            ['kategori_id' => 5, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 16, 'cf_nilai' => 0.80],
            ['kategori_id' => 5, 'atribut' => 'gpu_jenis', 'operator' => '=', 'nilai' => 'dedicated', 'cf_nilai' => 0.90],
            ['kategori_id' => 5, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'i7', 'cf_nilai' => 0.90],
            ['kategori_id' => 5, 'atribut' => 'penyimpanan_kapasitas', 'operator' => '>=', 'nilai' => 512, 'cf_nilai' => 0.70],

            // 6. PROGRAMMING
            ['kategori_id' => 6, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 8, 'cf_nilai' => 0.70],
            ['kategori_id' => 6, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'i5', 'cf_nilai' => 0.70],
            ['kategori_id' => 6, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'Ryzen 5', 'cf_nilai' => 0.70],
            ['kategori_id' => 6, 'atribut' => 'penyimpanan_jenis', 'operator' => '=', 'nilai' => 'SSD', 'cf_nilai' => 0.80],

            // 7. MULTIMEDIA
            ['kategori_id' => 7, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 8, 'cf_nilai' => 0.70],
            ['kategori_id' => 7, 'atribut' => 'penyimpanan_jenis', 'operator' => '=', 'nilai' => 'SSD', 'cf_nilai' => 0.80],
            ['kategori_id' => 7, 'atribut' => 'gpu_jenis', 'operator' => '=', 'nilai' => 'integrated', 'cf_nilai' => 0.60],
            ['kategori_id' => 7, 'atribut' => 'harga', 'operator' => '<=', 'nilai' => 12000000, 'cf_nilai' => 0.70],

            // 8. MOBILITAS TINGGI
            ['kategori_id' => 8, 'atribut' => 'merek', 'operator' => 'contains', 'nilai' => 'Air', 'cf_nilai' => 0.80],
            ['kategori_id' => 8, 'atribut' => 'gpu_jenis', 'operator' => '=', 'nilai' => 'integrated', 'cf_nilai' => 0.70],
            ['kategori_id' => 8, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 8, 'cf_nilai' => 0.60],
            ['kategori_id' => 8, 'atribut' => 'harga', 'operator' => '<=', 'nilai' => 14000000, 'cf_nilai' => 0.60],

            // 9. BUDGET MURAH
            ['kategori_id' => 9, 'atribut' => 'harga', 'operator' => '<=', 'nilai' => 6000000, 'cf_nilai' => 0.90],
            ['kategori_id' => 9, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 4, 'cf_nilai' => 0.60],
            ['kategori_id' => 9, 'atribut' => 'penyimpanan_jenis', 'operator' => '=', 'nilai' => 'SSD', 'cf_nilai' => 0.70],

            // 10. PERFORMA TINGGI
            ['kategori_id' => 10, 'atribut' => 'ram', 'operator' => '>=', 'nilai' => 16, 'cf_nilai' => 0.90],
            ['kategori_id' => 10, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'i7', 'cf_nilai' => 0.80],
            ['kategori_id' => 10, 'atribut' => 'cpu_tier', 'operator' => 'contains', 'nilai' => 'Ryzen 7', 'cf_nilai' => 0.80],
            ['kategori_id' => 10, 'atribut' => 'gpu_jenis', 'operator' => '=', 'nilai' => 'dedicated', 'cf_nilai' => 0.90],
            ['kategori_id' => 10, 'atribut' => 'penyimpanan_kapasitas', 'operator' => '>=', 'nilai' => 512, 'cf_nilai' => 0.70],

        ];

        DB::table('aturan_kategori')->insert($data);
    }
}
