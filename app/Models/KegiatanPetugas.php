<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'dinilai_at',
        'dinilai_oleh_admin_id',
    ];

    protected function casts(): array
    {
        return [
            'diterima_at' => 'datetime',
            'dinilai_at' => 'datetime',
            'nilai' => 'integer',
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

    public function assignedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by_admin_id');
    }

    public function dinilaiOlehAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dinilai_oleh_admin_id');
    }
}
