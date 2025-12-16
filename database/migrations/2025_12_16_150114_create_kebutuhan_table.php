<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('kebutuhan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pertanyaan');
            $table->unsignedBigInteger('id_kategori');
            $table->decimal('nilaicf', 3, 2);
            $table->timestamps();

            $table->foreign('id_pertanyaan')
                ->references('id_pertanyaan')
                ->on('pertanyaan')
                ->onDelete('cascade');

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->onDelete('cascade');
        });

    }

    public function down()
    {
        Schema::dropIfExists('kebutuhan');
    }
};
