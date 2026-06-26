<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KejadianDarurat extends Model
{
    use HasFactory;

    protected $table = 'kejadian_darurats';

    protected $fillable = [
        'kegiatan_id',
        'petugas_id',
        'judul',
        'deskripsi',      // sesuai migrasi
        'level',          // ringan, sedang, berat, kritis
        'foto_path',      // sesuai migrasi
        'lokasi_koordinat',
        'status',         // pending, diproses, selesai
        'tindakan_admin',
    ];

    protected $casts = [
        'status' => 'string',
        'level' => 'string',
    ];

    // Relasi ke Kegiatan
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    // Relasi ke Petugas
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    // Scope status
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDiproses($query)
    {
        return $query->where('status', 'diproses');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    // Status badge
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'diproses' => 'info',
            'selesai' => 'success',
            default => 'secondary',
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            default => ucfirst($this->status),
        };
    }

    // Level badge
    public function getLevelBadgeAttribute()
    {
        return match($this->level) {
            'ringan' => 'success',
            'sedang' => 'warning',
            'berat' => 'danger',
            'kritis' => 'dark',
            default => 'secondary',
        };
    }

    public function getLevelLabelAttribute()
    {
        return match($this->level) {
            'ringan' => 'Ringan',
            'sedang' => 'Sedang',
            'berat' => 'Berat',
            'kritis' => 'Kritis',
            default => ucfirst($this->level),
        };
    }
}