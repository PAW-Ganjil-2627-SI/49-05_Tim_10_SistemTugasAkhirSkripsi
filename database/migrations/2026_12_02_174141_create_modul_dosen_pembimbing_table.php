<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Modul_Dosen_Pembimbing', function (Blueprint $table) {
            $table->string('nidn', 20)->primary();
            $table->string('nama_dosen');
            $table->string('email')->unique();
            $table->string('bidang_keahlian');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Modul_Dosen_Pembimbing');
    }
};