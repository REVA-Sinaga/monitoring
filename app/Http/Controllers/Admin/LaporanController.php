<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanPetugas;
use App\Models\LaporanKegiatan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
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

        return view('admin.laporan-bulanan', compact(
            'kegiatans',
            'laporans',
            'tahun',
            'bulan',
            'tahunList',
            'namaBulan'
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

        $pdf = Pdf::loadView('admin.pdf-bulanan', compact('kegiatans', 'tahun', 'bulan', 'namaBulan'));
        return $pdf->download("laporan_bulanan_{$tahun}_{$bulan}.pdf");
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

        return view('admin.laporan-tahunan', compact(
            'rekapBulanan',
            'rekapJenis',
            'rekapStatus',
            'tahun',
            'tahunList'
        ));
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

    $pdf = Pdf::loadView('admin.pdf-tahunan', compact('rekapBulanan', 'tahun'));
    return $pdf->download("laporan_tahunan_{$tahun}.pdf");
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

        if ($tahunList->isEmpty()) {
            $tahunList = collect([date('Y')]);
        }

        return view('admin.laporan-per-petugas', compact(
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

        $pdf = Pdf::loadView('admin.pdf-per-petugas', compact('petugas', 'laporans', 'tahun'));
        return $pdf->download("laporan_petugas_{$petugas->name}_{$tahun}.pdf");
    }
}