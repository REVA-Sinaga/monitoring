<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\KegiatanPetugas;
use App\Models\LaporanKegiatan;
use App\Services\NotifikasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PetugasLaporanController extends Controller
{
    public function create($tugasId)
    {
        $petugasId = Auth::id();

        $tugas = KegiatanPetugas::where('id', $tugasId)
            ->where('petugas_id', $petugasId)
            ->with('kegiatan')
            ->firstOrFail();

        return view('petugas.buat-laporan', compact('tugas'));
    }

    public function store(Request $request, $tugasId)
    {
        $petugasId = Auth::id();

        $isDarurat = $request->has('is_darurat') ? true : false;

        // Validasi dasar
        $rules = [
            'deskripsi_progress' => 'required|string',
            'foto_path' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'is_darurat' => 'nullable|boolean',
        ];

        // Jika darurat, tambahkan validasi level
        if ($isDarurat) {
            $rules['level'] = 'required|in:ringan,sedang,berat,kritis';
            $rules['lokasi_koordinat'] = 'nullable|string|max:255';
        }

        $request->validate($rules);

        $tugas = KegiatanPetugas::where('id', $tugasId)
            ->where('petugas_id', $petugasId)
            ->firstOrFail();

        $fotoPath = null;
        if ($request->hasFile('foto_path')) {
            $fotoPath = $request->file('foto_path')->store('laporan', 'public');
        }

        // Data laporan
        $dataLaporan = [
            'kegiatan_id' => $tugas->kegiatan_id,
            'petugas_id' => $petugasId,
            'foto_path' => $fotoPath,
            'deskripsi_progress' => $request->deskripsi_progress,
            'is_darurat' => $isDarurat,
            'tanggal_laporan' => now(),
        ];

        // Jika darurat, tambahkan level dan koordinat
        if ($isDarurat) {
            $dataLaporan['level'] = $request->level;
            $dataLaporan['lokasi_koordinat'] = $request->lokasi_koordinat;
                $dataLaporan['status'] = 'pending';  
        }

        $laporan = LaporanKegiatan::create($dataLaporan);

        // ============================================================
        // ✅ JIKA DARURAT, KIRIM NOTIFIKASI
        // ============================================================
        if ($isDarurat) {
            $notifService = new NotifikasiService();
            $user = Auth::user();
            
            $judul = '🚨 DARURAT: Laporan dari ' . $user->name;
            $pesan = 'Petugas ' . $user->name . ' melaporkan kejadian darurat level ' . $request->level . ': ' . $request->deskripsi_progress;

            $notifService->kirimKeAdmin([
                'judul' => $judul,
                'pesan' => $pesan,
                'kegiatan_id' => $tugas->kegiatan_id
            ]);

            $notifService->kirimKePimpinan([
                'judul' => $judul,
                'pesan' => $pesan,
                'kegiatan_id' => $tugas->kegiatan_id
            ]);
        }

        return redirect()
            ->route('petugas.laporan.riwayat')
            ->with('success', $isDarurat 
                ? '⚠️ Laporan DARURAT berhasil dikirim! Admin akan segera menindaklanjuti.' 
                : 'Laporan berhasil dikirim!');
    }

    public function edit($id)
    {
        $petugasId = Auth::id();

        $laporan = LaporanKegiatan::where('id', $id)
            ->where('petugas_id', $petugasId)
            ->with('kegiatan')
            ->firstOrFail();

        return view('petugas.edit-laporan', compact('laporan'));
    }

    public function update(Request $request, $id)
    {
        $petugasId = Auth::id();

        $isDarurat = $request->has('is_darurat') ? true : false;

        $rules = [
            'deskripsi_progress' => 'required|string',
            'foto_path' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'is_darurat' => 'nullable|boolean',
        ];

        if ($isDarurat) {
            $rules['level'] = 'required|in:ringan,sedang,berat,kritis';
            $rules['lokasi_koordinat'] = 'nullable|string|max:255';
        }

        $request->validate($rules);

        $laporan = LaporanKegiatan::where('id', $id)
            ->where('petugas_id', $petugasId)
            ->firstOrFail();

        $data = [
            'deskripsi_progress' => $request->deskripsi_progress,
            'is_darurat' => $isDarurat,
        ];

        if ($isDarurat) {
            $data['level'] = $request->level;
            $data['lokasi_koordinat'] = $request->lokasi_koordinat;
        } else {
            $data['level'] = null;
            $data['lokasi_koordinat'] = null;
        }

        if ($request->hasFile('foto_path')) {
            if ($laporan->foto_path && Storage::disk('public')->exists($laporan->foto_path)) {
                Storage::disk('public')->delete($laporan->foto_path);
            }

            $data['foto_path'] = $request->file('foto_path')->store('laporan', 'public');
        }

        $laporan->update($data);

        return redirect()
            ->route('petugas.laporan.riwayat')
            ->with('success', 'Laporan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $petugasId = Auth::id();

        $laporan = LaporanKegiatan::where('id', $id)
            ->where('petugas_id', $petugasId)
            ->firstOrFail();

        if ($laporan->foto_path && Storage::disk('public')->exists($laporan->foto_path)) {
            Storage::disk('public')->delete($laporan->foto_path);
        }

        $laporan->delete();

        return redirect()
            ->route('petugas.laporan.riwayat')
            ->with('success', 'Laporan berhasil dihapus!');
    }
}