<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\KegiatanPetugas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TugasSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();
        $admin = User::where('role', 'admin')->first();
        $alfin = User::where('email', 'alfin@bbws.com')->first();
        $johannes = User::where('email', 'johannes@bbws.com')->first();
        $petugasList = [$alfin, $johannes];

        // Tugas untuk kegiatan "Dalam Proses" (sudah diterima)
        $berjalan = Kegiatan::where('status', 'dalam_proses')->get();
        foreach ($berjalan as $index => $kegiatan) {
            $petugas = $petugasList[$index % count($petugasList)];
            KegiatanPetugas::create([
                'kegiatan_id' => $kegiatan->id,
                'petugas_id' => $petugas->id,
                'assigned_by_admin_id' => $admin->id,
                'status_terima' => 'diterima',
                'diterima_at' => $today->copy()->subDays(rand(1, 2)),
            ]);
        }

        // Tugas untuk kegiatan "Direncanakan" (menunggu)
        $akanDatang = Kegiatan::where('status', 'direncanakan')->get();
        foreach ($akanDatang as $index => $kegiatan) {
            $petugas = $petugasList[$index % count($petugasList)];
            $status = $index % 2 == 0 ? 'menunggu' : 'diterima';
            KegiatanPetugas::create([
                'kegiatan_id' => $kegiatan->id,
                'petugas_id' => $petugas->id,
                'assigned_by_admin_id' => $admin->id,
                'status_terima' => $status,
                'diterima_at' => $status == 'diterima' ? $today->copy()->subHours(2) : null,
            ]);
        }

        // Tugas untuk kegiatan "Ditolak"
        $ditolak = Kegiatan::where('status', 'ditolak')->first();
        if ($ditolak) {
            KegiatanPetugas::create([
                'kegiatan_id' => $ditolak->id,
                'petugas_id' => $alfin->id,
                'assigned_by_admin_id' => $admin->id,
                'status_terima' => 'ditolak',
                'diterima_at' => null,
            ]);
        }
    }
}