<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanPetugas;
use App\Models\User;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTugasController extends Controller
{
    public function __construct(private readonly NotifikasiService $notifikasi) {}

    public function bagikan(int $kegiatanId): View
    {
        $kegiatan = Kegiatan::with('penugasan')->findOrFail($kegiatanId);
        abort_unless($kegiatan->status === 'siap_dikerjakan' && ! $kegiatan->penugasan, 422);
        $petugas = User::where('role', 'petugas')->orderBy('name')->get();

        return view('admin.tugas-bagikan', compact('kegiatan', 'petugas'));
    }

    public function simpan(Request $request, int $kegiatanId): RedirectResponse
    {
        $kegiatan = Kegiatan::with('penugasan')->findOrFail($kegiatanId);
        abort_unless($kegiatan->status === 'siap_dikerjakan' && ! $kegiatan->penugasan, 422);

        $data = $request->validate([
            'petugas_id' => ['required', 'exists:users,id'],
        ]);
        $petugas = User::where('role', 'petugas')->findOrFail($data['petugas_id']);

        KegiatanPetugas::create([
            'kegiatan_id' => $kegiatan->id,
            'petugas_id' => $petugas->id,
            'assigned_by_admin_id' => $request->user()->id,
            'status_terima' => 'menunggu',
        ]);

        $this->notifikasi->kirim(
            $petugas,
            'Tugas Baru',
            "Anda ditugaskan pada kegiatan {$kegiatan->nama_kegiatan}.",
            'tugas_baru',
            $kegiatan,
        );

        return redirect()->route('admin.kegiatan.detail', $kegiatan)->with('success', 'Tugas berhasil dibagikan.');
    }
}
