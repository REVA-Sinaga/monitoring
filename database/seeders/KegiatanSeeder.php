<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();
        $yesterday = Carbon::today()->subDay();
        $tomorrow = Carbon::today()->addDay();

        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $this->command->error('⚠️ Admin tidak ditemukan! Jalankan UserSeeder dulu.');
            return;
        }

        // ============================================================
        // KEGIATAN SEDANG BERJALAN (4)
        // ============================================================
        $kegiatanBerjalan = [
            [
                'nama_kegiatan' => 'Pemantauan Debit Air Sungai Barumun',
                'jenis_kegiatan' => 'pemantauan',
                'nama_sungai_wilayah' => 'Sungai Barumun',
                'lokasi' => 'Kabupaten Padang Lawas',
                'kecamatan' => 'Barumun',
                'kabupaten' => 'Padang Lawas',
                'koordinat' => '1.4567000, 99.7890000',
                'tanggal_mulai' => $today->copy()->subDays(2),
                'tanggal_selesai' => $today->copy()->addDays(3),
                'deskripsi' => 'Pemantauan debit air Sungai Barumun selama 5 hari.',
                'target_selesai' => $today->copy()->addDays(3),
                'status' => 'dalam_proses',
                'dibuat_oleh_admin_id' => $admin->id,
            ],
            [
                'nama_kegiatan' => 'Pemantauan Aek Natas',
                'jenis_kegiatan' => 'pemantauan',
                'nama_sungai_wilayah' => 'Aek Natas',
                'lokasi' => 'Kabupaten Tapanuli Selatan',
                'kecamatan' => 'Aek Natas',
                'kabupaten' => 'Tapanuli Selatan',
                'koordinat' => '1.6543000, 99.3456000',
                'tanggal_mulai' => $today->copy()->subDays(1),
                'tanggal_selesai' => $today->copy()->addDays(4),
                'deskripsi' => 'Pemantauan kondisi Aek Natas pasca hujan deras.',
                'target_selesai' => $today->copy()->addDays(4),
                'status' => 'dalam_proses',
                'dibuat_oleh_admin_id' => $admin->id,
            ],
            [
                'nama_kegiatan' => 'Survey Bale',
                'jenis_kegiatan' => 'survey',
                'nama_sungai_wilayah' => 'Sungai Bale',
                'lokasi' => 'Kabupaten Dairi',
                'kecamatan' => 'Sidikalang',
                'kabupaten' => 'Dairi',
                'koordinat' => '2.7654000, 98.3210000',
                'tanggal_mulai' => $today,
                'tanggal_selesai' => $today->copy()->addDays(2),
                'deskripsi' => 'Survey Sungai Bale untuk studi kelayakan pembangunan PLTA.',
                'target_selesai' => $today->copy()->addDays(2),
                'status' => 'dalam_proses',
                'dibuat_oleh_admin_id' => $admin->id,
            ],
            [
                'nama_kegiatan' => 'Pemeliharaan Pintu Air Sungai Silau',
                'jenis_kegiatan' => 'pemeliharaan',
                'nama_sungai_wilayah' => 'Sungai Silau',
                'lokasi' => 'Kabupaten Simalungun',
                'kecamatan' => 'Silau Kahean',
                'kabupaten' => 'Simalungun',
                'koordinat' => '2.8765000, 98.9876000',
                'tanggal_mulai' => $today->copy()->subDays(1),
                'tanggal_selesai' => $today->copy()->addDays(3),
                'deskripsi' => 'Pemeliharaan dan perbaikan pintu air Sungai Silau.',
                'target_selesai' => $today->copy()->addDays(3),
                'status' => 'dalam_proses',
                'dibuat_oleh_admin_id' => $admin->id,
            ],
        ];

        foreach ($kegiatanBerjalan as $data) {
            Kegiatan::create($data);
        }

        // ============================================================
        // KEGIATAN AKAN DATANG (6)
        // ============================================================
        $kegiatanAkanDatang = [
            [
                'nama_kegiatan' => 'Survey Kondisi Tanggul Sungai Asahan',
                'jenis_kegiatan' => 'survey',
                'nama_sungai_wilayah' => 'Sungai Asahan',
                'lokasi' => 'Kabupaten Asahan',
                'kecamatan' => 'Kisaran',
                'kabupaten' => 'Asahan',
                'koordinat' => '2.9875000, 99.5678000',
                'tanggal_mulai' => $tomorrow->copy()->addDays(2),
                'tanggal_selesai' => $tomorrow->copy()->addDays(4),
                'deskripsi' => 'Survey kondisi tanggul Sungai Asahan untuk identifikasi kerusakan.',
                'target_selesai' => $tomorrow->copy()->addDays(4),
                'status' => 'direncanakan',
                'dibuat_oleh_admin_id' => $admin->id,
            ],
            [
                'nama_kegiatan' => 'Pemantauan Kualitas Air Sungai Batang Gadis',
                'jenis_kegiatan' => 'pemantauan',
                'nama_sungai_wilayah' => 'Sungai Batang Gadis',
                'lokasi' => 'Kabupaten Mandailing Natal',
                'kecamatan' => 'Panyabungan',
                'kabupaten' => 'Mandailing Natal',
                'koordinat' => '0.8765000, 99.6543000',
                'tanggal_mulai' => $tomorrow->copy()->addDays(4),
                'tanggal_selesai' => $tomorrow->copy()->addDays(10),
                'deskripsi' => 'Pemantauan kualitas air Sungai Batang Gadis untuk analisis pencemaran.',
                'target_selesai' => $tomorrow->copy()->addDays(10),
                'status' => 'direncanakan',
                'dibuat_oleh_admin_id' => $admin->id,
            ],
            [
                'nama_kegiatan' => 'Pemeliharaan Tanggul Sungai Tanggul',
                'jenis_kegiatan' => 'pemeliharaan',
                'nama_sungai_wilayah' => 'Sungai Tanggul',
                'lokasi' => 'Kabupaten Deli Serdang',
                'kecamatan' => 'Pancur Batu',
                'kabupaten' => 'Deli Serdang',
                'koordinat' => '3.4231000, 98.7543000',
                'tanggal_mulai' => $tomorrow->copy()->addDays(3),
                'tanggal_selesai' => $tomorrow->copy()->addDays(6),
                'deskripsi' => 'Perbaikan tanggul Sungai Tanggul yang mengalami longsor.',
                'target_selesai' => $tomorrow->copy()->addDays(6),
                'status' => 'direncanakan',
                'dibuat_oleh_admin_id' => $admin->id,
            ],
            [
                'nama_kegiatan' => 'Survey Topografi Sungai Wampu',
                'jenis_kegiatan' => 'survey',
                'nama_sungai_wilayah' => 'Sungai Wampu',
                'lokasi' => 'Kabupaten Langkat',
                'kecamatan' => 'Sei Bingei',
                'kabupaten' => 'Langkat',
                'koordinat' => '3.6542000, 98.3456000',
                'tanggal_mulai' => $tomorrow->copy()->addDays(6),
                'tanggal_selesai' => $tomorrow->copy()->addDays(8),
                'deskripsi' => 'Survey topografi Sungai Wampu untuk perencanaan pembangunan tanggul.',
                'target_selesai' => $tomorrow->copy()->addDays(8),
                'status' => 'direncanakan',
                'dibuat_oleh_admin_id' => $admin->id,
            ],
            [
                'nama_kegiatan' => 'Pemantauan Sedimentasi Sungai Rokan',
                'jenis_kegiatan' => 'pemantauan',
                'nama_sungai_wilayah' => 'Sungai Rokan',
                'lokasi' => 'Kabupaten Rokan Hulu',
                'kecamatan' => 'Rokan',
                'kabupaten' => 'Rokan Hulu',
                'koordinat' => '0.8765000, 100.6543000',
                'tanggal_mulai' => $tomorrow->copy()->addDays(8),
                'tanggal_selesai' => $tomorrow->copy()->addDays(14),
                'deskripsi' => 'Pemantauan sedimentasi Sungai Rokan untuk pencegahan pendangkalan.',
                'target_selesai' => $tomorrow->copy()->addDays(14),
                'status' => 'direncanakan',
                'dibuat_oleh_admin_id' => $admin->id,
            ],
            [
                'nama_kegiatan' => 'Pemeliharaan Saluran Irigasi Sungai Deli',
                'jenis_kegiatan' => 'pemeliharaan',
                'nama_sungai_wilayah' => 'Sungai Deli',
                'lokasi' => 'Kota Medan',
                'kecamatan' => 'Medan Sunggal',
                'kabupaten' => 'Medan',
                'koordinat' => '3.5678000, 98.6789000',
                'tanggal_mulai' => $tomorrow->copy()->addDays(5),
                'tanggal_selesai' => $tomorrow->copy()->addDays(8),
                'deskripsi' => 'Pemeliharaan saluran irigasi Sungai Deli untuk meningkatkan fungsi.',
                'target_selesai' => $tomorrow->copy()->addDays(8),
                'status' => 'direncanakan',
                'dibuat_oleh_admin_id' => $admin->id,
            ],
        ];

        foreach ($kegiatanAkanDatang as $data) {
            Kegiatan::create($data);
        }

        // ============================================================
        // KEGIATAN DITOLAK (1)
        // ============================================================
        Kegiatan::create([
            'nama_kegiatan' => 'Survey Pembangunan Bendung Sungai Besitang',
            'jenis_kegiatan' => 'survey',
            'nama_sungai_wilayah' => 'Sungai Besitang',
            'lokasi' => 'Kabupaten Langkat',
            'kecamatan' => 'Besitang',
            'kabupaten' => 'Langkat',
            'koordinat' => '3.8765000, 98.3456000',
            'tanggal_mulai' => $yesterday->copy()->subDays(3),
            'tanggal_selesai' => $yesterday->copy()->subDays(1),
            'deskripsi' => 'Survey pembangunan bendung Sungai Besitang (ditolak karena anggaran).',
            'target_selesai' => $yesterday->copy()->subDays(1),
            'status' => 'ditolak',
            'dibuat_oleh_admin_id' => $admin->id,
        ]);

        $this->command->info('✅ ' . Kegiatan::count() . ' kegiatan berhasil dibuat!');
    }
}