<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\KegiatanPetugas;
use App\Models\LaporanKegiatan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();
        $alfin = User::where('email', 'alfin@bbws.com')->first();
        $johannes = User::where('email', 'johannes@bbws.com')->first();

        if (!$alfin || !$johannes) {
            $this->command->error('Petugas tidak ditemukan!');
            return;
        }

        // ============================================================
        // HAPUS SEMUA LAPORAN LAMA
        // ============================================================
        LaporanKegiatan::truncate();

        // ============================================================
        // AMBIL KEGIATAN YANG MENJADI TUGAS ALFIN
        // ============================================================
        $alfinTugas = KegiatanPetugas::where('petugas_id', $alfin->id)
            ->where('status_terima', 'diterima')
            ->with('kegiatan')
            ->get();

        // ============================================================
        // AMBIL KEGIATAN YANG MENJADI TUGAS JOHANNES
        // ============================================================
        $johannesTugas = KegiatanPetugas::where('petugas_id', $johannes->id)
            ->where('status_terima', 'diterima')
            ->with('kegiatan')
            ->get();

        // ============================================================
        // DATA LAPORAN YANG AKAN DIBUAT (TANPA DUPLIKASI)
        // ============================================================
        $laporanData = [];

        // Laporan untuk Alfin
        foreach ($alfinTugas as $tugas) {
            $kegiatan = $tugas->kegiatan;
            if (!$kegiatan) continue;

            // Buat 1-2 laporan per kegiatan (tidak duplikat)
            $laporanData[] = [
                'kegiatan_id' => $kegiatan->id,
                'petugas_id' => $alfin->id,
                'deskripsi' => 'Laporan progress ke-1 untuk ' . $kegiatan->nama_kegiatan,
                'tanggal' => $today->copy()->subDays(rand(0, 2)),
            ];

            // Jika kegiatan masih berjalan, tambahkan laporan ke-2
            if ($kegiatan->status == 'dalam_proses' || $kegiatan->status == 'siap_dikerjakan') {
                $laporanData[] = [
                    'kegiatan_id' => $kegiatan->id,
                    'petugas_id' => $alfin->id,
                    'deskripsi' => 'Laporan progress ke-2 untuk ' . $kegiatan->nama_kegiatan,
                    'tanggal' => $today,
                ];
            }
        }

        // Laporan untuk Johannes
        foreach ($johannesTugas as $tugas) {
            $kegiatan = $tugas->kegiatan;
            if (!$kegiatan) continue;

            // Buat 1-2 laporan per kegiatan (tidak duplikat)
            $laporanData[] = [
                'kegiatan_id' => $kegiatan->id,
                'petugas_id' => $johannes->id,
                'deskripsi' => 'Laporan progress ke-1 untuk ' . $kegiatan->nama_kegiatan,
                'tanggal' => $today->copy()->subDays(rand(0, 2)),
            ];

            if ($kegiatan->status == 'dalam_proses' || $kegiatan->status == 'siap_dikerjakan') {
                $laporanData[] = [
                    'kegiatan_id' => $kegiatan->id,
                    'petugas_id' => $johannes->id,
                    'deskripsi' => 'Laporan progress ke-2 untuk ' . $kegiatan->nama_kegiatan,
                    'tanggal' => $today,
                ];
            }
        }

        // Simpan laporan
        foreach ($laporanData as $data) {
            LaporanKegiatan::create([
                'kegiatan_id' => $data['kegiatan_id'],
                'petugas_id' => $data['petugas_id'],
                'foto_path' => null,
                'deskripsi_progress' => $data['deskripsi'],
                'tanggal_laporan' => $data['tanggal'],
                'is_featured' => false,
            ]);
        }

        $this->command->info('✅ Laporan berhasil dibuat!');
        $this->command->info('   Total laporan: ' . LaporanKegiatan::count());
        $this->command->info('   Alfin: ' . LaporanKegiatan::where('petugas_id', $alfin->id)->count() . ' laporan');
        $this->command->info('   Johannes: ' . LaporanKegiatan::where('petugas_id', $johannes->id)->count() . ' laporan');
    }
}