<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('hasil', function (Blueprint $table) {
            $table->id('id_hasil');
            $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori');
            $table->float('nilai_akhir');
            $table->date('tanggal');
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('hasil');
    }
};
