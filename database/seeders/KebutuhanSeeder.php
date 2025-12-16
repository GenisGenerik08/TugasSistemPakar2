<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KebutuhanSeeder extends Seeder
{
    public function run()
    {
        DB::table('kebutuhan')->insert([

            // Soal 4
            ['id_pertanyaan' => 1, 'id_kategori' => 4, 'nilaicf' => 0.9],
            ['id_pertanyaan' => 1, 'id_kategori' => 5, 'nilaicf' => 0.3],
            ['id_pertanyaan' => 1, 'id_kategori' => 6, 'nilaicf' => 0.1],

            // Soal 5
            ['id_pertanyaan' => 2, 'id_kategori' => 1, 'nilaicf' => 0.4],
            ['id_pertanyaan' => 2, 'id_kategori' => 3, 'nilaicf' => 0.8],
            ['id_pertanyaan' => 2, 'id_kategori' => 6, 'nilaicf' => 0.2],

            // Soal 6
            ['id_pertanyaan' => 3, 'id_kategori' => 2, 'nilaicf' => 0.9],
            ['id_pertanyaan' => 3, 'id_kategori' => 1, 'nilaicf' => 0.6],
            ['id_pertanyaan' => 3, 'id_kategori' => 5, 'nilaicf' => 0.1],

            // Soal 7
            ['id_pertanyaan' => 4, 'id_kategori' => 3, 'nilaicf' => 0.7],
            ['id_pertanyaan' => 4, 'id_kategori' => 1, 'nilaicf' => 0.4],
            ['id_pertanyaan' => 4, 'id_kategori' => 6, 'nilaicf' => 0.3],

            // Soal 8
            ['id_pertanyaan' => 5, 'id_kategori' => 2, 'nilaicf' => 0.9],
            ['id_pertanyaan' => 5, 'id_kategori' => 1, 'nilaicf' => 0.5],
            ['id_pertanyaan' => 5, 'id_kategori' => 6, 'nilaicf' => 0.3],

            // Soal 9
            ['id_pertanyaan' => 6, 'id_kategori' => 1, 'nilaicf' => 0.8],
            ['id_pertanyaan' => 6, 'id_kategori' => 5, 'nilaicf' => 0.4],
            ['id_pertanyaan' => 6, 'id_kategori' => 7, 'nilaicf' => 0.2],

            // Soal 10
            ['id_pertanyaan' => 7, 'id_kategori' => 1, 'nilaicf' => 0.5],
            ['id_pertanyaan' => 7, 'id_kategori' => 3, 'nilaicf' => 0.9],
            ['id_pertanyaan' => 7, 'id_kategori' => 5, 'nilaicf' => 0.1],

            // Soal 11
            ['id_pertanyaan' => 8, 'id_kategori' => 1, 'nilaicf' => 0.9],
            ['id_pertanyaan' => 8, 'id_kategori' => 5, 'nilaicf' => 0.3],
            ['id_pertanyaan' => 8, 'id_kategori' => 6, 'nilaicf' => 0.7],

            // Soal 12
            ['id_pertanyaan' => 9, 'id_kategori' => 6, 'nilaicf' => 0.7],
            ['id_pertanyaan' => 9, 'id_kategori' => 5, 'nilaicf' => 0.2],
            ['id_pertanyaan' => 9, 'id_kategori' => 2, 'nilaicf' => 0.5],

            // Soal 13
            ['id_pertanyaan' => 10, 'id_kategori' => 1, 'nilaicf' => 0.9],
            ['id_pertanyaan' => 10, 'id_kategori' => 2, 'nilaicf' => 0.7],
            ['id_pertanyaan' => 10, 'id_kategori' => 3, 'nilaicf' => 0.5],

            // Soal 14
            ['id_pertanyaan' => 11, 'id_kategori' => 5, 'nilaicf' => 0.3],
            ['id_pertanyaan' => 11, 'id_kategori' => 4, 'nilaicf' => 0.9],
            ['id_pertanyaan' => 11, 'id_kategori' => 7, 'nilaicf' => 0.1],

            // Soal 15
            ['id_pertanyaan' => 12, 'id_kategori' => 2, 'nilaicf' => 0.7],
            ['id_pertanyaan' => 12, 'id_kategori' => 1, 'nilaicf' => 0.9],
            ['id_pertanyaan' => 12, 'id_kategori' => 3, 'nilaicf' => 0.8],

            // Soal 16
            ['id_pertanyaan' => 13, 'id_kategori' => 4, 'nilaicf' => 0.3],
            ['id_pertanyaan' => 13, 'id_kategori' => 7, 'nilaicf' => 0.8],
            ['id_pertanyaan' => 13, 'id_kategori' => 6, 'nilaicf' => 0.9],

            // Soal 17
            ['id_pertanyaan' => 14, 'id_kategori' => 4, 'nilaicf' => 0.9],
            ['id_pertanyaan' => 14, 'id_kategori' => 7, 'nilaicf' => 0.8],
            ['id_pertanyaan' => 14, 'id_kategori' => 5, 'nilaicf' => 0.2],

            // Soal 18
            ['id_pertanyaan' => 15, 'id_kategori' => 5, 'nilaicf' => 0.9],
            ['id_pertanyaan' => 15, 'id_kategori' => 4, 'nilaicf' => 0.5],
            ['id_pertanyaan' => 15, 'id_kategori' => 6, 'nilaicf' => 0.3],
        ]);
    }
}
