<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengguna')->nullable();
            $table->unsignedBigInteger('kategori_hasil_id')->nullable();
            $table->decimal('cf_hasil', 5, 3)->nullable();
            $table->timestamps();

            $table->foreign('kategori_hasil_id')->references('id')->on('kategori')->nullOnDelete();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};
