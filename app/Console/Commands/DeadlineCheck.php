<?php

namespace App\Console\Commands;

use App\Models\Kegiatan;
use App\Services\NotifikasiService;
use Illuminate\Console\Command;

class DeadlineCheck extends Command
{
    protected $signature = 'deadline:check';

    protected $description = 'Mengirim notifikasi kegiatan yang mendekati atau melewati deadline';

    public function handle(NotifikasiService $notifikasi): int
    {
        Kegiatan::whereNotIn('status', ['selesai', 'ditolak'])
            ->whereDate('target_selesai', '<=', now()->addDays(3))
            ->get()
            ->each(function (Kegiatan $kegiatan) use ($notifikasi) {
                $terlambat = $kegiatan->target_selesai->isPast();
                $pesan = $terlambat
                    ? "Kegiatan {$kegiatan->nama_kegiatan} telah melewati deadline."
                    : "Kegiatan {$kegiatan->nama_kegiatan} mendekati deadline {$kegiatan->target_selesai->translatedFormat('d F Y')}.";
                $notifikasi->kirimKeRole('admin', $terlambat ? 'Deadline Terlewati' : 'Deadline Mendekat', $pesan, 'deadline', $kegiatan);
            });

        $this->info('Pemeriksaan deadline selesai.');

        return self::SUCCESS;
    }
}
