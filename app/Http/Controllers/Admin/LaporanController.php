<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanPetugas;
use App\Models\LaporanKegiatan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function laporanBulanan(Request $request): View
    {
        $data = $this->bulananData($request);

        return view($this->viewPrefix($request).'.laporan.bulanan', $data);
    }

    public function exportBulananPdf(Request $request): Response
    {
        return Pdf::loadView('pdf.laporan-bulanan', $this->bulananData($request))->download('laporan-bulanan.pdf');
    }

    public function laporanTahunan(Request $request): View
    {
        $data = $this->tahunanData($request);

        return view($this->viewPrefix($request).'.laporan.tahunan', $data);
    }

    public function exportTahunanPdf(Request $request): Response
    {
        return Pdf::loadView('pdf.laporan-tahunan', $this->tahunanData($request))->download('laporan-tahunan.pdf');
    }

    public function laporanPerPetugas(Request $request): View
    {
        $data = $this->perPetugasData($request);

        return view($this->viewPrefix($request).'.laporan.per-petugas', $data);
    }

    public function exportPerPetugasPdf(Request $request): Response
    {
        return Pdf::loadView('pdf.laporan-per-petugas', $this->perPetugasData($request))->download('laporan-per-petugas.pdf');
    }

    private function bulananData(Request $request): array
    {
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = (int) $request->input('bulan', now()->month);
        $laporan = LaporanKegiatan::with('petugas', 'kegiatan')
            ->whereYear('tanggal_laporan', $tahun)->whereMonth('tanggal_laporan', $bulan)
            ->latest('tanggal_laporan')->paginate(15)->withQueryString();

        return compact('tahun', 'bulan', 'laporan') + ['statistik' => [
            'total_laporan' => $laporan->total(),
            'aktif' => Kegiatan::where('status', 'dalam_proses')->count(),
            'selesai' => Kegiatan::where('status', 'selesai')->whereYear('updated_at', $tahun)->whereMonth('updated_at', $bulan)->count(),
        ]];
    }

    private function tahunanData(Request $request): array
    {
        $tahun = (int) $request->input('tahun', now()->year);
        $laporanCounts = LaporanKegiatan::whereYear('tanggal_laporan', $tahun)->get()->countBy(fn ($item) => $item->tanggal_laporan->month);
        $selesaiCounts = Kegiatan::where('status', 'selesai')->whereYear('updated_at', $tahun)->get()->countBy(fn ($item) => $item->updated_at->month);
        $rekapBulanan = collect(range(1, 12))->map(fn ($bulan) => [
            'bulan' => Carbon::create(null, $bulan)->translatedFormat('F'),
            'laporan' => $laporanCounts->get($bulan, 0),
            'selesai' => $selesaiCounts->get($bulan, 0),
        ]);
        $rekapJenis = Kegiatan::whereYear('tanggal_mulai', $tahun)->selectRaw('jenis_kegiatan, COUNT(*) jumlah')->groupBy('jenis_kegiatan')->pluck('jumlah', 'jenis_kegiatan');
        $rekapStatus = Kegiatan::whereYear('tanggal_mulai', $tahun)->selectRaw('status, COUNT(*) jumlah')->groupBy('status')->pluck('jumlah', 'status');

        return compact('tahun', 'rekapBulanan', 'rekapJenis', 'rekapStatus');
    }

    private function perPetugasData(Request $request): array
    {
        $tahun = (int) $request->input('tahun', now()->year);
        $petugasList = User::where('role', 'petugas')->orderBy('name')->get();
        $petugas = $request->petugas_id ? User::where('role', 'petugas')->find($request->petugas_id) : null;
        $laporan = LaporanKegiatan::with('kegiatan.penugasan')
            ->when($petugas, fn ($q) => $q->where('petugas_id', $petugas->id))
            ->whereYear('tanggal_laporan', $tahun)->latest('tanggal_laporan')->get();
        $info = $petugas ? [
            'total_tugas' => KegiatanPetugas::where('petugas_id', $petugas->id)->count(),
            'total_selesai' => KegiatanPetugas::where('petugas_id', $petugas->id)->whereHas('kegiatan', fn ($q) => $q->where('status', 'selesai'))->count(),
            'rata_rata' => KegiatanPetugas::where('petugas_id', $petugas->id)->avg('nilai'),
        ] : null;

        return compact('tahun', 'petugasList', 'petugas', 'laporan', 'info');
    }

    private function viewPrefix(Request $request): string
    {
        return $request->user()->role === 'pimpinan' ? 'pimpinan' : 'admin';
    }
}
