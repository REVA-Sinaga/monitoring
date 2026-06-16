<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\KegiatanPetugas;
use App\Models\LaporanKegiatan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationPagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_pages_render(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kegiatan = Kegiatan::firstOrFail();
        $siap = Kegiatan::where('status', 'siap_dikerjakan')->whereDoesntHave('penugasan')->first();

        $urls = [
            '/admin/dashboard',
            '/admin/semua-kegiatan',
            '/admin/kegiatan/create',
            "/admin/kegiatan/detail/{$kegiatan->id}",
            '/admin/users',
            '/admin/users/create',
            '/admin/laporan/bulanan',
            '/admin/laporan/tahunan',
            '/admin/laporan/per-petugas',
            '/admin/galeri',
            '/admin/penilaian',
            '/admin/kejadian-darurat',
            '/admin/notifikasi',
            '/admin/profil',
        ];

        if ($siap) {
            $urls[] = "/admin/tugas/bagikan/{$siap->id}";
        }

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_pimpinan_pages_render(): void
    {
        $pimpinan = User::where('role', 'pimpinan')->firstOrFail();
        $kegiatan = Kegiatan::firstOrFail();

        foreach ([
            '/pimpinan/dashboard',
            '/pimpinan/izin-kegiatan',
            '/pimpinan/monitoring',
            "/pimpinan/kegiatan/detail/{$kegiatan->id}",
            '/pimpinan/laporan/bulanan',
            '/pimpinan/laporan/tahunan',
            '/pimpinan/laporan/per-petugas',
            '/pimpinan/galeri',
            '/pimpinan/kejadian-darurat',
            '/pimpinan/penilaian',
            '/pimpinan/notifikasi',
            '/pimpinan/profil',
        ] as $url) {
            $this->actingAs($pimpinan)->get($url)->assertOk();
        }
    }

    public function test_petugas_pages_render(): void
    {
        $petugas = User::where('email', 'alfin@bbws.com')->firstOrFail();
        $tugas = KegiatanPetugas::where('petugas_id', $petugas->id)->where('status_terima', 'diterima')->firstOrFail();
        $laporan = LaporanKegiatan::where('petugas_id', $petugas->id)->firstOrFail();

        foreach ([
            '/petugas/dashboard',
            '/petugas/tugas',
            "/petugas/kegiatan/detail/{$tugas->kegiatan_id}",
            "/petugas/laporan/create/{$tugas->id}",
            "/petugas/laporan/edit/{$laporan->id}",
            '/petugas/laporan/riwayat',
            '/petugas/penilaian',
            '/petugas/galeri',
            '/petugas/notifikasi',
            '/petugas/profil',
        ] as $url) {
            $this->actingAs($petugas)->get($url)->assertSuccessful();
        }
    }

    public function test_notification_json_pdf_and_deadline_command_work(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->getJson('/notifikasi/unread')
            ->assertOk()
            ->assertJsonStructure(['count', 'items']);

        $this->actingAs($admin)->get('/admin/laporan/tahunan/pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->artisan('deadline:check')->assertSuccessful();
    }
}
