<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;

    protected $table = 'laptop';

    protected $fillable = [
        'merek',
        'model',
        'harga',
        'cpu_merek',
        'cpu_tier',
        'ram',
        'penyimpanan_jenis',
        'penyimpanan_kapasitas',
        'gpu_jenis',
    ];
}
