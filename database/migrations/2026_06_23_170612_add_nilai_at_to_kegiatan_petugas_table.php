<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kegiatan_petugas', function (Blueprint $table) {
            if (!Schema::hasColumn('kegiatan_petugas', 'nilai_at')) {
                $table->timestamp('nilai_at')->nullable()->after('nilai');
            }
        });
    }

    public function down()
    {
        Schema::table('kegiatan_petugas', function (Blueprint $table) {
            $table->dropColumn('nilai_at');
        });
    }
};