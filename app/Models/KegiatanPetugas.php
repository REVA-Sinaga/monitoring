<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanPetugas extends Model
{
    use HasFactory;

    protected $table = 'kegiatan_petugas';

    protected $fillable = [
        'kegiatan_id',
        'petugas_id',
        'assigned_by_admin_id',
        'status_terima',
        'diterima_at',
        'nilai',
        'catatan_penilaian',
        'nilai_at',
        'nilai_oleh_admin_id',
    ];

    protected $casts = [
        'diterima_at' => 'datetime',
        'nilai_at' => 'datetime',
    ];

    /**
     * Relasi ke Kegiatan
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    /**
     * Relasi ke Petugas (User)
     */
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /**
     * Relasi ke Admin yang memberikan penilaian
     */
    public function penilai()
    {
        return $this->belongsTo(User::class, 'nilai_oleh_admin_id');
    }

    /**
     * Relasi ke Admin yang menugaskan
     */
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by_admin_id');
    }
}