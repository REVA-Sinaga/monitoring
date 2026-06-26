<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatans';

    protected $fillable = [
        'nama_kegiatan',
        'jenis_kegiatan',
        'nama_sungai_wilayah',
        'lokasi',
        'kecamatan',
        'kabupaten',
        'koordinat',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'target_selesai',
        'status',
        'approved_by_pimpinan_at',
        'dibuat_oleh_admin_id',
        'rekomendasi_tindak_lanjut',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'target_selesai' => 'date',
        'approved_by_pimpinan_at' => 'datetime',
    ];

    /**
     * Relasi ke User (Admin yang membuat kegiatan)
     */
    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_admin_id');
    }

    /**
     * Relasi ke KegiatanPetugas (TAMBAHKAN INI)
     */
    public function petugasTugas()
    {
        return $this->hasMany(KegiatanPetugas::class);
    }

    /**
     * Relasi ke LaporanKegiatan (TAMBAHKAN INI)
     */
    public function laporans()
    {
        return $this->hasMany(LaporanKegiatan::class);
    }

    /**
     * Relasi ke Notifikasi
     */
    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class);
    }

    /**
     * Relasi ke KejadianDarurat
     */
    public function kejadianDarurat()
    {
        return $this->hasMany(KejadianDarurat::class);
    }

    /**
     * Hitung progress kegiatan
     */
    public function getProgressAttribute()
    {
        $totalLaporan = $this->laporans()->count();
        $targetLaporan = $this->getTargetLaporan();

        if ($targetLaporan == 0) {
            return 0;
        }

        $progress = ($totalLaporan / $targetLaporan) * 100;
        return min($progress, 100);
    }

    /**
     * Get target laporan berdasarkan jenis kegiatan
     */
    public function getTargetLaporan()
    {
        if ($this->jenis_kegiatan == 'survey') {
            return 1;
        }

        if ($this->tanggal_mulai && $this->tanggal_selesai) {
            return $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1;
        }

        return 1;
    }

    /**
     * Cek apakah kegiatan melewati deadline
     */
    public function isOverdue()
    {
        if ($this->status === 'selesai' || $this->status === 'ditolak') {
            return false;
        }
        return now()->greaterThan($this->tanggal_selesai);
    }

    /**
     * Hitung sisa hari sampai deadline
     */
    public function getSisaHari()
    {
        if ($this->status === 'selesai' || $this->status === 'ditolak') {
            return 0;
        }

        $now = now();
        $deadline = Carbon::parse($this->tanggal_selesai);

        if ($now->greaterThan($deadline)) {
            return 0;
        }

        $hoursDiff = $now->diffInHours($deadline, false);
        $days = ceil($hoursDiff / 24);

        return max(0, (int) $days);
    }

    /**
     * Dapatkan status deadline
     */
    public function getDeadlineStatus()
    {
        if ($this->status === 'selesai') {
            return ['label' => '✅ Selesai', 'class' => 'text-success'];
        }

        if ($this->status === 'ditolak') {
            return ['label' => '❌ Ditolak', 'class' => 'text-danger'];
        }

        $sisaHari = $this->getSisaHari();

        if ($sisaHari <= 0) {
            return ['label' => '⚠️ Terlambat!', 'class' => 'text-danger fw-bold'];
        } elseif ($sisaHari <= 3) {
            return ['label' => '🔥 ' . $sisaHari . ' hari tersisa', 'class' => 'text-warning fw-bold'];
        } else {
            return ['label' => '📅 ' . $sisaHari . ' hari tersisa', 'class' => 'text-muted'];
        }
    }

    /**
     * Scope untuk filter status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}