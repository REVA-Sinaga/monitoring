<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanPetugas;
use App\Models\LaporanKegiatan;
use App\Models\Notifikasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminKegiatanController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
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
            ->with(['pembuat', 'petugasTugas.petugas', 'laporans'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $laporanTerbaru = LaporanKegiatan::query()
            ->with(['petugas:id,name', 'kegiatan:id,nama_kegiatan'])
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
            'laporanTerbaru'
        ));
    }

    /**
     * Semua Kegiatan
     */
    public function semuaKegiatan(Request $request)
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
        $statusList = Kegiatan::select('status')->distinct()->pluck('status');
        $jenisList = Kegiatan::select('jenis_kegiatan')->distinct()->pluck('jenis_kegiatan');

        return view('admin.semua-kegiatan', compact('kegiatans', 'statusList', 'jenisList'));
    }

    /**
     * Form Buat Kegiatan
     */
    public function create()
    {
        return view('admin.buat-kegiatan');
    }

    /**
     * Simpan Kegiatan Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_kegiatan' => 'required|in:survey,pemantauan,pemeliharaan',
            'nama_sungai_wilayah' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'koordinat' => 'nullable|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable|string',
            'target_selesai' => 'nullable|date',
        ]);

        $kegiatan = Kegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'jenis_kegiatan' => $request->jenis_kegiatan,
            'nama_sungai_wilayah' => $request->nama_sungai_wilayah,
            'lokasi' => $request->lokasi,
            'kecamatan' => $request->kecamatan,
            'kabupaten' => $request->kabupaten,
            'koordinat' => $request->koordinat,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'deskripsi' => $request->deskripsi,
            'target_selesai' => $request->target_selesai,
            'status' => 'direncanakan',
            'dibuat_oleh_admin_id' => Auth::id(),
        ]);

        // Notifikasi ke Pimpinan
        $pimpinan = User::where('role', 'pimpinan')->first();
        if ($pimpinan) {
            Notifikasi::create([
                'user_id' => $pimpinan->id,
                'kegiatan_id' => $kegiatan->id,
                'judul' => '📋 Kegiatan Baru',
                'pesan' => "Kegiatan '{$kegiatan->nama_kegiatan}' menunggu persetujuan.",
                'tipe' => 'izin_mulai',
                'is_dibaca' => false,
            ]);
        }

        return redirect()->route('admin.kegiatan.detail', $kegiatan->id)
            ->with('success', 'Kegiatan berhasil dibuat!');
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

        $petugasTersedia = User::where('role', 'petugas')
            ->whereDoesntHave('petugasTugas', function ($q) use ($id) {
                $q->where('kegiatan_id', $id);
            })
            ->get();

        return view('admin.detail-kegiatan', compact('kegiatan', 'petugasTersedia'));
    }

    /**
     * Edit Kegiatan
     */
    public function edit($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return view('admin.edit-kegiatan', compact('kegiatan'));
    }

    /**
     * Update Kegiatan
     */
    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_kegiatan' => 'required|in:survey,pemantauan,pemeliharaan',
            'nama_sungai_wilayah' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'koordinat' => 'nullable|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable|string',
            'target_selesai' => 'nullable|date',
        ]);

        $kegiatan->update([
            'nama_kegiatan' => $request->nama_kegiatan,
            'jenis_kegiatan' => $request->jenis_kegiatan,
            'nama_sungai_wilayah' => $request->nama_sungai_wilayah,
            'lokasi' => $request->lokasi,
            'kecamatan' => $request->kecamatan,
            'kabupaten' => $request->kabupaten,
            'koordinat' => $request->koordinat,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'deskripsi' => $request->deskripsi,
            'target_selesai' => $request->target_selesai,
        ]);

        return redirect()->route('admin.kegiatan.detail', $kegiatan->id)
            ->with('success', 'Kegiatan berhasil diperbarui!');
    }

    /**
     * Selesaikan Kegiatan
     */
    public function selesaikan($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        if ($kegiatan->status !== 'dalam_proses') {
            return redirect()->back()->with('error', 'Hanya kegiatan yang sedang berjalan yang dapat diselesaikan.');
        }

        $kegiatan->update(['status' => 'selesai']);

        $pimpinan = User::where('role', 'pimpinan')->first();
        if ($pimpinan) {
            Notifikasi::create([
                'user_id' => $pimpinan->id,
                'kegiatan_id' => $kegiatan->id,
                'judul' => '✅ Kegiatan Selesai',
                'pesan' => "Kegiatan '{$kegiatan->nama_kegiatan}' telah selesai.",
                'tipe' => 'kegiatan_selesai',
                'is_dibaca' => false,
            ]);
        }

        $petugasTugas = KegiatanPetugas::where('kegiatan_id', $id)
            ->where('status_terima', 'diterima')
            ->with('petugas')
            ->get();

        foreach ($petugasTugas as $tugas) {
            if ($tugas->petugas) {
                Notifikasi::create([
                    'user_id' => $tugas->petugas->id,
                    'kegiatan_id' => $kegiatan->id,
                    'judul' => '✅ Kegiatan Selesai',
                    'pesan' => "Kegiatan '{$kegiatan->nama_kegiatan}' telah selesai.",
                    'tipe' => 'kegiatan_selesai',
                    'is_dibaca' => false,
                ]);
            }
        }

        return redirect()->route('admin.kegiatan.detail', $kegiatan->id)
            ->with('success', 'Kegiatan berhasil diselesaikan!');
    }
}