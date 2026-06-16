<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KejadianDarurat;
use Illuminate\Http\RedirectResponse;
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

        return view('admin.kejadian-darurat.index', compact('kejadians'));
    }

    public function show(int $id): View
    {
        $kejadian = KejadianDarurat::with('kegiatan', 'petugas')->findOrFail($id);

        return view('admin.kejadian-darurat.show', compact('kejadian'));
    }

    public function proses(int $id): RedirectResponse
    {
        KejadianDarurat::where('status', 'pending')->findOrFail($id)->update(['status' => 'diproses']);

        return back()->with('success', 'Kejadian sedang diproses.');
    }

    public function selesai(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['tindakan_admin' => ['required', 'string']]);
        KejadianDarurat::findOrFail($id)->update([...$data, 'status' => 'selesai']);

        return back()->with('success', 'Kejadian telah diselesaikan.');
    }
}
