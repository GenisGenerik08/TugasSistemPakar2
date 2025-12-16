<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id('id_nilai');
            $table->foreignId('id_pertanyaan')->constrained('pertanyaan', 'id_pertanyaan');
            $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori');
            $table->foreignId('id_hasil')->constrained('hasil', 'id_hasil');
            $table->float('nilai');
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('nilai');
    }
};
