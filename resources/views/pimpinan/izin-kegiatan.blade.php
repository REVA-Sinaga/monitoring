@extends('layouts.app')

@section('title', 'Izin Kegiatan')
@section('page-title', 'Izin Kegiatan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Izin Kegiatan</li>
@endsection

@section('content')
    <x-alert />

    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-4 pb-2">
            <div>
                <h5 class="mb-1 fw-bold" style="color: var(--primary-color);">
                    <i class="bi bi-clipboard-check me-2" style="color: var(--secondary-color);"></i>Daftar Izin Kegiatan
                </h5>
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Kegiatan yang menunggu persetujuan Anda</p>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                <i class="bi bi-clock-history me-1"></i>Menunggu: {{ $kegiatans->total() }}
            </span>
        </div>

        <div class="card-body p-0">
            @if ($kegiatans->isEmpty())
                <x-empty-state judul="Tidak ada kegiatan menunggu" pesan="Semua kegiatan sudah diproses." icon="bi-clipboard-check" />
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-2" style="min-width: 200px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Nama Kegiatan</th>
                                <th class="py-2" style="min-width: 100px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Jenis</th>
                                <th class="py-2" style="min-width: 140px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Dibuat Oleh</th>
                                <th class="py-2" style="min-width: 130px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Tanggal Dibuat</th>
                                <th class="pe-4 py-2 text-center" style="min-width: 200px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kegiatans as $kegiatan)
                                <tr style="border-bottom: 1px solid #f5f5f5;">
                                    <td class="ps-4 py-2">
                                        <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.82rem;">
                                            {{ $kegiatan->nama_kegiatan }}
                                        </span>
                                        <div class="text-muted small mt-1" style="font-size: 0.65rem;">
                                            <i class="bi bi-water me-1"></i>{{ $kegiatan->nama_sungai_wilayah }}
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        <span style="font-size: 0.75rem; color: #555; font-weight: 500;">
                                            {{ $kegiatan->jenis_kegiatan }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        <span style="font-size: 0.78rem;">
                                            {{ $kegiatan->pembuat->name ?? 'Admin' }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        <span style="font-size: 0.72rem; color: var(--muted-color);">
                                            {{ $kegiatan->created_at->translatedFormat('d M Y H:i') }}
                                        </span>
                                    </td>
                                    <td class="pe-4 py-2 text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <form method="POST" action="{{ route('pimpinan.kegiatan.approve', $kegiatan->id) }}" class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-sm btn-success" style="padding: 4px 14px; font-size: 0.72rem; border-radius: 6px;">
                                                    <i class="bi bi-check-lg me-1"></i>Setujui
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('pimpinan.kegiatan.reject', $kegiatan->id) }}" class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-sm btn-danger" style="padding: 4px 14px; font-size: 0.72rem; border-radius: 6px;" onclick="return confirm('Yakin ingin menolak kegiatan ini?')">
                                                    <i class="bi bi-x-lg me-1"></i>Tolak
                                                </button>
                                            </form>
                                            <a href="{{ route('pimpinan.kegiatan.detail', $kegiatan->id) }}" class="btn btn-sm btn-outline-secondary" style="padding: 4px 10px; font-size: 0.72rem; border-radius: 6px;">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($kegiatans->hasPages())
            <div class="card-footer bg-white border-0 p-4">
                {{ $kegiatans->links() }}
            </div>
        @endif
    </div>
@endsection