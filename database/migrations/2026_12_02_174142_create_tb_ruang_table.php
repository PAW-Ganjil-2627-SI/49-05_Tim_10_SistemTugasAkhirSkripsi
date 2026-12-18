<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('tb_ruang', function (Blueprint $table) {
            $table->string('kode_ruang', 20)->primary();
            $table->string('nama_ruang');
            $table->string('no_gedung', 100);
            $table->integer('kapasitas');
            $table->text('fasilitas')->nullable();
            $table->integer('kapa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_ruang');
    }
};