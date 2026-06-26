<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanKegiatan;
use Illuminate\Http\Request;

class KejadianDaruratController extends Controller
{
    /**
     * Tampilkan daftar kejadian darurat dari laporan yang is_darurat = true
     */
    public function index(Request $request)
    {
        $query = LaporanKegiatan::where('is_darurat', true)
            ->with(['kegiatan', 'petugas']);

        // Filter level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Filter status (pending, diproses, selesai)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kejadian = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.kejadian-darurat.index', compact('kejadian'));
    }

    /**
     * Tampilkan detail kejadian darurat
     */
    public function show($id)
    {
        $kejadian = LaporanKegiatan::where('is_darurat', true)
            ->with(['kegiatan', 'petugas'])
            ->findOrFail($id);

        return view('admin.kejadian-darurat.show', compact('kejadian'));
    }

    /**
     * Update status kejadian darurat menjadi diproses
     */
    public function proses($id)
    {
        $kejadian = LaporanKegiatan::where('is_darurat', true)->findOrFail($id);
        $kejadian->update(['status' => 'diproses']);

        return redirect()
            ->route('admin.kejadian-darurat.index')
            ->with('success', 'Status kejadian darurat berhasil diubah menjadi DIPROSES.');
    }

    /**
     * Update status kejadian darurat menjadi selesai
     */
    public function selesai($id)
    {
        $kejadian = LaporanKegiatan::where('is_darurat', true)->findOrFail($id);
        $kejadian->update(['status' => 'selesai']);

        return redirect()
            ->route('admin.kejadian-darurat.index')
            ->with('success', 'Status kejadian darurat berhasil diubah menjadi SELESAI.');
    }
}