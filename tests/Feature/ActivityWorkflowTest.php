<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\KegiatanPetugas;
use App\Models\LaporanKegiatan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ActivityWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_activity_workflow(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $pimpinan = User::factory()->create(['role' => 'pimpinan']);
        $petugas = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($admin)->post('/admin/kegiatan', [
            'nama_kegiatan' => 'Survey Integrasi',
            'jenis_kegiatan' => 'survey',
            'nama_sungai_wilayah' => 'Sungai Uji',
            'lokasi' => 'Lokasi Uji',
            'kecamatan' => 'Kecamatan Uji',
            'kabupaten' => 'Kabupaten Uji',
            'koordinat' => '3.5, 98.6',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
            'target_selesai' => now()->toDateString(),
            'deskripsi' => 'Pengujian alur lengkap.',
        ])->assertRedirect();

        $kegiatan = Kegiatan::where('nama_kegiatan', 'Survey Integrasi')->firstOrFail();
        $this->assertSame('direncanakan', $kegiatan->status);
        $this->assertTrue(Notifikasi::where('user_id', $pimpinan->id)->where('tipe', 'izin_mulai')->exists());

        $this->actingAs($pimpinan)
            ->patch("/pimpinan/izin-kegiatan/{$kegiatan->id}/setujui")
            ->assertRedirect();
        $this->assertSame('siap_dikerjakan', $kegiatan->fresh()->status);

        $this->actingAs($admin)->post("/admin/tugas/bagikan/{$kegiatan->id}", [
            'petugas_id' => $petugas->id,
        ])->assertRedirect();
        $tugas = KegiatanPetugas::where('kegiatan_id', $kegiatan->id)->firstOrFail();
        $this->assertSame('menunggu', $tugas->status_terima);

        $this->actingAs($petugas)->patch("/petugas/tugas/{$tugas->id}/terima")->assertRedirect();
        $this->assertSame('diterima', $tugas->fresh()->status_terima);
        $this->assertSame('dalam_proses', $kegiatan->fresh()->status);

        $this->actingAs($petugas)->post("/petugas/laporan/{$tugas->id}", [
            'foto' => UploadedFile::fake()->image('laporan.jpg'),
            'deskripsi_progress' => 'Survey telah dilakukan.',
            'tanggal_laporan' => now()->toDateString(),
        ])->assertRedirect();
        $this->assertSame(1, LaporanKegiatan::where('kegiatan_id', $kegiatan->id)->count());

        $this->actingAs($admin)->patch("/admin/kegiatan/{$kegiatan->id}/selesaikan")->assertRedirect();
        $this->assertSame('selesai', $kegiatan->fresh()->status);

        $this->actingAs($admin)->post("/admin/penilaian/{$tugas->id}", [
            'nilai' => 90,
            'catatan_penilaian' => 'Pekerjaan sangat baik.',
        ])->assertRedirect();
        $this->assertSame(90, $tugas->fresh()->nilai);
        $this->assertTrue(Notifikasi::where('user_id', $petugas->id)->where('tipe', 'penilaian')->exists());
    }

    public function test_survey_accepts_only_one_report(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas']);
        $kegiatan = Kegiatan::create([
            'nama_kegiatan' => 'Survey Tunggal',
            'jenis_kegiatan' => 'survey',
            'nama_sungai_wilayah' => 'Sungai Uji',
            'lokasi' => 'Lokasi',
            'kecamatan' => 'Kecamatan',
            'kabupaten' => 'Kabupaten',
            'koordinat' => '3.5, 98.6',
            'tanggal_mulai' => now(),
            'tanggal_selesai' => now(),
            'target_selesai' => now(),
            'deskripsi' => 'Survey',
            'status' => 'dalam_proses',
            'dibuat_oleh_admin_id' => $admin->id,
        ]);
        $tugas = KegiatanPetugas::create([
            'kegiatan_id' => $kegiatan->id,
            'petugas_id' => $petugas->id,
            'assigned_by_admin_id' => $admin->id,
            'status_terima' => 'diterima',
        ]);
        LaporanKegiatan::create([
            'kegiatan_id' => $kegiatan->id,
            'petugas_id' => $petugas->id,
            'deskripsi_progress' => 'Sudah ada.',
            'tanggal_laporan' => now(),
            'urutan_ke' => 1,
        ]);

        $this->actingAs($petugas)->get("/petugas/laporan/create/{$tugas->id}")
            ->assertRedirect("/petugas/kegiatan/detail/{$kegiatan->id}")
            ->assertSessionHas('warning');
    }
}
