<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\LaporanKegiatan;
use Illuminate\Http\Request;

class KejadianDaruratController extends Controller
{
    /**
     * Tampilkan daftar kejadian darurat untuk Pimpinan
     */
    public function index(Request $request)
    {
        $query = LaporanKegiatan::where('is_darurat', true)
            ->with(['kegiatan', 'petugas']);

        // Filter level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kejadian = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('pimpinan.kejadian-darurat.index', compact('kejadian'));
    }

    /**
     * Tampilkan detail kejadian darurat
     */
    public function show($id)
    {
        $kejadian = LaporanKegiatan::where('is_darurat', true)
            ->with(['kegiatan', 'petugas'])
            ->findOrFail($id);

        return view('pimpinan.kejadian-darurat.show', compact('kejadian'));
    }
}