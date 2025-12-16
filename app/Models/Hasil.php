<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hasil extends Model
{
    protected $table = 'hasil';
    protected $primaryKey = 'id_hasil';

    protected $fillable = [
        'id_kategori',
        'nilai_akhir',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'id_hasil', 'id_hasil');
    }
}
