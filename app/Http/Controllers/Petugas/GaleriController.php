<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\LaporanKegiatan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(Request $request): View
    {
        $fotos = LaporanKegiatan::with('kegiatan')->where('petugas_id', $request->user()->id)->whereNotNull('foto_path')
            ->when($request->kegiatan_id, fn ($q, $v) => $q->where('kegiatan_id', $v))
            ->when($request->tanggal, fn ($q, $v) => $q->whereDate('tanggal_laporan', $v))
            ->when($request->search, fn ($q, $v) => $q->whereHas('kegiatan', fn ($s) => $s->where('nama_kegiatan', 'like', "%{$v}%")))
            ->latest('tanggal_laporan')->paginate(12)->withQueryString();
        $kegiatans = Kegiatan::whereHas('laporan', fn ($q) => $q->where('petugas_id', $request->user()->id))->orderBy('nama_kegiatan')->get();

        return view('petugas.galeri', compact('fotos', 'kegiatans'));
    }
}
