<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';

    protected $fillable = ['nama'];

    public function kebutuhan()
    {
        return $this->hasMany(Kebutuhan::class, 'id_kategori', 'id_kategori');
    }

    public function hasil()
    {
        return $this->hasMany(Hasil::class, 'id_kategori', 'id_kategori');
    }
}
