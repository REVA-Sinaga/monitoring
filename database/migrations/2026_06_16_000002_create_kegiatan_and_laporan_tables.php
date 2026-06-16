<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kegiatan');
            $table->enum('jenis_kegiatan', ['survey', 'pemantauan', 'pemeliharaan']);
            $table->string('nama_sungai_wilayah');
            $table->string('lokasi');
            $table->string('kecamatan');
            $table->string('kabupaten');
            $table->string('koordinat');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->text('deskripsi');
            $table->date('target_selesai');
            $table->enum('status', [
                'direncanakan',
                'siap_dikerjakan',
                'dalam_proses',
                'selesai',
                'ditolak',
            ])->default('direncanakan');
            $table->timestamp('approved_by_pimpinan_at')->nullable();
            $table->foreignId('dibuat_oleh_admin_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamps();

            $table->index(['status', 'jenis_kegiatan']);
            $table->index('tanggal_mulai');
        });

        Schema::create('kegiatan_petugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')
                ->constrained('kegiatans')
                ->cascadeOnDelete();
            $table->foreignId('petugas_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('assigned_by_admin_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->enum('status_terima', ['menunggu', 'diterima', 'ditolak'])
                ->default('menunggu');
            $table->timestamp('diterima_at')->nullable();
            $table->unsignedTinyInteger('nilai')->nullable();
            $table->text('catatan_penilaian')->nullable();
            $table->timestamp('dinilai_at')->nullable();
            $table->foreignId('dinilai_oleh_admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();

            $table->unique('kegiatan_id');
            $table->index(['petugas_id', 'status_terima']);
        });

        Schema::create('laporan_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')
                ->constrained('kegiatans')
                ->cascadeOnDelete();
            $table->foreignId('petugas_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->string('foto_path')->nullable();
            $table->text('deskripsi_progress');
            $table->date('tanggal_laporan');
            $table->unsignedInteger('urutan_ke')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['kegiatan_id', 'tanggal_laporan']);
            $table->index(['petugas_id', 'tanggal_laporan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kegiatans');
        Schema::dropIfExists('kegiatan_petugas');
        Schema::dropIfExists('kegiatans');
    }
};
