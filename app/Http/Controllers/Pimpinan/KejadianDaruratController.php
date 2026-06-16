<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\KejadianDarurat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KejadianDaruratController extends Controller
{
    public function index(Request $request): View
    {
        $kejadians = KejadianDarurat::with('kegiatan', 'petugas')
            ->when($request->level, fn ($q, $v) => $q->where('level', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(10)->withQueryString();

        return view('pimpinan.kejadian-darurat', compact('kejadians'));
    }

    public function show(int $id): View
    {
        $kejadian = KejadianDarurat::with('kegiatan', 'petugas')->findOrFail($id);

        return view('pimpinan.kejadian-darurat-detail', compact('kejadian'));
    }
}
