<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('laporan_kegiatans', function (Blueprint $table) {
            $table->enum('level', ['ringan', 'sedang', 'berat', 'kritis'])->nullable()->after('is_darurat');
            $table->string('lokasi_koordinat')->nullable()->after('level');
        });
    }

    public function down()
    {
        Schema::table('laporan_kegiatans', function (Blueprint $table) {
            $table->dropColumn(['level', 'lokasi_koordinat']);
        });
    }
};