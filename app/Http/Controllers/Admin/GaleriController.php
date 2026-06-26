<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanKegiatan;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    /**
     * Galeri Admin
     */
    public function index(Request $request)
    {
        $query = LaporanKegiatan::with(['kegiatan', 'petugas'])
            ->whereNotNull('foto_path')
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('kegiatan', function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kegiatan_id')) {
            $query->where('kegiatan_id', $request->kegiatan_id);
        }

        if ($request->filled('petugas_id')) {
            $query->where('petugas_id', $request->petugas_id);
        }

        $laporans = $query->paginate(20);

        $kegiatanList = Kegiatan::all();
        $petugasList = User::where('role', 'petugas')->get();

        return view('admin.galeri.index', compact('laporans', 'kegiatanList', 'petugasList'));
    }

    /**
     * Jadikan foto utama
     */
    public function jadikanUtama($id)
    {
        $laporan = LaporanKegiatan::findOrFail($id);

        // Reset semua foto di kegiatan yang sama
        LaporanKegiatan::where('kegiatan_id', $laporan->kegiatan_id)
            ->update(['is_featured' => false]);

        $laporan->update(['is_featured' => true]);

        return redirect()->back()->with('success', 'Foto berhasil dijadikan utama.');
    }

    /**
     * Hapus foto
     */
    public function destroy($id)
    {
        $laporan = LaporanKegiatan::findOrFail($id);

        if ($laporan->foto_path) {
            Storage::disk('public')->delete($laporan->foto_path);
        }

        $laporan->delete();

        return redirect()->back()->with('success', 'Foto berhasil dihapus.');
    }
}