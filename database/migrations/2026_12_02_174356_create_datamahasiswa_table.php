<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datamahasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 20)->unique();
            $table->string('angkatan', 10);
            $table->integer('sks_lulus')->default(0);
            $table->string('status_keaktifan', 50);

            // Kolom Integrasi Antar-Modul (Foreign Keys)
            $table->foreignId('prodi_id')->nullable()->constrained('prodi')->nullOnDelete();
            $table->string('dosen_nidn', 20)->nullable();
            $table->foreignId('topik_id')->nullable()->constrained('topik_bidang_ilmu')->nullOnDelete();
            $table->string('kode_ruang', 20)->nullable();

            $table->foreign('dosen_nidn')->references('nidn')->on('Modul_Dosen_Pembimbing')->nullOnDelete();
            $table->foreign('kode_ruang')->references('kode_ruang')->on('tb_ruang')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datamahasiswa');
    }
};