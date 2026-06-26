@extends('layouts.app')

@section('title', 'Riwayat Laporan')
@section('page-title', 'Riwayat Laporan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Riwayat Laporan</li>
@endsection

@section('content')
    <x-alert />

    <!-- Filter Pencarian -->
    <div class="card content-card mb-4 border-0 shadow-sm">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('petugas.laporan.riwayat') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="flex-grow-1" style="min-width: 200px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 8px 0 0 8px;">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0" 
                               placeholder="Cari berdasarkan nama kegiatan..." 
                               value="{{ request('search') }}"
                               style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="border-radius: 8px;">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('petugas.laporan.riwayat') }}" class="btn btn-outline-secondary" style="border-radius: 8px;">
                        <i class="bi bi-x-circle me-1"></i>Reset
                    </a>
                @endif
                <a class="btn btn-danger" href="{{ route('petugas.laporan.riwayat.pdf', request()->query()) }}" style="border-radius: 8px;">
                    <i class="bi bi-file-pdf me-1"></i>PDF
                </a>
            </form>
        </div>
    </div>

    <!-- Tabel Riwayat Laporan -->
    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
            <div>
                <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                    <i class="bi bi-clock-history me-2" style="color: var(--secondary-color);"></i>Riwayat Laporan
                </h6>
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Semua laporan yang telah Anda buat</p>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                <i class="bi bi-file-earmark-text me-1"></i>Total: {{ $laporans->total() }}
            </span>
        </div>

        <div class="card-body p-0">
            @if ($laporans->isEmpty())
                <x-empty-state judul="Belum ada laporan" pesan="Laporan yang Anda buat akan tampil di bagian ini." icon="bi-file-earmark-text" />
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 py-2" style="min-width: 180px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Kegiatan</th>
                                <th class="py-2" style="min-width: 80px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Foto</th>
                                <th class="py-2" style="min-width: 200px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Deskripsi</th>
                                <th class="py-2" style="min-width: 120px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Tanggal</th>
                                <th class="pe-3 py-2 text-center" style="min-width: 80px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporans as $laporan)
                                <tr style="border-bottom: 1px solid #f5f5f5;">
                                    <td class="ps-3 py-2">
                                        <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.82rem;">
                                            {{ $laporan->kegiatan->nama_kegiatan ?? '-' }}
                                        </span>
                                        <div class="text-muted" style="font-size: 0.65rem; margin-top: 1px;">
                                            <i class="bi bi-tag me-1"></i>{{ $laporan->kegiatan->jenis_kegiatan ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        @if ($laporan->foto_path)
                                            <a href="{{ asset('storage/' . $laporan->foto_path) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $laporan->foto_path) }}" 
                                                     alt="Foto Laporan" 
                                                     style="width: 45px; height: 45px; object-fit: cover; border-radius: 6px; border: 1px solid #e9ecef;">
                                            </a>
                                        @else
                                            <span class="text-muted" style="font-size: 0.7rem;">
                                                <i class="bi bi-image"></i>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-2">
                                        <span style="font-size: 0.78rem;">{{ Str::limit($laporan->deskripsi_progress, 80) }}</span>
                                    </td>
                                    <td class="py-2">
                                        <span class="badge" style="font-size: 0.68rem; padding: 3px 10px; font-weight: 500; background-color: #f0f0f0; color: #555; border-radius: 4px;">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $laporan->tanggal_laporan->translatedFormat('d M Y') }}
                                        </span>
                                        <div class="text-muted" style="font-size: 0.6rem; margin-top: 2px;">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $laporan->created_at->translatedFormat('H:i') }}
                                        </div>
                                    </td>
                                    <td class="pe-3 py-2 text-center">
                                        <a href="{{ route('petugas.kegiatan.detail', $laporan->kegiatan_id) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           style="padding: 3px 12px; font-size: 0.7rem; border-radius: 6px;">
                                            <i class="bi bi-eye me-1"></i>Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($laporans->hasPages())
            <div class="card-footer bg-white border-0 p-3">
                {{ $laporans->links() }}
            </div>
        @endif
    </div>
@endsection