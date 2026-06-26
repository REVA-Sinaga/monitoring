<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('notifikasis', function (Blueprint $table) {
            // Ubah tipe kolom menjadi string (bukan enum)
            $table->string('tipe', 50)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('notifikasis', function (Blueprint $table) {
            $table->enum('tipe', ['izin_mulai', 'tugas_baru', 'tugas_diterima', 'kegiatan_selesai'])->change();
        });
    }
};