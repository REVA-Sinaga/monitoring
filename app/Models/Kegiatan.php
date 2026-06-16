<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kegiatan extends Model
{
    use HasFactory;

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
        'alasan_penolakan',
        'dibuat_oleh_admin_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'target_selesai' => 'date',
            'approved_by_pimpinan_at' => 'datetime',
        ];
    }

    public function dibuatOlehAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh_admin_id');
    }

    public function penugasan(): HasOne
    {
        return $this->hasOne(KegiatanPetugas::class);
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(LaporanKegiatan::class);
    }

    public function kejadianDarurat(): HasMany
    {
        return $this->hasMany(KejadianDarurat::class);
    }

    public function getTargetLaporanAttribute(): int
    {
        return $this->jenis_kegiatan === 'survey'
            ? 1
            : (int) max(1, $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1);
    }

    public function getProgressAttribute(): float
    {
        $jumlah = array_key_exists('laporan_count', $this->attributes)
            ? (int) $this->attributes['laporan_count']
            : $this->laporan()->count();

        return min(100, ($jumlah / $this->target_laporan) * 100);
    }
}
