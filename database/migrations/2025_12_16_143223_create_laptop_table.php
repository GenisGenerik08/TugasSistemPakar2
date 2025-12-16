<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('laptop', function (Blueprint $table) {
            $table->id('id_laptop');
            $table->string('nama');
            $table->integer('kecepatan_ram');
            $table->integer('kecepatan_cpu');
            $table->integer('kecepatan_vga');
            $table->integer('kapasitas_memori');
            $table->integer('baterai');
            $table->integer('harga');
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('laptop');
    }
};
