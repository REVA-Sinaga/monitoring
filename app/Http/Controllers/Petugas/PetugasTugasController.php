<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\KegiatanPetugas;
use App\Models\LaporanKegiatan;
use App\Services\NotifikasiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PetugasTugasController extends Controller
{
    public function __construct(private readonly NotifikasiService $notifikasi) {}

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $statistik = [
            'diterima' => KegiatanPetugas::where('petugas_id', $user->id)->where('status_terima', 'diterima')->count(),
            'dikerjakan' => KegiatanPetugas::where('petugas_id', $user->id)->whereHas('kegiatan', fn ($q) => $q->where('status', 'dalam_proses'))->count(),
            'selesai' => KegiatanPetugas::where('petugas_id', $user->id)->whereHas('kegiatan', fn ($q) => $q->where('status', 'selesai'))->count(),
        ];
        $tugasAktif = KegiatanPetugas::with('kegiatan')->where('petugas_id', $user->id)
            ->whereHas('kegiatan', fn ($q) => $q->where('status', 'dalam_proses'))
            ->get();
        $laporanTerbaru = LaporanKegiatan::with('kegiatan')->where('petugas_id', $user->id)->latest('tanggal_laporan')->limit(5)->get();

        return view('petugas.dashboard', compact('statistik', 'tugasAktif', 'laporanTerbaru'));
    }

    public function tugasIndex(Request $request): View
    {
        $tugas = KegiatanPetugas::with('kegiatan')->where('petugas_id', $request->user()->id)->latest()->paginate(10);

        return view('petugas.tugas-index', compact('tugas'));
    }

    public function terima(Request $request, int $id): RedirectResponse
    {
        $tugas = KegiatanPetugas::with('kegiatan')->where('petugas_id', $request->user()->id)->where('status_terima', 'menunggu')->findOrFail($id);
        $tugas->update(['status_terima' => 'diterima', 'diterima_at' => now()]);
        $tugas->kegiatan->update(['status' => 'dalam_proses']);
        $this->notifikasi->kirimKeRole('admin', 'Tugas Diterima', "{$request->user()->name} menerima tugas {$tugas->kegiatan->nama_kegiatan}.", 'tugas_baru', $tugas->kegiatan);

        return back()->with('success', 'Tugas diterima.');
    }

    public function tolak(Request $request, int $id): RedirectResponse
    {
        $tugas = KegiatanPetugas::with('kegiatan')->where('petugas_id', $request->user()->id)->where('status_terima', 'menunggu')->findOrFail($id);
        $tugas->update(['status_terima' => 'ditolak']);
        $this->notifikasi->kirimKeRole('admin', 'Tugas Ditolak', "{$request->user()->name} menolak tugas {$tugas->kegiatan->nama_kegiatan}.", 'tugas_baru', $tugas->kegiatan);

        return back()->with('warning', 'Tugas ditolak.');
    }

    public function detailKegiatan(Request $request, int $id): View
    {
        $tugas = KegiatanPetugas::with('kegiatan')->where('petugas_id', $request->user()->id)->where('kegiatan_id', $id)->firstOrFail();
        $kegiatan = $tugas->kegiatan()->withCount('laporan')->first();
        $laporan = LaporanKegiatan::where('kegiatan_id', $id)->where('petugas_id', $request->user()->id)->orderBy('tanggal_laporan')->get();

        return view('petugas.detail-kegiatan', compact('tugas', 'kegiatan', 'laporan'));
    }

    public function riwayatLaporan(Request $request): View
    {
        $laporan = LaporanKegiatan::with('kegiatan')->where('petugas_id', $request->user()->id)
            ->when($request->tahun, fn ($q, $v) => $q->whereYear('tanggal_laporan', $v))
            ->latest('tanggal_laporan')->paginate(10)->withQueryString();

        return view('petugas.riwayat-laporan', compact('laporan'));
    }

    public function exportRiwayatPdf(Request $request): Response
    {
        $laporan = LaporanKegiatan::with('kegiatan')->where('petugas_id', $request->user()->id)
            ->when($request->tahun, fn ($q, $v) => $q->whereYear('tanggal_laporan', $v))
            ->latest('tanggal_laporan')->get();

        return Pdf::loadView('pdf.riwayat-petugas', ['laporan' => $laporan, 'petugas' => $request->user()])
            ->download('riwayat-laporan.pdf');
    }

    public function penilaian(Request $request): View
    {
        $penilaian = KegiatanPetugas::with('kegiatan')->where('petugas_id', $request->user()->id)
            ->whereNotNull('nilai')->latest('dinilai_at')->get();
        $rataRata = $penilaian->avg('nilai');

        return view('petugas.penilaian', compact('penilaian', 'rataRata'));
    }
}
