<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\LaporanKegiatan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(Request $request): View
    {
        $fotos = $this->query($request)->paginate(12)->withQueryString();
        $kegiatans = Kegiatan::orderBy('nama_kegiatan')->get();
        $petugas = User::where('role', 'petugas')->orderBy('name')->get();

        return view('admin.galeri.index', compact('fotos', 'kegiatans', 'petugas'));
    }

    public function jadikanUtama(int $id): RedirectResponse
    {
        $foto = LaporanKegiatan::findOrFail($id);
        LaporanKegiatan::where('kegiatan_id', $foto->kegiatan_id)->update(['is_featured' => false]);
        $foto->update(['is_featured' => true]);

        return back()->with('success', 'Foto dijadikan dokumentasi utama.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $foto = LaporanKegiatan::findOrFail($id);
        if ($foto->foto_path) {
            Storage::disk('public')->delete($foto->foto_path);
        }
        $foto->update(['foto_path' => null, 'is_featured' => false]);

        return back()->with('success', 'Foto dihapus.');
    }

    private function query(Request $request)
    {
        return LaporanKegiatan::with('kegiatan', 'petugas')->whereNotNull('foto_path')
            ->when($request->kegiatan_id, fn ($q, $v) => $q->where('kegiatan_id', $v))
            ->when($request->petugas_id, fn ($q, $v) => $q->where('petugas_id', $v))
            ->when($request->jenis_kegiatan, fn ($q, $v) => $q->whereHas('kegiatan', fn ($s) => $s->where('jenis_kegiatan', $v)))
            ->when($request->tahun, fn ($q, $v) => $q->whereYear('tanggal_laporan', $v))
            ->when($request->bulan, fn ($q, $v) => $q->whereMonth('tanggal_laporan', $v))
            ->when($request->search, fn ($q, $v) => $q->whereHas('kegiatan', fn ($s) => $s->where('nama_kegiatan', 'like', "%{$v}%")))
            ->latest('tanggal_laporan');
    }
}
