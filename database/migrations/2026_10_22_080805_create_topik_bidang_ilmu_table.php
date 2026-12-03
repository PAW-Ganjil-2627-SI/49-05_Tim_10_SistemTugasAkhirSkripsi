
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('topik_bidang_ilmu')) {

            Schema::create('topik_bidang_ilmu', function (Blueprint $table) {
                $table->id();
                $table->string('Rumpun_Ilmu');
                $table->string('Pengelolaan_Taksonomi_Topik_Riset');
                $table->text('Deskripsi_Fokus');
                $table->string('Kata_Kunci_Penelitian');
                $table->timestamps();
            });

        } else {

            // Tambahkan timestamps jika belum tersedia
            Schema::table('topik_bidang_ilmu', function (Blueprint $table) {

                if (!Schema::hasColumn('topik_bidang_ilmu', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }

                if (!Schema::hasColumn('topik_bidang_ilmu', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }

            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus tabel yang sudah berisi data.
    }
};
