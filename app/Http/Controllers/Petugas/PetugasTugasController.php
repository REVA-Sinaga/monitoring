<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanPetugas;
use App\Models\LaporanKegiatan;
use App\Models\Notifikasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PetugasTugasController extends Controller
{
    /**
     * Dashboard Petugas - Hanya menampilkan tugas sendiri
     */
    public function dashboard()
    {
        $petugasId = Auth::id();
        $tahun = now()->year;

        // ========== STATISTIK ==========
        $statistik = [
            'total' => KegiatanPetugas::where('petugas_id', $petugasId)
                ->where('status_terima', 'diterima')
                ->count(),
            'dikerjakan' => KegiatanPetugas::where('petugas_id', $petugasId)
                ->where('status_terima', 'diterima')
                ->whereHas('kegiatan', function ($q) {
                    $q->where('status', 'dalam_proses');
                })
                ->count(),
            'selesai' => KegiatanPetugas::where('petugas_id', $petugasId)
                ->where('status_terima', 'diterima')
                ->whereHas('kegiatan', function ($q) {
                    $q->where('status', 'selesai');
                })
                ->count(),
        ];

        // ========== GRAFIK TUGAS PER BULAN ==========
        $jumlahTugasPerBulan = KegiatanPetugas::where('petugas_id', $petugasId)
            ->where('status_terima', 'diterima')
            ->whereYear('diterima_at', $tahun)
            ->get(['diterima_at'])
            ->countBy(fn ($item) => $item->diterima_at ? $item->diterima_at->month : null);

        $grafikBulanan = collect(range(1, 12))->map(function (int $bulan) use ($jumlahTugasPerBulan) {
            return [
                'label' => Carbon::createFromDate(null, $bulan, 1)->translatedFormat('M'),
                'jumlah' => $jumlahTugasPerBulan->get($bulan, 0),
            ];
        });

        // ========== DISTRIBUSI STATUS TUGAS ==========
        $distribusiStatus = collect([
            'menunggu' => ['label' => 'Menunggu', 'warna' => '#7F8C8D'],
            'diterima' => ['label' => 'Diterima', 'warna' => '#3498DB'],
            'selesai' => ['label' => 'Selesai', 'warna' => '#27AE60'],
        ])->map(function ($config, $status) use ($petugasId) {
            $jumlah = KegiatanPetugas::where('petugas_id', $petugasId)
                ->when($status === 'selesai', function ($q) {
                    return $q->where('status_terima', 'diterima')
                        ->whereHas('kegiatan', function ($sub) {
                            $sub->where('status', 'selesai');
                        });
                })
                ->when($status === 'diterima', function ($q) {
                    return $q->where('status_terima', 'diterima')
                        ->whereHas('kegiatan', function ($sub) {
                            $sub->where('status', '!=', 'selesai');
                        });
                })
                ->when($status === 'menunggu', function ($q) {
                    return $q->where('status_terima', 'menunggu');
                })
                ->count();

            return [
                'status' => $status,
                'label' => $config['label'],
                'jumlah' => $jumlah,
                'warna' => $config['warna'],
            ];
        })->values();

        // ========== TUGAS AKTIF (HANYA MILIK PETUGAS INI) ==========
        $tugasAktif = KegiatanPetugas::where('petugas_id', $petugasId)
            ->where('status_terima', 'diterima')
            ->with('kegiatan')
            ->whereHas('kegiatan', function ($q) {
                $q->where('status', 'dalam_proses');
            })
            ->limit(5)
            ->get();

        // ========== LAPORAN TERBARU (HANYA MILIK PETUGAS INI) ==========
        $laporanTerbaru = LaporanKegiatan::where('petugas_id', $petugasId)
            ->with('kegiatan')
            ->orderBy('tanggal_laporan', 'desc')
            ->limit(5)
            ->get();

        return view('petugas.dashboard', compact(
            'statistik',
            'tahun',
            'grafikBulanan',
            'distribusiStatus',
            'tugasAktif',
            'laporanTerbaru'
        ));
    }

    /**
     * Daftar Tugas - HANYA MILIK PETUGAS INI
     */
    public function tugasIndex(Request $request)
    {
        $petugasId = Auth::id();

        $query = KegiatanPetugas::where('petugas_id', $petugasId)
            ->with('kegiatan');

        if ($request->filled('status')) {
            $statusMap = [
                'menunggu' => 'menunggu',
                'diterima' => 'diterima',
                'ditolak' => 'ditolak',
                'selesai' => 'diterima',
            ];
            $status = $statusMap[$request->status] ?? null;
            if ($status) {
                $query->where('status_terima', $status);
                if ($request->status === 'selesai') {
                    $query->whereHas('kegiatan', function ($q) {
                        $q->where('status', 'selesai');
                    });
                }
            }
        }

        $tugas = $query->orderBy('created_at', 'desc')->paginate(15);

        $statistikTugas = [
            'menunggu' => KegiatanPetugas::where('petugas_id', $petugasId)
                ->where('status_terima', 'menunggu')
                ->count(),
            'diterima' => KegiatanPetugas::where('petugas_id', $petugasId)
                ->where('status_terima', 'diterima')
                ->whereHas('kegiatan', function ($q) {
                    $q->where('status', '!=', 'selesai');
                })
                ->count(),
            'ditolak' => KegiatanPetugas::where('petugas_id', $petugasId)
                ->where('status_terima', 'ditolak')
                ->count(),
            'selesai' => KegiatanPetugas::where('petugas_id', $petugasId)
                ->where('status_terima', 'diterima')
                ->whereHas('kegiatan', function ($q) {
                    $q->where('status', 'selesai');
                })
                ->count(),
        ];

        return view('petugas.tugas-index', compact('tugas', 'statistikTugas'));
    }

    /**
     * Detail Kegiatan - HANYA JIKA PETUGAS TERLIBAT
     */
    public function detailKegiatan($id)
    {
        $petugasId = Auth::id();

        // Cek apakah petugas terlibat di kegiatan ini
        $isAssigned = KegiatanPetugas::where('kegiatan_id', $id)
            ->where('petugas_id', $petugasId)
            ->exists();

        if (!$isAssigned) {
            abort(403, 'Anda tidak memiliki akses ke kegiatan ini.');
        }

        $kegiatan = Kegiatan::with([
            'petugasTugas.petugas',
            'laporans.petugas'
        ])->findOrFail($id);

        return view('petugas.detail-kegiatan', compact('kegiatan'));
    }

    /**
     * Terima Tugas
     */
    public function terima($id)
    {
        $tugas = KegiatanPetugas::where('id', $id)
            ->where('petugas_id', Auth::id())
            ->where('status_terima', 'menunggu')
            ->firstOrFail();

        $tugas->update([
            'status_terima' => 'diterima',
            'diterima_at' => now(),
        ]);

        $kegiatan = $tugas->kegiatan;
        if ($kegiatan->status === 'siap_dikerjakan') {
            $kegiatan->update(['status' => 'dalam_proses']);
        }

        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'kegiatan_id' => $kegiatan->id,
                'judul' => '✅ Tugas Diterima',
                'pesan' => "Petugas " . Auth::user()->name . " telah menerima tugas '{$kegiatan->nama_kegiatan}'.",
                'tipe' => 'tugas_diterima',
                'is_dibaca' => false,
            ]);
        }

        return redirect()->route('petugas.tugas.index')
            ->with('success', 'Tugas berhasil diterima!');
    }

    /**
     * Tolak Tugas
     */
    public function tolak($id)
    {
        $tugas = KegiatanPetugas::where('id', $id)
            ->where('petugas_id', Auth::id())
            ->where('status_terima', 'menunggu')
            ->firstOrFail();

        $tugas->update(['status_terima' => 'ditolak']);

        $kegiatan = $tugas->kegiatan;

        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'kegiatan_id' => $kegiatan->id,
                'judul' => '❌ Tugas Ditolak',
                'pesan' => "Petugas " . Auth::user()->name . " menolak tugas '{$kegiatan->nama_kegiatan}'.",
                'tipe' => 'tugas_ditolak',
                'is_dibaca' => false,
            ]);
        }

        return redirect()->route('petugas.tugas.index')
            ->with('warning', 'Tugas berhasil ditolak.');
    }

    /**
     * Riwayat Laporan - HANYA LAPORAN DARI KEGIATAN YANG MENJADI TUGAS PETUGAS
     */
    public function riwayatLaporan(Request $request)
    {
        $petugasId = Auth::id();

        // Ambil ID kegiatan yang menjadi tugas petugas ini
        $kegiatanIds = KegiatanPetugas::where('petugas_id', $petugasId)
            ->where('status_terima', 'diterima')
            ->pluck('kegiatan_id')
            ->toArray();

        $query = LaporanKegiatan::where('petugas_id', $petugasId)
            ->whereIn('kegiatan_id', $kegiatanIds)
            ->with(['kegiatan', 'petugas'])
            ->orderBy('tanggal_laporan', 'desc')
            ->distinct();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('kegiatan', function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%");
            });
        }

        $laporans = $query->paginate(15);

        return view('petugas.riwayat-laporan', compact('laporans'));
    }

    /**
     * Export Riwayat Laporan PDF - HANYA MILIK PETUGAS INI
     */
    public function exportRiwayatPdf(Request $request)
    {
        $petugasId = Auth::id();
        $petugas = User::find($petugasId);

        // Ambil ID kegiatan yang menjadi tugas petugas ini
        $kegiatanIds = KegiatanPetugas::where('petugas_id', $petugasId)
            ->where('status_terima', 'diterima')
            ->pluck('kegiatan_id')
            ->toArray();

        $query = LaporanKegiatan::where('petugas_id', $petugasId)
            ->whereIn('kegiatan_id', $kegiatanIds)
            ->with('kegiatan');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('kegiatan', function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%");
            });
        }

        $laporans = $query->orderBy('tanggal_laporan', 'desc')->get();

        $pdf = Pdf::loadView('petugas.pdf-riwayat', compact('laporans', 'petugas'));
        return $pdf->download("riwayat_laporan_{$petugas->name}.pdf");
    }

    // ============================================================
    // ✅ TAMBAHAN: METHOD UNTUK LAPORAN DARURAT
    // ============================================================

    /**
     * Simpan laporan darurat
     */
    public function simpanDarurat(Request $request, $tugasId)
    {
        $request->validate([
            'deskripsi_progress' => 'required|string',
            'foto_path' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $tugas = KegiatanPetugas::where('id', $tugasId)
            ->where('petugas_id', Auth::id())
            ->where('status_terima', 'diterima')
            ->firstOrFail();

        $data = [
            'kegiatan_id' => $tugas->kegiatan_id,
            'petugas_id' => Auth::id(),
            'deskripsi_progress' => $request->deskripsi_progress,
            'is_darurat' => true,
            'tanggal_laporan' => now(),
        ];

        if ($request->hasFile('foto_path')) {
            $file = $request->file('foto_path');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('laporan', $filename, 'public');
            $data['foto_path'] = $path;
        }

        $laporan = LaporanKegiatan::create($data);

        // Kirim notifikasi darurat
        $this->kirimNotifikasiDarurat($tugas->kegiatan_id, $request->deskripsi_progress);

        return redirect()
            ->route('petugas.laporan.riwayat')
            ->with('success', '⚠️ Laporan DARURAT berhasil dikirim!');
    }

    /**
     * Kirim notifikasi darurat ke Admin dan Pimpinan
     */
    private function kirimNotifikasiDarurat($kegiatanId, $deskripsi)
    {
        $user = Auth::user();
        $pesan = "🚨 Petugas {$user->name} melaporkan kejadian darurat: {$deskripsi}";

        // Kirim ke semua Admin
        $adminIds = User::where('role', 'admin')->pluck('id');
        foreach ($adminIds as $adminId) {
            Notifikasi::create([
                'user_id' => $adminId,
                'kegiatan_id' => $kegiatanId,
                'judul' => '🚨 DARURAT: Laporan dari ' . $user->name,
                'pesan' => $pesan,
                'tipe' => 'kejadian_darurat',
                'is_dibaca' => false,
            ]);
        }

        // Kirim ke semua Pimpinan
        $pimpinanIds = User::where('role', 'pimpinan')->pluck('id');
        foreach ($pimpinanIds as $pimpinanId) {
            Notifikasi::create([
                'user_id' => $pimpinanId,
                'kegiatan_id' => $kegiatanId,
                'judul' => '🚨 DARURAT: Laporan dari ' . $user->name,
                'pesan' => $pesan,
                'tipe' => 'kejadian_darurat',
                'is_dibaca' => false,
            ]);
        }
    }
}