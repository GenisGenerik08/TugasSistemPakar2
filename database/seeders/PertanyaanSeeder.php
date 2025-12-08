<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PertanyaanSeeder extends Seeder
{
    public function run(): void
    {
        $pertanyaan = [
            'Saya menggunakan laptop untuk tugas sekolah atau kuliah.',
            'Saya menggunakan laptop untuk pekerjaan administrasi atau kantor.',
            'Saya sering bermain game pada laptop.',
            'Saya menggunakan laptop untuk desain grafis atau editing foto.',
            'Saya menggunakan laptop untuk editing video.',
            'Saya menggunakan laptop untuk pemrograman atau coding.',
            'Saya menggunakan laptop untuk keperluan multimedia seperti menonton film atau streaming.',
            'Saya sering membuka banyak aplikasi secara bersamaan.',
            'Saya sering membuka banyak tab browser sekaligus.',
            'Saya membutuhkan laptop yang cepat membuka aplikasi.',
            'Saya membutuhkan laptop yang tetap cepat saat multitasking.',
            'Saya sering menggunakan aplikasi berat seperti Zoom, OBS, atau software besar lainnya.',
            'Saya membutuhkan laptop yang tetap stabil saat digunakan dalam waktu lama.',
            'Saya membutuhkan laptop yang ringan dan mudah dibawa.',
            'Saya sering membawa laptop ke kampus atau kantor setiap hari.',
            'Saya membutuhkan laptop dengan daya tahan baterai yang lama.',
            'Saya sering menggunakan laptop di tempat tanpa akses listrik.',
            'Saya membutuhkan laptop dengan performa tinggi.',
            'Saya membutuhkan laptop yang cepat menjalankan software berat.',
            'Saya membutuhkan laptop yang tidak cepat panas saat digunakan.',
            'Saya membutuhkan laptop yang mampu multitasking berat.',
            'Saya membutuhkan laptop yang awet untuk jangka panjang.',
            'Saya membutuhkan layar dengan kualitas warna yang akurat.',
            'Saya membutuhkan layar berukuran besar untuk kenyamanan kerja.',
            'Saya membutuhkan tampilan layar yang tajam atau berkualitas tinggi.',
            'Saya membutuhkan kualitas speaker yang baik untuk multimedia.',
            'Saya membutuhkan laptop dengan harga yang terjangkau.',
            'Saya tidak keberatan membayar lebih untuk performa tinggi.',
            'Saya membutuhkan laptop yang kuat dan memiliki build quality bagus.',
            'Saya membutuhkan laptop yang tidak mudah rusak meskipun dipakai sering.',
        ];

        foreach ($pertanyaan as $p) {
            DB::table('pertanyaan')->insert([
                'teks' => $p,
            ]);
        }
    }
}
