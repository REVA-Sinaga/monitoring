<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class BladeComponentsTest extends TestCase
{
    public function test_status_and_level_badges_render_all_supported_values(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-badge-status status="direncanakan" />
            <x-badge-status status="siap_dikerjakan" />
            <x-badge-status status="dalam_proses" />
            <x-badge-status status="selesai" />
            <x-badge-status status="ditolak" />
            <x-badge-level level="ringan" />
            <x-badge-level level="sedang" />
            <x-badge-level level="berat" />
            <x-badge-level level="kritis" />
        BLADE);

        $this->assertStringContainsString('Direncanakan', $html);
        $this->assertStringContainsString('Siap Dikerjakan', $html);
        $this->assertStringContainsString('Dalam Proses', $html);
        $this->assertStringContainsString('Selesai', $html);
        $this->assertStringContainsString('Ditolak', $html);
        $this->assertStringContainsString('Ringan', $html);
        $this->assertStringContainsString('Sedang', $html);
        $this->assertStringContainsString('Berat', $html);
        $this->assertStringContainsString('Kritis', $html);
    }

    public function test_stat_card_empty_state_and_confirmation_modal_render(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-stat-card
                icon="bi-list-check"
                judul="Total Kegiatan"
                angka="10"
                warna="#1A3B5C"
                keterangan="Tahun 2026"
            />
            <x-empty-state
                judul="Data kosong"
                pesan="Belum ada data."
                button-text="Tambah Data"
                button-url="/create"
            />
            <x-modal-konfirmasi
                id="hapusData"
                judul="Hapus Data"
                action="/hapus/1"
                method="DELETE"
            />
        BLADE);

        $this->assertStringContainsString('Total Kegiatan', $html);
        $this->assertStringContainsString('Tahun 2026', $html);
        $this->assertStringContainsString('Data kosong', $html);
        $this->assertStringContainsString('Tambah Data', $html);
        $this->assertStringContainsString('id="hapusData"', $html);
        $this->assertStringContainsString('name="_method" value="DELETE"', $html);
    }

    public function test_alert_component_renders_flash_messages_and_validation_errors(): void
    {
        Route::middleware('web')->get('/_test/components/alert', function () {
            return view('components.alert', [
                'errors' => session('errors', new ViewErrorBag),
            ]);
        });

        $errors = (new ViewErrorBag)->put(
            'default',
            new MessageBag(['nama_kegiatan' => ['Nama kegiatan wajib diisi.']]),
        );

        $response = $this
            ->withSession([
                'success' => 'Data berhasil disimpan.',
                'warning' => 'Periksa kembali tanggal kegiatan.',
                'errors' => $errors,
            ])
            ->get('/_test/components/alert');

        $response
            ->assertOk()
            ->assertSee('Data berhasil disimpan.')
            ->assertSee('Periksa kembali tanggal kegiatan.')
            ->assertSee('Nama kegiatan wajib diisi.');
    }
}
