<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\LaporanKegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_statistics_charts_and_latest_data(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin BBWS',
            'role' => 'admin',
        ]);

        $petugasPertama = User::factory()->create([
            'name' => 'Alfin',
            'role' => 'petugas',
        ]);

        $petugasKedua = User::factory()->create([
            'name' => 'Johannes',
            'role' => 'petugas',
        ]);

        $kegiatanSelesai = $this->createKegiatan($admin, [
            'nama_kegiatan' => 'Survey Kondisi Sungai',
            'status' => 'selesai',
            'tanggal_mulai' => now()->startOfYear()->addMonth()->toDateString(),
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ]);

        $kegiatanBerjalan = $this->createKegiatan($admin, [
            'nama_kegiatan' => 'Pemantauan Debit Air',
            'jenis_kegiatan' => 'pemantauan',
            'status' => 'dalam_proses',
            'tanggal_mulai' => now()->startOfYear()->addMonths(2)->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->createKegiatan($admin, [
            'nama_kegiatan' => 'Kegiatan Direncanakan',
            'status' => 'direncanakan',
            'tanggal_mulai' => now()->startOfYear()->addMonths(2)->toDateString(),
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);

        LaporanKegiatan::create([
            'kegiatan_id' => $kegiatanSelesai->id,
            'petugas_id' => $petugasPertama->id,
            'deskripsi_progress' => 'Survey lapangan telah selesai.',
            'tanggal_laporan' => now()->subDay()->toDateString(),
            'urutan_ke' => 1,
        ]);

        LaporanKegiatan::create([
            'kegiatan_id' => $kegiatanBerjalan->id,
            'petugas_id' => $petugasKedua->id,
            'deskripsi_progress' => 'Pemantauan debit hari ini.',
            'tanggal_laporan' => now()->toDateString(),
            'urutan_ke' => 1,
        ]);

        $response = $this
            ->actingAs($admin)
            ->get('/admin/dashboard');

        $response
            ->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertViewHas('statistik', [
                'total_kegiatan' => 3,
                'kegiatan_selesai' => 1,
                'kegiatan_berjalan' => 1,
                'petugas_aktif' => 2,
            ])
            ->assertViewHas('grafikBulanan', fn ($data) => $data->count() === 12
                && $data->sum('jumlah') === 3)
            ->assertViewHas('distribusiStatus', fn ($data) => $data->count() === 5
                && $data->sum('jumlah') === 3)
            ->assertViewHas('kegiatanTerbaru', fn ($data) => $data->count() === 3
                && $data->first()->nama_kegiatan === 'Pemantauan Debit Air')
            ->assertViewHas('laporanTerbaru', fn ($data) => $data->count() === 2
                && $data->first()->petugas->name === 'Johannes')
            ->assertSee('Total Kegiatan')
            ->assertSee('Kegiatan Selesai')
            ->assertSee('Kegiatan Berjalan')
            ->assertSee('Petugas Aktif')
            ->assertSee('monthlyActivityChart')
            ->assertSee('statusDistributionChart')
            ->assertSee('Pemantauan Debit Air')
            ->assertSee('Johannes');
    }

    public function test_admin_dashboard_displays_empty_states_when_no_activity_exists(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this
            ->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Belum ada kegiatan')
            ->assertSee('Belum ada laporan');
    }

    public function test_non_admin_user_cannot_access_admin_dashboard(): void
    {
        $petugas = User::factory()->create([
            'role' => 'petugas',
        ]);

        $this
            ->actingAs($petugas)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createKegiatan(User $admin, array $attributes = []): Kegiatan
    {
        $timestamps = collect($attributes)->only(['created_at', 'updated_at'])->all();
        $attributes = collect($attributes)->except(['created_at', 'updated_at'])->all();

        $kegiatan = Kegiatan::create(array_merge([
            'nama_kegiatan' => 'Kegiatan Lapangan',
            'jenis_kegiatan' => 'survey',
            'nama_sungai_wilayah' => 'Sungai Asahan',
            'lokasi' => 'Titik Pengamatan',
            'kecamatan' => 'Kecamatan Uji',
            'kabupaten' => 'Kabupaten Uji',
            'koordinat' => '3.5952, 98.6722',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
            'deskripsi' => 'Deskripsi kegiatan lapangan.',
            'target_selesai' => now()->toDateString(),
            'status' => 'direncanakan',
            'dibuat_oleh_admin_id' => $admin->id,
        ], $attributes));

        if ($timestamps !== []) {
            $kegiatan->forceFill($timestamps)->saveQuietly();
        }

        return $kegiatan;
    }
}
