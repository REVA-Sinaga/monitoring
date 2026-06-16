<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $notifikasis = Notifikasi::where('user_id', $request->user()->id)
            ->when($request->tipe, fn ($q, $v) => $q->where('tipe', $v))
            ->when($request->status === 'dibaca', fn ($q) => $q->where('is_dibaca', true))
            ->when($request->status === 'belum', fn ($q) => $q->where('is_dibaca', false))
            ->latest()->paginate(15)->withQueryString();

        return view('notifikasi.index', compact('notifikasis'));
    }

    public function unread(Request $request): JsonResponse
    {
        $query = Notifikasi::where('user_id', $request->user()->id);

        return response()->json([
            'count' => (clone $query)->where('is_dibaca', false)->count(),
            'items' => $query->latest()->limit(10)->get()->map(fn (Notifikasi $item) => [
                'id' => $item->id,
                'judul' => $item->judul,
                'pesan' => $item->pesan,
                'is_dibaca' => $item->is_dibaca,
                'waktu' => $item->created_at->diffForHumans(),
                'url' => $item->kegiatan_id ? url("/{$request->user()->role}/kegiatan/detail/{$item->kegiatan_id}") : url("/{$request->user()->role}/notifikasi"),
            ]),
        ]);
    }

    public function tandaiDibaca(Request $request, int $id): JsonResponse|RedirectResponse
    {
        Notifikasi::where('user_id', $request->user()->id)->findOrFail($id)->update(['is_dibaca' => true]);

        return $request->expectsJson() ? response()->json(['success' => true]) : back()->with('success', 'Notifikasi ditandai dibaca.');
    }

    public function tandaiSemuaDibaca(Request $request): JsonResponse|RedirectResponse
    {
        Notifikasi::where('user_id', $request->user()->id)->update(['is_dibaca' => true]);

        return $request->expectsJson() ? response()->json(['success' => true]) : back()->with('success', 'Semua notifikasi ditandai dibaca.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        Notifikasi::where('user_id', $request->user()->id)->findOrFail($id)->delete();

        return back()->with('success', 'Notifikasi dihapus.');
    }

    public function hapusSemua(Request $request): RedirectResponse
    {
        Notifikasi::where('user_id', $request->user()->id)->delete();

        return back()->with('success', 'Semua notifikasi dihapus.');
    }
}
