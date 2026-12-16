<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kereta', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->string('gambar');
            $table->string('nama_kereta');
            $table->string('stasiun_awal');
            $table->string('stasiun_tujuan');
            $table->time('waktu_keberangkatan');
            $table->time('waktu_kedatangan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_kereta');
    }
};
