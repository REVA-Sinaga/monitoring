<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\LaporanKegiatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->put('laporan_foto/placeholder.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));
        $alfin = User::where('email', 'alfin@bbws.com')->firstOrFail();
        $johannes = User::where('email', 'johannes@bbws.com')->firstOrFail();
        $aek = Kegiatan::where('nama_kegiatan', 'Pemantauan Aek Natas')->firstOrFail();
        $bale = Kegiatan::where('nama_kegiatan', 'Survey Bale')->firstOrFail();
        foreach ([[$aek, $alfin, 1], [$aek, $alfin, 2], [$bale, $johannes, 1]] as [$kegiatan, $petugas, $urutan]) {
            LaporanKegiatan::updateOrCreate(['kegiatan_id' => $kegiatan->id, 'petugas_id' => $petugas->id, 'urutan_ke' => $urutan], [
                'foto_path' => 'laporan_foto/placeholder.png',
                'deskripsi_progress' => "Laporan progress ke-{$urutan}.",
                'tanggal_laporan' => $kegiatan->tanggal_mulai->copy()->addDays($urutan - 1),
            ]);
        }
    }
}
