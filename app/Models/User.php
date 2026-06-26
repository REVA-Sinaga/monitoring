<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'foto_profile',
        'no_telepon',
        'jabatan',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi ke Kegiatan (Admin yang membuat)
     */
    public function kegiatanDibuat()
    {
        return $this->hasMany(Kegiatan::class, 'dibuat_oleh_admin_id');
    }

    /**
     * Relasi ke KegiatanPetugas (Petugas yang ditugaskan)
     */
    public function petugasTugas()
    {
        return $this->hasMany(KegiatanPetugas::class, 'petugas_id');
    }

    /**
     * Relasi ke KegiatanPetugas (Alias untuk tugasPetugas)
     */
    public function tugasPetugas()
    {
        return $this->hasMany(KegiatanPetugas::class, 'petugas_id');
    }

    /**
     * Relasi ke LaporanKegiatan
     */
    public function laporans()
    {
        return $this->hasMany(LaporanKegiatan::class, 'petugas_id');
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
        return $this->hasMany(KejadianDarurat::class, 'petugas_id');
    }

    /**
     * Cek role user
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPimpinan()
    {
        return $this->role === 'pimpinan';
    }

    public function isPetugas()
    {
        return $this->role === 'petugas';
    }
}