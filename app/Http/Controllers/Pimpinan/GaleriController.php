<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\LaporanKegiatan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(Request $request): View
    {
        $fotos = LaporanKegiatan::with('kegiatan', 'petugas')->whereNotNull('foto_path')
            ->when($request->kegiatan_id, fn ($q, $v) => $q->where('kegiatan_id', $v))
            ->when($request->search, fn ($q, $v) => $q->whereHas('kegiatan', fn ($s) => $s->where('nama_kegiatan', 'like', "%{$v}%")))
            ->latest('tanggal_laporan')->paginate(12)->withQueryString();
        $kegiatans = Kegiatan::orderBy('nama_kegiatan')->get();

        return view('pimpinan.galeri', compact('fotos', 'kegiatans'));
    }
}
