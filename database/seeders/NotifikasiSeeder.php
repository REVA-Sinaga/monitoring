<?php

namespace Database\Seeders;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotifikasiSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(fn (User $user) => Notifikasi::firstOrCreate([
            'user_id' => $user->id,
            'judul' => 'Selamat Datang',
        ], [
            'pesan' => 'Selamat datang di Sistem Monitoring Kegiatan Lapangan.',
            'tipe' => 'izin_mulai',
        ]));
    }
}
