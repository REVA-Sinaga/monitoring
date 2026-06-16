<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\KegiatanPetugas;
use App\Models\User;
use Illuminate\Database\Seeder;

class TugasSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $alfin = User::where('email', 'alfin@bbws.com')->firstOrFail();
        $johannes = User::where('email', 'johannes@bbws.com')->firstOrFail();
        $assignments = [
            ['Survey Drainase Sungai Simpangkanan', $alfin, 'menunggu'],
            ['Pemeliharaan Tanggul Sungai Tanggul', $johannes, 'menunggu'],
            ['Pemantauan Aek Natas', $alfin, 'diterima'],
            ['Survey Bale', $johannes, 'diterima'],
        ];
        foreach ($assignments as [$nama, $petugas, $status]) {
            KegiatanPetugas::updateOrCreate(['kegiatan_id' => Kegiatan::where('nama_kegiatan', $nama)->value('id')], [
                'petugas_id' => $petugas->id,
                'assigned_by_admin_id' => $admin->id,
                'status_terima' => $status,
                'diterima_at' => $status === 'diterima' ? now() : null,
            ]);
        }
    }
}
