<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    use HasFactory;

    protected $table = 'konsultasi';

    protected $fillable = [
        'nama_pengguna',
        'kategori_hasil_id',
        'cf_hasil',
    ];

    public function jawaban()
    {
        return $this->hasMany(Jawaban::class, 'konsultasi_id');
    }


    public function kategoriHasil()
    {
        return $this->belongsTo(Kategori::class, 'kategori_hasil_id');
    }
}
