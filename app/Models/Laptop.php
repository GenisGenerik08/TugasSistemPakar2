<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;

    protected $table = 'laptop';
    protected $primaryKey = 'id_laptop';

    protected $fillable = [
        'nama',
        'kecepatan_ram',
        'kecepatan_cpu',
        'kecepatan_vga',
        'kapasitas_memori',
        'baterai',
        'harga',
    ];
}
