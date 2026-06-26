<?php

namespace App\Services;

use App\Models\KegiatanPetugas;
use App\Models\Notifikasi;
use App\Models\User;

class NotifikasiService
{
    public function kirimTugasBaru(KegiatanPetugas $tugas): void
    {
        $petugas = $tugas->petugas;
        $kegiatan = $tugas->kegiatan;

        if (!$petugas) {
            return;
        }

        Notifikasi::create([
            'user_id' => $petugas->id,
            'kegiatan_id' => $kegiatan->id,
            'judul' => '📋 Tugas Baru',
            'pesan' => "Anda mendapat tugas baru: '{$kegiatan->nama_kegiatan}'.",
            'tipe' => 'tugas_baru',
            'is_dibaca' => false,
        ]);
    }

    /**
     * Kirim notifikasi ke semua admin - menerima ARRAY
     */
    public function kirimKeAdmin(array $data): void
    {
        $adminIds = User::where('role', 'admin')->pluck('id');
        
        foreach ($adminIds as $adminId) {
            Notifikasi::create([
                'user_id' => $adminId,
                'kegiatan_id' => $data['kegiatan_id'] ?? null,
                'judul' => $data['judul'] ?? 'Notifikasi',
                'pesan' => $data['pesan'] ?? '',
                'tipe' => 'kejadian_darurat',
                'is_dibaca' => false,
            ]);
        }
    }

    /**
     * Kirim notifikasi ke pimpinan - menerima ARRAY
     */
    public function kirimKePimpinan(array $data): void
    {
        $pimpinanIds = User::where('role', 'pimpinan')->pluck('id');
        
        foreach ($pimpinanIds as $pimpinanId) {
            Notifikasi::create([
                'user_id' => $pimpinanId,
                'kegiatan_id' => $data['kegiatan_id'] ?? null,
                'judul' => $data['judul'] ?? 'Notifikasi',
                'pesan' => $data['pesan'] ?? '',
                'tipe' => 'kejadian_darurat',
                'is_dibaca' => false,
            ]);
        }
    }

    /**
     * Kirim notifikasi ke user tertentu
     */
    public function kirimKeUser(int $userId, string $judul, string $pesan, string $tipe = 'info', ?int $kegiatanId = null): void
    {
        Notifikasi::create([
            'user_id' => $userId,
            'kegiatan_id' => $kegiatanId,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
            'is_dibaca' => false,
        ]);
    }
}