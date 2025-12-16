<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PertanyaanSeeder extends Seeder
{
    public function run()
    {
        DB::table('pertanyaan')->insert([
            ['pertanyaan' => 'Saya menggunakan laptop untuk tugas sekolah atau kuliah'],
            ['pertanyaan' => 'Saya menggunakan laptop untuk editing video'],
            ['pertanyaan' => 'Saya menggunakan laptop untuk pemrograman atau coding'],
            ['pertanyaan' => 'Saya menggunakan laptop untuk multimedia (film/streaming)'],
            ['pertanyaan' => 'Saya sering membuka banyak aplikasi sekaligus'],
            ['pertanyaan' => 'Saya sering membuka banyak tab browser'],
            ['pertanyaan' => 'Saya membutuhkan laptop yang cepat membuka aplikasi'],
            ['pertanyaan' => 'Laptop harus tetap cepat saat multitasking'],
            ['pertanyaan' => 'Laptop tidak mudah rusak meski sering dipakai'],
            ['pertanyaan' => 'Saya tidak keberatan membayar lebih demi performa'],
            ['pertanyaan' => 'Saya membutuhkan laptop harga terjangkau'],
            ['pertanyaan' => 'Laptop harus kuat menjalankan software berat'],
            ['pertanyaan' => 'Saya membutuhkan baterai tahan lama'],
            ['pertanyaan' => 'Saya sering membawa laptop setiap hari'],
            ['pertanyaan' => 'Saya membutuhkan laptop ringan'],
        ]);
    }
}