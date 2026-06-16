<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\LaporanKegiatan;
use App\Models\User;
use App\Services\NotifikasiService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminKegiatanController extends Controller
{
    public function __construct(private readonly NotifikasiService $notifikasi) {}

    public function dashboard(): View
    {
        $tahun = now()->year;

        $statistik = [
            'total_kegiatan' => Kegiatan::count(),
            'kegiatan_selesai' => Kegiatan::where('status', 'selesai')->count(),
            'kegiatan_berjalan' => Kegiatan::where('status', 'dalam_proses')->count(),
            'petugas_aktif' => User::where('role', 'petugas')->count(),
        ];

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

        $kegiatanTerbaru = Kegiatan::query()
            ->latest()
            ->latest('id')
            ->limit(5)
            ->get();

        $laporanTerbaru = LaporanKegiatan::query()
            ->with([
                'petugas:id,name',
                'kegiatan:id,nama_kegiatan',
            ])
            ->latest('tanggal_laporan')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'tahun',
            'statistik',
            'grafikBulanan',
            'distribusiStatus',
            'kegiatanTerbaru',
            'laporanTerbaru',
        ));
    }

    public function semuaKegiatan(Request $request): View
    {
        $kegiatans = Kegiatan::query()
            ->with(['penugasan.petugas'])
            ->withCount('laporan')
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->jenis_kegiatan, fn ($query, $jenis) => $query->where('jenis_kegiatan', $jenis))
            ->when($request->tahun, fn ($query, $tahun) => $query->whereYear('tanggal_mulai', $tahun))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($subquery) use ($search) {
                    $subquery->where('nama_kegiatan', 'like', "%{$search}%")
                        ->orWhere('nama_sungai_wilayah', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $tahunOptions = Kegiatan::query()
            ->get(['tanggal_mulai'])
            ->pluck('tanggal_mulai')
            ->map->year
            ->unique()
            ->sortDesc()
            ->values();

        return view('admin.semua-kegiatan', compact('kegiatans', 'tahunOptions'));
    }

    public function detailKegiatan(int $id): View
    {
        $kegiatan = Kegiatan::with([
            'dibuatOlehAdmin',
            'penugasan.petugas',
            'laporan.petugas',
        ])->withCount('laporan')->findOrFail($id);

        return view('admin.detail-kegiatan', compact('kegiatan'));
    }

    public function create(): View
    {
        return view('admin.kegiatan-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'jenis_kegiatan' => ['required', 'in:survey,pemantauan,pemeliharaan'],
            'nama_sungai_wilayah' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kabupaten' => ['required', 'string', 'max:255'],
            'koordinat' => ['required', 'regex:/^-?\d+(\.\d+)?,\s*-?\d+(\.\d+)?$/'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'target_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'deskripsi' => ['required', 'string'],
        ]);

        $kegiatan = Kegiatan::create([
            ...$data,
            'status' => 'direncanakan',
            'dibuat_oleh_admin_id' => $request->user()->id,
        ]);

        $this->notifikasi->kirimKeRole(
            'pimpinan',
            'Izin Kegiatan Baru',
            "Kegiatan {$kegiatan->nama_kegiatan} menunggu persetujuan.",
            'izin_mulai',
            $kegiatan,
        );

        return redirect()
            ->route('admin.kegiatan.detail', $kegiatan)
            ->with('success', 'Kegiatan berhasil dibuat dan dikirim untuk persetujuan Pimpinan.');
    }

    public function selesaikan(int $id): RedirectResponse
    {
        $kegiatan = Kegiatan::with('penugasan.petugas')->findOrFail($id);
        abort_unless($kegiatan->status === 'dalam_proses', 422, 'Kegiatan tidak dapat diselesaikan.');

        $kegiatan->update(['status' => 'selesai']);

        if ($kegiatan->penugasan?->petugas) {
            $this->notifikasi->kirim(
                $kegiatan->penugasan->petugas,
                'Kegiatan Selesai',
                "Kegiatan {$kegiatan->nama_kegiatan} telah diselesaikan oleh Admin.",
                'kegiatan_selesai',
                $kegiatan,
            );
        }

        $this->notifikasi->kirimKeRole(
            'pimpinan',
            'Kegiatan Selesai',
            "Kegiatan {$kegiatan->nama_kegiatan} telah selesai.",
            'kegiatan_selesai',
            $kegiatan,
        );

        return back()->with('success', 'Kegiatan berhasil diselesaikan.');
    }
}
