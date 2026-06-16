<?php

namespace App\Services;

use App\Models\Kegiatan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class NotifikasiService
{
    public function kirim(User $user, string $judul, string $pesan, string $tipe, ?Kegiatan $kegiatan = null): Notifikasi
    {
        return Notifikasi::create([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan?->id,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
        ]);
    }

    public function kirimKeRole(string $role, string $judul, string $pesan, string $tipe, ?Kegiatan $kegiatan = null): void
    {
        User::where('role', $role)->each(
            fn (User $user) => $this->kirim($user, $judul, $pesan, $tipe, $kegiatan)
        );
    }

    public function penggunaDenganRole(string $role): Collection
    {
        return User::where('role', $role)->get();
    }
}
