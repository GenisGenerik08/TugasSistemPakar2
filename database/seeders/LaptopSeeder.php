<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaptopSeeder extends Seeder
{
    public function run()
    {
        DB::table('laptop')->insert([

            // ====== LENOVO ======
            [
                'nama' => 'Lenovo IdeaPad 3 Ryzen 3',
                'kecepatan_ram' => 8,
                'kecepatan_cpu' => 6,
                'kecepatan_vga' => 4,
                'kapasitas_memori' => 256,
                'baterai' => 8,
                'harga' => 6500000,
            ],
            [
                'nama' => 'Lenovo IdeaPad 3 Ryzen 5',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 8,
                'kecepatan_vga' => 5,
                'kapasitas_memori' => 512,
                'baterai' => 7,
                'harga' => 8500000,
            ],
            [
                'nama' => 'Lenovo ThinkPad E14',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 8,
                'kecepatan_vga' => 5,
                'kapasitas_memori' => 512,
                'baterai' => 8,
                'harga' => 12000000,
            ],
            [
                'nama' => 'Lenovo Legion 5',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 9,
                'kecepatan_vga' => 9,
                'kapasitas_memori' => 512,
                'baterai' => 6,
                'harga' => 18500000,
            ],

            // ====== ASUS ======
            [
                'nama' => 'ASUS VivoBook 14',
                'kecepatan_ram' => 8,
                'kecepatan_cpu' => 6,
                'kecepatan_vga' => 4,
                'kapasitas_memori' => 256,
                'baterai' => 8,
                'harga' => 7000000,
            ],
            [
                'nama' => 'ASUS VivoBook 15 Ryzen 5',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 8,
                'kecepatan_vga' => 5,
                'kapasitas_memori' => 512,
                'baterai' => 7,
                'harga' => 9500000,
            ],
            [
                'nama' => 'ASUS ZenBook 14 OLED',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 8,
                'kecepatan_vga' => 5,
                'kapasitas_memori' => 512,
                'baterai' => 9,
                'harga' => 15500000,
            ],
            [
                'nama' => 'ASUS TUF Gaming F15',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 9,
                'kecepatan_vga' => 9,
                'kapasitas_memori' => 512,
                'baterai' => 6,
                'harga' => 14500000,
            ],

            // ====== ACER ======
            [
                'nama' => 'Acer Aspire 3',
                'kecepatan_ram' => 8,
                'kecepatan_cpu' => 6,
                'kecepatan_vga' => 3,
                'kapasitas_memori' => 256,
                'baterai' => 7,
                'harga' => 6200000,
            ],
            [
                'nama' => 'Acer Aspire 5 i5',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 7,
                'kecepatan_vga' => 4,
                'kapasitas_memori' => 512,
                'baterai' => 8,
                'harga' => 9000000,
            ],
            [
                'nama' => 'Acer Swift 3',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 8,
                'kecepatan_vga' => 5,
                'kapasitas_memori' => 512,
                'baterai' => 9,
                'harga' => 13500000,
            ],

            // ====== HP ======
            [
                'nama' => 'HP 14s',
                'kecepatan_ram' => 8,
                'kecepatan_cpu' => 6,
                'kecepatan_vga' => 4,
                'kapasitas_memori' => 256,
                'baterai' => 8,
                'harga' => 6800000,
            ],
            [
                'nama' => 'HP Pavilion 14',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 7,
                'kecepatan_vga' => 4,
                'kapasitas_memori' => 512,
                'baterai' => 8,
                'harga' => 10500000,
            ],
            [
                'nama' => 'HP Victus 16',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 9,
                'kecepatan_vga' => 9,
                'kapasitas_memori' => 512,
                'baterai' => 6,
                'harga' => 17500000,
            ],

            // ====== DELL ======
            [
                'nama' => 'Dell Inspiron 14',
                'kecepatan_ram' => 8,
                'kecepatan_cpu' => 6,
                'kecepatan_vga' => 3,
                'kapasitas_memori' => 256,
                'baterai' => 7,
                'harga' => 7200000,
            ],
            [
                'nama' => 'Dell Inspiron 15',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 7,
                'kecepatan_vga' => 4,
                'kapasitas_memori' => 512,
                'baterai' => 8,
                'harga' => 9800000,
            ],
            [
                'nama' => 'Dell XPS 13',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 8,
                'kecepatan_vga' => 5,
                'kapasitas_memori' => 512,
                'baterai' => 9,
                'harga' => 21000000,
            ],

            // ====== MSI / GAMING ======
            [
                'nama' => 'MSI GF63 Thin',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 8,
                'kecepatan_vga' => 8,
                'kapasitas_memori' => 512,
                'baterai' => 6,
                'harga' => 13500000,
            ],
            [
                'nama' => 'MSI Katana GF66',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 9,
                'kecepatan_vga' => 9,
                'kapasitas_memori' => 1024,
                'baterai' => 6,
                'harga' => 19500000,
            ],

            // ====== ULTRABOOK ======
            [
                'nama' => 'Samsung Galaxy Book',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 7,
                'kecepatan_vga' => 4,
                'kapasitas_memori' => 512,
                'baterai' => 9,
                'harga' => 14500000,
            ],
            [
                'nama' => 'LG Gram 14',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 8,
                'kecepatan_vga' => 5,
                'kapasitas_memori' => 512,
                'baterai' => 10,
                'harga' => 23000000,
            ],
            [
                'nama' => 'Huawei MateBook D14',
                'kecepatan_ram' => 16,
                'kecepatan_cpu' => 7,
                'kecepatan_vga' => 5,
                'kapasitas_memori' => 512,
                'baterai' => 8,
                'harga' => 11000000,
            ],
            [
                'nama' => 'Xiaomi RedmiBook 15',
                'kecepatan_ram' => 8,
                'kecepatan_cpu' => 6,
                'kecepatan_vga' => 4,
                'kapasitas_memori' => 256,
                'baterai' => 8,
                'harga' => 6900000,
            ],
        ]);
    }
}
