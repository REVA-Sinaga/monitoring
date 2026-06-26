<?php

namespace App\Http\Controllers\Pimpinan;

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

class PimpinanKegiatanController extends Controller
{
    /**
     * Dashboard Pimpinan
     */
public function dashboard()
{
    $tahun = now()->year;

    // ========== STATISTIK ==========
    $statistik = [
        'total_kegiatan' => Kegiatan::count(),
        'kegiatan_selesai' => Kegiatan::where('status', 'selesai')->count(),
        'kegiatan_berjalan' => Kegiatan::where('status', 'dalam_proses')->count(),
        'menunggu_izin' => Kegiatan::where('status', 'direncanakan')->count(),
    ];

    // ========== GRAFIK KEGIATAN PER BULAN ==========
    $jumlahKegiatanPerBulan = Kegiatan::query()
        ->whereYear('tanggal_mulai', $tahun)
        ->get(['tanggal_mulai'])
        ->countBy(fn (Kegiatan $kegiatan) => $kegiatan->tanggal_mulai->month);

    $grafikBulanan = collect(range(1, 12))->map(function (int $bulan) use ($jumlahKegiatanPerBulan) {
        return [
            'label' => Carbon::createFromDate(null, $bulan, 1)->translatedFormat('M'),
            'jumlah' => $jumlahKegiatanPerBulan->get($bulan, 0),
        ];
    });

    // ========== DISTRIBUSI STATUS ==========
    $statusConfig = collect([
        'direncanakan' => 'Direncanakan',
        'siap_dikerjakan' => 'Siap Dikerjakan',
        'dalam_proses' => 'Dalam Proses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ]);

    $jumlahPerStatus = Kegiatan::query()
        ->selectRaw('status, COUNT(*) as jumlah')
        ->groupBy('status')
        ->pluck('jumlah', 'status');

    $distribusiStatus = $statusConfig->map(function (string $label, string $status) use ($jumlahPerStatus) {
        return [
            'status' => $status,
            'label' => $label,
            'jumlah' => (int) $jumlahPerStatus->get($status, 0),
        ];
    })->values();

// ========== KEGIATAN TERBARU ==========
$kegiatanTerbaru = Kegiatan::query()
    ->with(['pembuat', 'petugasTugas.petugas', 'laporans'])
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();

    // ========== LAPORAN TERBARU ==========
    $laporanTerbaru = LaporanKegiatan::query()
        ->with([
            'petugas:id,name',
            'kegiatan:id,nama_kegiatan',
        ])
        ->latest('tanggal_laporan')
        ->latest('id')
        ->limit(5)
        ->get();

    return view('pimpinan.dashboard', compact(
        'tahun',
        'statistik',
        'grafikBulanan',
        'distribusiStatus',
        'kegiatanTerbaru',
        'laporanTerbaru'
    ));
}

/**
 * Izin Kegiatan - Daftar kegiatan menunggu persetujuan
 */
public function izinKegiatan()
{
    $kegiatans = Kegiatan::where('status', 'direncanakan')
        ->with('pembuat') // ← Pastikan relasi pembuat di-load
        ->orderBy('created_at', 'desc')
        ->paginate(15);

    return view('pimpinan.izin-kegiatan', compact('kegiatans'));
}

    /**
     * Setujui Kegiatan
     */
    public function approve($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        if ($kegiatan->status !== 'direncanakan') {
            return redirect()->back()->with('error', 'Kegiatan sudah diproses.');
        }

        $kegiatan->update([
            'status' => 'siap_dikerjakan',
            'approved_by_pimpinan_at' => now(),
        ]);

        // Notifikasi ke Admin
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'kegiatan_id' => $kegiatan->id,
                'judul' => '✅ Kegiatan Disetujui',
                'pesan' => "Kegiatan '{$kegiatan->nama_kegiatan}' telah disetujui oleh Pimpinan.",
                'tipe' => 'izin_mulai',
                'is_dibaca' => false,
            ]);
        }

        return redirect()->route('pimpinan.izin-kegiatan')
            ->with('success', 'Kegiatan berhasil disetujui!');
    }

    /**
     * Tolak Kegiatan
     */
    public function reject($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        if ($kegiatan->status !== 'direncanakan') {
            return redirect()->back()->with('error', 'Kegiatan sudah diproses.');
        }

        $kegiatan->update(['status' => 'ditolak']);

        // Notifikasi ke Admin
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'kegiatan_id' => $kegiatan->id,
                'judul' => '❌ Kegiatan Ditolak',
                'pesan' => "Kegiatan '{$kegiatan->nama_kegiatan}' ditolak oleh Pimpinan.",
                'tipe' => 'izin_mulai',
                'is_dibaca' => false,
            ]);
        }

        return redirect()->route('pimpinan.izin-kegiatan')
            ->with('warning', 'Kegiatan berhasil ditolak.');
    }

/**
/**
 * Monitoring Real-time
 */
public function monitoring(Request $request)
{
    $query = Kegiatan::with(['pembuat', 'petugasTugas.petugas', 'laporans'])
        ->orderBy('created_at', 'desc');

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('jenis')) {
        $query->where('jenis_kegiatan', $request->jenis);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nama_kegiatan', 'like', "%{$search}%")
                ->orWhere('lokasi', 'like', "%{$search}%");
        });
    }

    $kegiatans = $query->paginate(15);

    // Data untuk filter
    $statusList = Kegiatan::select('status')->distinct()->pluck('status');
    $jenisList = Kegiatan::select('jenis_kegiatan')->distinct()->pluck('jenis_kegiatan');

    return view('pimpinan.monitoring', compact('kegiatans', 'statusList', 'jenisList'));
}
/**
 * Detail Kegiatan
 */
public function detailKegiatan($id)
{
    $kegiatan = Kegiatan::with([
        'pembuat',
        'petugasTugas.petugas',
        'laporans.petugas'
    ])->findOrFail($id);

    return view('pimpinan.detail-kegiatan', compact('kegiatan'));
}
    // ============================================================
    // LAPORAN
    // ============================================================

/**
 * Laporan Bulanan
 */
public function laporanBulanan(Request $request)
{
    $tahun = $request->tahun ?? date('Y');
    $bulan = $request->bulan ?? date('m');

    $kegiatans = Kegiatan::whereYear('tanggal_mulai', $tahun)
        ->whereMonth('tanggal_mulai', $bulan)
        ->with('pembuat', 'petugasTugas.petugas', 'laporans')
        ->get();

    $laporans = LaporanKegiatan::whereYear('tanggal_laporan', $tahun)
        ->whereMonth('tanggal_laporan', $bulan)
        ->with('kegiatan', 'petugas')
        ->get();

    $tahunList = Kegiatan::selectRaw('YEAR(tanggal_mulai) as tahun')
        ->distinct()
        ->orderBy('tahun', 'desc')
        ->pluck('tahun');

    $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');

    return view('pimpinan.laporan-bulanan', compact(
        'kegiatans',
        'laporans',
        'tahun',
        'bulan',
        'tahunList',
        'namaBulan'
    ));
}

/**
 * Laporan Tahunan
 */
public function laporanTahunan(Request $request)
{
    $tahun = $request->tahun ?? date('Y');

    $rekapBulanan = [];
    for ($bulan = 1; $bulan <= 12; $bulan++) {
        $rekapBulanan[] = [
            'bulan' => Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F'),
            'total_kegiatan' => Kegiatan::whereYear('tanggal_mulai', $tahun)
                ->whereMonth('tanggal_mulai', $bulan)
                ->count(),
            'kegiatan_selesai' => Kegiatan::whereYear('tanggal_mulai', $tahun)
                ->whereMonth('tanggal_mulai', $bulan)
                ->where('status', 'selesai')
                ->count(),
            'total_laporan' => LaporanKegiatan::whereYear('tanggal_laporan', $tahun)
                ->whereMonth('tanggal_laporan', $bulan)
                ->count()
        ];
    }

    $rekapJenis = [
        'survey' => Kegiatan::whereYear('tanggal_mulai', $tahun)->where('jenis_kegiatan', 'survey')->count(),
        'pemantauan' => Kegiatan::whereYear('tanggal_mulai', $tahun)->where('jenis_kegiatan', 'pemantauan')->count(),
        'pemeliharaan' => Kegiatan::whereYear('tanggal_mulai', $tahun)->where('jenis_kegiatan', 'pemeliharaan')->count(),
    ];

    $rekapStatus = [
        'direncanakan' => Kegiatan::whereYear('tanggal_mulai', $tahun)->where('status', 'direncanakan')->count(),
        'siap_dikerjakan' => Kegiatan::whereYear('tanggal_mulai', $tahun)->where('status', 'siap_dikerjakan')->count(),
        'dalam_proses' => Kegiatan::whereYear('tanggal_mulai', $tahun)->where('status', 'dalam_proses')->count(),
        'selesai' => Kegiatan::whereYear('tanggal_mulai', $tahun)->where('status', 'selesai')->count(),
        'ditolak' => Kegiatan::whereYear('tanggal_mulai', $tahun)->where('status', 'ditolak')->count(),
    ];

    $tahunList = Kegiatan::selectRaw('YEAR(tanggal_mulai) as tahun')
        ->distinct()
        ->orderBy('tahun', 'desc')
        ->pluck('tahun');

    return view('pimpinan.laporan-tahunan', compact(
        'rekapBulanan',
        'rekapJenis',
        'rekapStatus',
        'tahun',
        'tahunList'
    ));
}

/**
 * Laporan Per Petugas
 */
public function laporanPerPetugas(Request $request)
{
    $petugasId = $request->petugas_id;
    $tahun = $request->tahun ?? date('Y');

    $petugasList = User::where('role', 'petugas')->orderBy('name')->get();

    $laporans = collect();
    $selectedPetugas = null;
    $totalLaporan = 0;
    $kegiatanDikerjakan = 0;

    if ($petugasId) {
        $selectedPetugas = User::find($petugasId);
        $laporans = LaporanKegiatan::where('petugas_id', $petugasId)
            ->whereYear('tanggal_laporan', $tahun)
            ->with('kegiatan')
            ->orderBy('tanggal_laporan', 'desc')
            ->get();

        $totalLaporan = $laporans->count();
        $kegiatanDikerjakan = KegiatanPetugas::where('petugas_id', $petugasId)
            ->where('status_terima', 'diterima')
            ->count();
    }

    $tahunList = LaporanKegiatan::selectRaw('YEAR(tanggal_laporan) as tahun')
        ->distinct()
        ->orderBy('tahun', 'desc')
        ->pluck('tahun');

    // Jika tidak ada data, tambahkan tahun sekarang
    if ($tahunList->isEmpty()) {
        $tahunList = collect([date('Y')]);
    }

    return view('pimpinan.laporan-per-petugas', compact(
        'petugasList',
        'laporans',
        'selectedPetugas',
        'totalLaporan',
        'kegiatanDikerjakan',
        'tahun',
        'tahunList'
    ));
}
/**
 * Export Laporan Bulanan PDF
 */
public function exportBulananPdf(Request $request)
{
    $tahun = $request->tahun ?? date('Y');
    $bulan = $request->bulan ?? date('m');

    $kegiatans = Kegiatan::whereYear('tanggal_mulai', $tahun)
        ->whereMonth('tanggal_mulai', $bulan)
        ->with('pembuat', 'petugasTugas.petugas', 'laporans')
        ->get();

    $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');

    $pdf = Pdf::loadView('pimpinan.pdf-bulanan', compact('kegiatans', 'tahun', 'bulan', 'namaBulan'));
    return $pdf->download("laporan_bulanan_{$tahun}_{$bulan}.pdf");
}

/**
 * Export Laporan Tahunan PDF
 */
public function exportTahunanPdf(Request $request)
{
    $tahun = $request->tahun ?? date('Y');

    $rekapBulanan = [];
    for ($bulan = 1; $bulan <= 12; $bulan++) {
        $rekapBulanan[] = [
            'bulan' => Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F'),
            'total_kegiatan' => Kegiatan::whereYear('tanggal_mulai', $tahun)
                ->whereMonth('tanggal_mulai', $bulan)
                ->count(),
            'kegiatan_selesai' => Kegiatan::whereYear('tanggal_mulai', $tahun)
                ->whereMonth('tanggal_mulai', $bulan)
                ->where('status', 'selesai')
                ->count(),
            'total_laporan' => LaporanKegiatan::whereYear('tanggal_laporan', $tahun)
                ->whereMonth('tanggal_laporan', $bulan)
                ->count()
        ];
    }

    $pdf = Pdf::loadView('pimpinan.pdf-tahunan', compact('rekapBulanan', 'tahun'));
    return $pdf->download("laporan_tahunan_{$tahun}.pdf");
}

/**
 * Export Laporan Per Petugas PDF
 */
public function exportPerPetugasPdf(Request $request)
{
    $petugasId = $request->petugas_id;
    $tahun = $request->tahun ?? date('Y');

    $petugas = User::find($petugasId);
    $laporans = LaporanKegiatan::where('petugas_id', $petugasId)
        ->whereYear('tanggal_laporan', $tahun)
        ->with('kegiatan')
        ->orderBy('tanggal_laporan', 'desc')
        ->get();

    $pdf = Pdf::loadView('pimpinan.pdf-per-petugas', compact('petugas', 'laporans', 'tahun'));
    return $pdf->download("laporan_petugas_{$petugas->name}_{$tahun}.pdf");
}
}