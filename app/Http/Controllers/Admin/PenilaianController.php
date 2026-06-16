<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KegiatanPetugas;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function __construct(private readonly NotifikasiService $notifikasi) {}

    public function index(): View
    {
        $belumDinilai = KegiatanPetugas::with('petugas', 'kegiatan')
            ->whereNull('nilai')->whereHas('kegiatan', fn ($q) => $q->where('status', 'selesai'))->get();
        $sudahDinilai = KegiatanPetugas::with('petugas', 'kegiatan')->whereNotNull('nilai')->latest('dinilai_at')->paginate(10);

        return view('admin.penilaian.index', compact('belumDinilai', 'sudahDinilai'));
    }

    public function store(Request $request, int $tugasId): RedirectResponse
    {
        $data = $request->validate(['nilai' => ['required', 'integer', 'between:1,100'], 'catatan_penilaian' => ['nullable', 'string']]);
        $tugas = KegiatanPetugas::with('kegiatan', 'petugas')->whereHas('kegiatan', fn ($q) => $q->where('status', 'selesai'))->findOrFail($tugasId);
        $tugas->update([...$data, 'dinilai_at' => now(), 'dinilai_oleh_admin_id' => $request->user()->id]);
        $this->notifikasi->kirim($tugas->petugas, 'Penilaian Baru', "Anda memperoleh nilai {$data['nilai']} untuk {$tugas->kegiatan->nama_kegiatan}.", 'penilaian', $tugas->kegiatan);

        return back()->with('success', 'Penilaian berhasil disimpan.');
    }
}
