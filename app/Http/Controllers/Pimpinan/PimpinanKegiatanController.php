<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\LaporanKegiatan;
use App\Services\NotifikasiService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PimpinanKegiatanController extends Controller
{
    public function __construct(private readonly NotifikasiService $notifikasi) {}

    public function dashboard(): View
    {
        $statistik = [
            'total' => Kegiatan::count(),
            'menunggu' => Kegiatan::where('status', 'direncanakan')->count(),
            'berjalan' => Kegiatan::where('status', 'dalam_proses')->count(),
            'selesai_bulan_ini' => Kegiatan::where('status', 'selesai')
                ->whereMonth('updated_at', now()->month)
                ->whereYear('updated_at', now()->year)->count(),
        ];
        $counts = Kegiatan::whereYear('tanggal_mulai', now()->year)->get()->countBy(
            fn (Kegiatan $item) => $item->tanggal_mulai->month
        );
        $grafik = collect(range(1, 12))->map(fn ($month) => [
            'label' => Carbon::create(null, $month)->translatedFormat('M'),
            'jumlah' => $counts->get($month, 0),
        ]);
        $menunggu = Kegiatan::with('dibuatOlehAdmin')->where('status', 'direncanakan')->latest()->limit(5)->get();
        $laporanTerbaru = LaporanKegiatan::with('petugas', 'kegiatan')->latest('tanggal_laporan')->limit(5)->get();

        return view('pimpinan.dashboard', compact('statistik', 'grafik', 'menunggu', 'laporanTerbaru'));
    }

    public function izinKegiatan(): View
    {
        $kegiatans = Kegiatan::with('dibuatOlehAdmin')->where('status', 'direncanakan')->latest()->paginate(10);

        return view('pimpinan.izin-kegiatan', compact('kegiatans'));
    }

    public function setujui(int $id): RedirectResponse
    {
        $kegiatan = Kegiatan::where('status', 'direncanakan')->findOrFail($id);
        $kegiatan->update(['status' => 'siap_dikerjakan', 'approved_by_pimpinan_at' => now()]);
        $this->notifikasi->kirim(
            $kegiatan->dibuatOlehAdmin,
            'Kegiatan Disetujui',
            "Kegiatan {$kegiatan->nama_kegiatan} telah disetujui Pimpinan.",
            'izin_mulai',
            $kegiatan,
        );

        return back()->with('success', 'Kegiatan berhasil disetujui.');
    }

    public function tolak(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['alasan' => ['required', 'string']]);
        $kegiatan = Kegiatan::where('status', 'direncanakan')->findOrFail($id);
        $kegiatan->update(['status' => 'ditolak', 'alasan_penolakan' => $data['alasan']]);
        $this->notifikasi->kirim(
            $kegiatan->dibuatOlehAdmin,
            'Kegiatan Ditolak',
            "Kegiatan {$kegiatan->nama_kegiatan} ditolak: {$data['alasan']}",
            'izin_mulai',
            $kegiatan,
        );

        return back()->with('warning', 'Kegiatan ditolak.');
    }

    public function monitoring(Request $request): View
    {
        $kegiatans = Kegiatan::with('penugasan.petugas')->withCount('laporan')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->jenis_kegiatan, fn ($q, $v) => $q->where('jenis_kegiatan', $v))
            ->when($request->tahun, fn ($q, $v) => $q->whereYear('tanggal_mulai', $v))
            ->when($request->search, fn ($q, $v) => $q->where(fn ($s) => $s
                ->where('nama_kegiatan', 'like', "%{$v}%")
                ->orWhere('nama_sungai_wilayah', 'like', "%{$v}%")))
            ->latest()->paginate(10)->withQueryString();

        return view('pimpinan.monitoring', compact('kegiatans'));
    }

    public function detailKegiatan(int $id): View
    {
        $kegiatan = Kegiatan::with('penugasan.petugas', 'laporan.petugas')->withCount('laporan')->findOrFail($id);

        return view('pimpinan.detail-kegiatan', compact('kegiatan'));
    }
}
