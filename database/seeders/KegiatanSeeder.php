<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Database\Seeder;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $items = [
            ['Survey Kondisi Tanggul Sungai Asahan', 'survey', 1, 'direncanakan'],
            ['Pemeliharaan Pintu Air Sungai Silau', 'pemeliharaan', 5, 'direncanakan'],
            ['Pemantauan Debit Air Sungai Barumun', 'pemantauan', 7, 'direncanakan'],
            ['Survey Drainase Sungai Simpangkanan', 'survey', 1, 'siap_dikerjakan'],
            ['Pemeliharaan Tanggul Sungai Tanggul', 'pemeliharaan', 7, 'siap_dikerjakan'],
            ['Pemantauan Aek Natas', 'pemantauan', 10, 'dalam_proses'],
            ['Survey Bale', 'survey', 1, 'dalam_proses'],
        ];
        foreach ($items as $i => [$nama, $jenis, $durasi, $status]) {
            $mulai = now()->startOfMonth()->addDays($i);
            Kegiatan::updateOrCreate(['nama_kegiatan' => $nama], [
                'jenis_kegiatan' => $jenis,
                'nama_sungai_wilayah' => str($nama)->afterLast('Sungai ')->toString() ?: $nama,
                'lokasi' => 'Wilayah Sumatera Utara',
                'kecamatan' => 'Kecamatan Contoh',
                'kabupaten' => 'Kabupaten Contoh',
                'koordinat' => '3.5952, 98.6722',
                'tanggal_mulai' => $mulai,
                'tanggal_selesai' => $mulai->copy()->addDays($durasi - 1),
                'target_selesai' => $mulai->copy()->addDays($durasi - 1),
                'deskripsi' => "Pelaksanaan {$nama}.",
                'status' => $status,
                'approved_by_pimpinan_at' => $status !== 'direncanakan' ? now() : null,
                'dibuat_oleh_admin_id' => $admin->id,
            ]);
        }
    }
}
