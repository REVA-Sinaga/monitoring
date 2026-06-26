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
    public function __construct(private readonly NotifikasiService $notifikasi)
    {
    }

    /**
     * Form Bagikan Tugas
     */
    public function bagikan($kegiatanId): View
    {
        $kegiatan = Kegiatan::with(['petugasTugas'])->findOrFail($kegiatanId);

        // Ambil petugas yang belum ditugaskan di kegiatan ini
        $petugasTersedia = User::where('role', 'petugas')
            ->whereDoesntHave('petugasTugas', function ($query) use ($kegiatanId) {
                $query->where('kegiatan_id', $kegiatanId);
            })
            ->get();

        return view('admin.bagikan-tugas', compact('kegiatan', 'petugasTersedia'));
    }

    /**
     * Simpan Bagikan Tugas
     */
    public function simpan(Request $request, $kegiatanId): RedirectResponse
    {
        $request->validate([
            'petugas_id' => 'required|exists:users,id',
        ]);

        $kegiatan = Kegiatan::findOrFail($kegiatanId);

        // Cek apakah petugas sudah ditugaskan
        $exists = KegiatanPetugas::where('kegiatan_id', $kegiatanId)
            ->where('petugas_id', $request->petugas_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Petugas sudah ditugaskan pada kegiatan ini.');
        }

        $tugas = KegiatanPetugas::create([
            'kegiatan_id' => $kegiatanId,
            'petugas_id' => $request->petugas_id,
            'assigned_by_admin_id' => auth()->id(),
            'status_terima' => 'menunggu',
        ]);

        // Kirim notifikasi ke petugas
        $this->notifikasi->kirimTugasBaru($tugas);

        return redirect()->route('admin.kegiatan.detail', $kegiatanId)
            ->with('success', 'Tugas berhasil dibagikan!');
    }
}