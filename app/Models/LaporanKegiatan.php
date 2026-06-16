<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanKegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kegiatan_id',
        'petugas_id',
        'foto_path',
        'deskripsi_progress',
        'tanggal_laporan',
        'urutan_ke',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_laporan' => 'date',
            'urutan_ke' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
