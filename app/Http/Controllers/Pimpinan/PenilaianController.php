<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\KegiatanPetugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function index(Request $request): View
    {
        $query = KegiatanPetugas::whereNotNull('nilai')
            ->when($request->petugas_id, fn ($q, $v) => $q->where('petugas_id', $v))
            ->when($request->tahun, fn ($q, $v) => $q->whereYear('dinilai_at', $v));
        $statistik = ['rata_rata' => $query->avg('nilai'), 'tertinggi' => $query->max('nilai'), 'terendah' => $query->min('nilai')];
        $rekap = (clone $query)->with('petugas')->selectRaw('petugas_id, COUNT(*) total_tugas, AVG(nilai) rata_rata')
            ->groupBy('petugas_id')->get();
        $petugas = User::where('role', 'petugas')->orderBy('name')->get();

        return view('pimpinan.penilaian', compact('statistik', 'rekap', 'petugas'));
    }
}
