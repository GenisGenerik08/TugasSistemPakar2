<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';

    protected $fillable = [
        'nama',
        'slug',
    ];


    public function pertanyaan()
    {
        return $this->belongsToMany(Pertanyaan::class, 'pertanyaan_kategori', 'kategori_id', 'pertanyaan_id')
                    ->withPivot('cf_pakar')
                    ->withTimestamps();
    }


    public function aturanKategori()
    {
        return $this->hasMany(AturanKategori::class, 'kategori_id');
    }


    public function konsultasiHasil()
    {
        return $this->hasMany(Konsultasi::class, 'kategori_hasil_id');
    }
}
