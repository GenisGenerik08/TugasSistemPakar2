<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
    protected $table = 'pertanyaan';
    protected $primaryKey = 'id_pertanyaan';

    protected $fillable = ['pertanyaan'];

    public function kebutuhan()
    {
        return $this->hasMany(Kebutuhan::class, 'id_pertanyaan', 'id_pertanyaan');
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'id_pertanyaan', 'id_pertanyaan');
    }
}
