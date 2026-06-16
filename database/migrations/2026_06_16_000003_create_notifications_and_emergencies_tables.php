<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->text('alasan_penolakan')->nullable()->after('approved_by_pimpinan_at');
        });

        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kegiatan_id')->nullable()->constrained('kegiatans')->cascadeOnDelete();
            $table->string('judul');
            $table->text('pesan');
            $table->enum('tipe', [
                'izin_mulai',
                'tugas_baru',
                'laporan_masuk',
                'kegiatan_selesai',
                'deadline',
                'penilaian',
                'kejadian_darurat',
            ]);
            $table->boolean('is_dibaca')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'is_dibaca']);
        });

        Schema::create('kejadian_darurats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
            $table->foreignId('petugas_id')->constrained('users')->restrictOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->enum('level', ['ringan', 'sedang', 'berat', 'kritis']);
            $table->string('foto_path')->nullable();
            $table->string('lokasi_koordinat')->nullable();
            $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending');
            $table->text('tindakan_admin')->nullable();
            $table->timestamps();
            $table->index(['status', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kejadian_darurats');
        Schema::dropIfExists('notifikasis');
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->dropColumn('alasan_penolakan');
        });
    }
};
