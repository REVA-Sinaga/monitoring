<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('laporan_kegiatans', function (Blueprint $table) {
            $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending')->after('is_darurat');
        });
    }

    public function down()
    {
        Schema::table('laporan_kegiatans', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};