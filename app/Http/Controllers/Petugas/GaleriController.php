<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\LaporanKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GaleriController extends Controller
{
    /**
     * Galeri - HANYA FOTO MILIK PETUGAS INI
     */
    public function index(Request $request)
    {
        $petugasId = Auth::id();

        // Ambil semua laporan petugas yang memiliki foto (HANYA MILIK PETUGAS INI)
        $query = LaporanKegiatan::where('petugas_id', $petugasId)
            ->whereNotNull('foto_path')
            ->with('kegiatan')
            ->orderBy('tanggal_laporan', 'desc');

        // Filter berdasarkan kegiatan (hanya kegiatan yang ditugaskan ke petugas ini)
        if ($request->filled('kegiatan_id')) {
            $query->where('kegiatan_id', $request->kegiatan_id);
        }

        $laporans = $query->paginate(20);

        // Ambil daftar kegiatan petugas untuk filter (HANYA MILIK PETUGAS INI)
        $kegiatanList = Kegiatan::whereHas('petugasTugas', function ($q) use ($petugasId) {
            $q->where('petugas_id', $petugasId);
        })->get();

        return view('petugas.galeri', compact('laporans', 'kegiatanList'));
    }
}