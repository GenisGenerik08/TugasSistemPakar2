<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CfPakarSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['pertanyaan_id' => 1, 'kategori_id' => 1, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 1, 'kategori_id' => 2, 'cf_pakar' => 0.40],
            ['pertanyaan_id' => 1, 'kategori_id' => 7, 'cf_pakar' => 0.30],
            ['pertanyaan_id' => 1, 'kategori_id' => 9, 'cf_pakar' => 0.50],

            ['pertanyaan_id' => 2, 'kategori_id' => 2, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 2, 'kategori_id' => 1, 'cf_pakar' => 0.50],
            ['pertanyaan_id' => 2, 'kategori_id' => 10, 'cf_pakar' => 0.50],

            ['pertanyaan_id' => 3, 'kategori_id' => 3, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 3, 'kategori_id' => 10, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 3, 'kategori_id' => 7, 'cf_pakar' => 0.40],

            ['pertanyaan_id' => 4, 'kategori_id' => 4, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 4, 'kategori_id' => 10, 'cf_pakar' => 0.70],

            ['pertanyaan_id' => 5, 'kategori_id' => 5, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 5, 'kategori_id' => 10, 'cf_pakar' => 0.80],

            ['pertanyaan_id' => 6, 'kategori_id' => 6, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 6, 'kategori_id' => 10, 'cf_pakar' => 0.70],

            ['pertanyaan_id' => 7, 'kategori_id' => 7, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 7, 'kategori_id' => 1, 'cf_pakar' => 0.30],
            ['pertanyaan_id' => 7, 'kategori_id' => 2, 'cf_pakar' => 0.30],

            ['pertanyaan_id' => 8, 'kategori_id' => 2, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 8, 'kategori_id' => 6, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 8, 'kategori_id' => 10, 'cf_pakar' => 0.60],

            ['pertanyaan_id' => 9, 'kategori_id' => 2, 'cf_pakar' => 0.60],
            ['pertanyaan_id' => 9, 'kategori_id' => 6, 'cf_pakar' => 0.50],
            ['pertanyaan_id' => 9, 'kategori_id' => 1, 'cf_pakar' => 0.40],

            ['pertanyaan_id' => 10, 'kategori_id' => 2, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 10, 'kategori_id' => 6, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 10, 'kategori_id' => 10, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 10, 'kategori_id' => 1, 'cf_pakar' => 0.50],

            ['pertanyaan_id' => 11, 'kategori_id' => 2, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 11, 'kategori_id' => 6, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 11, 'kategori_id' => 10, 'cf_pakar' => 0.80],

            ['pertanyaan_id' => 12, 'kategori_id' => 2, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 12, 'kategori_id' => 5, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 12, 'kategori_id' => 7, 'cf_pakar' => 0.60],
            ['pertanyaan_id' => 12, 'kategori_id' => 10, 'cf_pakar' => 0.70],

            ['pertanyaan_id' => 13, 'kategori_id' => 2, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 13, 'kategori_id' => 6, 'cf_pakar' => 0.60],
            ['pertanyaan_id' => 13, 'kategori_id' => 10, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 13, 'kategori_id' => 1, 'cf_pakar' => 0.50],

            ['pertanyaan_id' => 14, 'kategori_id' => 8, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 14, 'kategori_id' => 1, 'cf_pakar' => 0.60],
            ['pertanyaan_id' => 14, 'kategori_id' => 2, 'cf_pakar' => 0.50],

            ['pertanyaan_id' => 15, 'kategori_id' => 8, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 15, 'kategori_id' => 1, 'cf_pakar' => 0.60],
            ['pertanyaan_id' => 15, 'kategori_id' => 2, 'cf_pakar' => 0.50],

            ['pertanyaan_id' => 16, 'kategori_id' => 8, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 16, 'kategori_id' => 1, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 16, 'kategori_id' => 2, 'cf_pakar' => 0.60],

            ['pertanyaan_id' => 17, 'kategori_id' => 8, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 17, 'kategori_id' => 1, 'cf_pakar' => 0.70],

            ['pertanyaan_id' => 18, 'kategori_id' => 10, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 18, 'kategori_id' => 3, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 18, 'kategori_id' => 4, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 18, 'kategori_id' => 5, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 18, 'kategori_id' => 6, 'cf_pakar' => 0.80],

            ['pertanyaan_id' => 19, 'kategori_id' => 10, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 19, 'kategori_id' => 4, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 19, 'kategori_id' => 5, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 19, 'kategori_id' => 6, 'cf_pakar' => 0.80],

            ['pertanyaan_id' => 20, 'kategori_id' => 3, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 20, 'kategori_id' => 5, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 20, 'kategori_id' => 10, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 20, 'kategori_id' => 2, 'cf_pakar' => 0.60],

            ['pertanyaan_id' => 21, 'kategori_id' => 2, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 21, 'kategori_id' => 6, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 21, 'kategori_id' => 10, 'cf_pakar' => 0.80],

            ['pertanyaan_id' => 22, 'kategori_id' => 1, 'cf_pakar' => 0.60],
            ['pertanyaan_id' => 22, 'kategori_id' => 2, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 22, 'kategori_id' => 10, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 22, 'kategori_id' => 9, 'cf_pakar' => 0.50],

            ['pertanyaan_id' => 23, 'kategori_id' => 4, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 23, 'kategori_id' => 5, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 23, 'kategori_id' => 7, 'cf_pakar' => 0.60],

            ['pertanyaan_id' => 24, 'kategori_id' => 2, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 24, 'kategori_id' => 4, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 24, 'kategori_id' => 5, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 24, 'kategori_id' => 7, 'cf_pakar' => 0.60],

            ['pertanyaan_id' => 25, 'kategori_id' => 4, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 25, 'kategori_id' => 5, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 25, 'kategori_id' => 7, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 25, 'kategori_id' => 3, 'cf_pakar' => 0.50],

            ['pertanyaan_id' => 26, 'kategori_id' => 7, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 26, 'kategori_id' => 5, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 26, 'kategori_id' => 3, 'cf_pakar' => 0.50],

            ['pertanyaan_id' => 27, 'kategori_id' => 9, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 27, 'kategori_id' => 1, 'cf_pakar' => 0.60],
            ['pertanyaan_id' => 27, 'kategori_id' => 2, 'cf_pakar' => 0.50],

            ['pertanyaan_id' => 28, 'kategori_id' => 10, 'cf_pakar' => 0.90],
            ['pertanyaan_id' => 28, 'kategori_id' => 3, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 28, 'kategori_id' => 4, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 28, 'kategori_id' => 5, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 28, 'kategori_id' => 6, 'cf_pakar' => 0.70],

            ['pertanyaan_id' => 29, 'kategori_id' => 10, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 29, 'kategori_id' => 2, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 29, 'kategori_id' => 1, 'cf_pakar' => 0.60],

            ['pertanyaan_id' => 30, 'kategori_id' => 10, 'cf_pakar' => 0.80],
            ['pertanyaan_id' => 30, 'kategori_id' => 2, 'cf_pakar' => 0.70],
            ['pertanyaan_id' => 30, 'kategori_id' => 1, 'cf_pakar' => 0.60],
            ['pertanyaan_id' => 30, 'kategori_id' => 9, 'cf_pakar' => 0.40],
        ];

        DB::table('pertanyaan_kategori')->insert($data);
    }
}
