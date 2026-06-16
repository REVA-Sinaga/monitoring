<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KejadianDarurat extends Model
{
    protected $fillable = [
        'kegiatan_id', 'petugas_id', 'judul', 'deskripsi', 'level', 'foto_path',
        'lokasi_koordinat', 'status', 'tindakan_admin',
    ];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
