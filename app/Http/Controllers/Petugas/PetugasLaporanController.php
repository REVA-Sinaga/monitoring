<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\KegiatanPetugas;
use App\Models\KejadianDarurat;
use App\Models\LaporanKegiatan;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PetugasLaporanController extends Controller
{
    public function __construct(private readonly NotifikasiService $notifikasi) {}

    public function create(Request $request, int $tugasId): View|RedirectResponse
    {
        $tugas = KegiatanPetugas::with('kegiatan')->where('petugas_id', $request->user()->id)
            ->where('status_terima', 'diterima')->findOrFail($tugasId);
        abort_unless($tugas->kegiatan->status === 'dalam_proses', 422);

        if ($tugas->kegiatan->jenis_kegiatan === 'survey'
            && LaporanKegiatan::where('kegiatan_id', $tugas->kegiatan_id)->exists()) {
            return redirect()->route('petugas.kegiatan.detail', $tugas->kegiatan_id)
                ->with('warning', 'Laporan sudah dibuat untuk kegiatan survey ini.');
        }

        return view('petugas.laporan-create', compact('tugas'));
    }

    public function store(Request $request, int $tugasId): RedirectResponse
    {
        $tugas = KegiatanPetugas::with('kegiatan')->where('petugas_id', $request->user()->id)
            ->where('status_terima', 'diterima')->findOrFail($tugasId);
        abort_unless($tugas->kegiatan->status === 'dalam_proses', 422);

        if ($tugas->kegiatan->jenis_kegiatan === 'survey'
            && LaporanKegiatan::where('kegiatan_id', $tugas->kegiatan_id)->exists()) {
            return back()->with('warning', 'Laporan sudah dibuat.');
        }

        $data = $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'deskripsi_progress' => ['required', 'string'],
            'tanggal_laporan' => ['required', 'date'],
            'ada_darurat' => ['nullable', 'boolean'],
            'judul_darurat' => ['required_if:ada_darurat,1', 'nullable', 'string', 'max:255'],
            'deskripsi_darurat' => ['required_if:ada_darurat,1', 'nullable', 'string'],
            'level_darurat' => ['required_if:ada_darurat,1', 'nullable', 'in:ringan,sedang,berat,kritis'],
            'foto_darurat' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'koordinat_darurat' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($request, $tugas, $data) {
            $fotoPath = $request->file('foto')->store('laporan_foto', 'public');
            $urutan = LaporanKegiatan::where('kegiatan_id', $tugas->kegiatan_id)->max('urutan_ke') + 1;
            LaporanKegiatan::create([
                'kegiatan_id' => $tugas->kegiatan_id,
                'petugas_id' => $request->user()->id,
                'foto_path' => $fotoPath,
                'deskripsi_progress' => $data['deskripsi_progress'],
                'tanggal_laporan' => $data['tanggal_laporan'],
                'urutan_ke' => $urutan,
            ]);

            $this->notifikasi->kirimKeRole('admin', 'Laporan Masuk', "Laporan baru untuk {$tugas->kegiatan->nama_kegiatan}.", 'laporan_masuk', $tugas->kegiatan);

            if ($request->boolean('ada_darurat')) {
                $darurat = KejadianDarurat::create([
                    'kegiatan_id' => $tugas->kegiatan_id,
                    'petugas_id' => $request->user()->id,
                    'judul' => $data['judul_darurat'],
                    'deskripsi' => $data['deskripsi_darurat'],
                    'level' => $data['level_darurat'],
                    'foto_path' => $request->file('foto_darurat')?->store('darurat_foto', 'public'),
                    'lokasi_koordinat' => $data['koordinat_darurat'] ?? null,
                ]);
                $this->notifikasi->kirimKeRole('admin', 'Kejadian Darurat', "{$darurat->judul} ({$darurat->level}).", 'kejadian_darurat', $tugas->kegiatan);
                if (in_array($darurat->level, ['berat', 'kritis'], true)) {
                    $this->notifikasi->kirimKeRole('pimpinan', 'Kejadian Darurat', "{$darurat->judul} ({$darurat->level}).", 'kejadian_darurat', $tugas->kegiatan);
                }
            }
        });

        return redirect()->route('petugas.kegiatan.detail', $tugas->kegiatan_id)->with('success', 'Laporan berhasil disimpan.');
    }

    public function edit(Request $request, int $id): View
    {
        $laporan = LaporanKegiatan::with('kegiatan')->where('petugas_id', $request->user()->id)->findOrFail($id);
        abort_if($laporan->kegiatan->status === 'selesai', 403);

        return view('petugas.laporan-edit', compact('laporan'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $laporan = LaporanKegiatan::with('kegiatan')->where('petugas_id', $request->user()->id)->findOrFail($id);
        abort_if($laporan->kegiatan->status === 'selesai', 403);
        $data = $request->validate([
            'deskripsi_progress' => ['required', 'string'],
            'tanggal_laporan' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'hapus_foto' => ['nullable', 'boolean'],
        ]);

        $fotoPath = $laporan->foto_path;
        if ($request->boolean('hapus_foto') || $request->hasFile('foto')) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = null;
        }
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan_foto', 'public');
        }
        $laporan->update([
            'deskripsi_progress' => $data['deskripsi_progress'],
            'tanggal_laporan' => $data['tanggal_laporan'],
            'foto_path' => $fotoPath,
        ]);

        return redirect()->route('petugas.kegiatan.detail', $laporan->kegiatan_id)->with('success', 'Laporan diperbarui.');
    }
}
