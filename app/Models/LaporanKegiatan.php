<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKegiatan extends Model
{
    use HasFactory;

    protected $table = 'laporan_kegiatans';

    protected $fillable = [
        'kegiatan_id',
        'petugas_id',
        'foto_path',
        'deskripsi_progress',
        'is_darurat',
        'level',
        'lokasi_koordinat',
        'status',           // ✅ TAMBAHKAN INI
        'tanggal_laporan',
        'urutan_k',
        'urutan_ke',
        'is_featured',
    ];

    protected $casts = [
        'is_darurat' => 'boolean',
        'is_featured' => 'boolean',
        'tanggal_laporan' => 'date',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}