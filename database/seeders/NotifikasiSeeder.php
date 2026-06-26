<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\Notifikasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class NotifikasiSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();
        $admin = User::where('role', 'admin')->first();
        $pimpinan = User::where('role', 'pimpinan')->first();
        $alfin = User::where('email', 'alfin@bbws.com')->first();
        $johannes = User::where('email', 'johannes@bbws.com')->first();

        $akanDatang = Kegiatan::where('status', 'direncanakan')->first();
        $berjalan = Kegiatan::where('status', 'dalam_proses')->first();

        $notifikasiData = [
            [
                'user_id' => $pimpinan->id,
                'kegiatan_id' => $akanDatang?->id,
                'judul' => '📋 Kegiatan Baru',
                'pesan' => 'Kegiatan "' . ($akanDatang?->nama_kegiatan ?? '') . '" menunggu persetujuan.',
                'tipe' => 'izin_mulai',
                'is_dibaca' => false,
                'created_at' => $today->copy()->subHours(2),
            ],
            [
                'user_id' => $alfin->id,
                'kegiatan_id' => $berjalan?->id,
                'judul' => '📋 Tugas Baru',
                'pesan' => 'Anda mendapat tugas baru: "' . ($berjalan?->nama_kegiatan ?? '') . '".',
                'tipe' => 'tugas_baru',
                'is_dibaca' => false,
                'created_at' => $today->copy()->subDays(2),
            ],
            [
                'user_id' => $admin->id,
                'kegiatan_id' => $berjalan?->id,
                'judul' => '📋 Laporan Baru',
                'pesan' => 'Petugas Alfin telah membuat laporan untuk "' . ($berjalan?->nama_kegiatan ?? '') . '".',
                'tipe' => 'laporan_baru',
                'is_dibaca' => true,
                'created_at' => $today->copy()->subHours(3),
            ],
        ];

        foreach ($notifikasiData as $data) {
            Notifikasi::create($data);
        }
    }
}