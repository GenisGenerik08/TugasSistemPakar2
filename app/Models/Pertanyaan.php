<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
    use HasFactory;

    protected $table = 'pertanyaan';

    protected $fillable = [
        'teks',
    ];


    public function kategori()
    {
        return $this->belongsToMany(Kategori::class, 'pertanyaan_kategori', 'pertanyaan_id', 'kategori_id')
                    ->withPivot('cf_pakar')
                    ->withTimestamps();
    }


    public function jawaban()
    {
        return $this->hasMany(Jawaban::class, 'pertanyaan_id');
    }
}
