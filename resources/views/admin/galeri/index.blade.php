@extends('layouts.app')

@section('title', 'Galeri Dokumentasi')
@section('page-title', 'Galeri Dokumentasi')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Galeri Dokumentasi</li>
@endsection

@section('content')
    <x-alert />

    <!-- Filter -->
    <div class="card content-card mb-4 border-0 shadow-sm">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('admin.galeri.index') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="flex-grow-1" style="min-width: 180px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 8px 0 0 8px;">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0" 
                               placeholder="Cari kegiatan..." 
                               value="{{ request('search') }}"
                               style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>
                <div>
                    <select name="kegiatan_id" class="form-select form-select-sm" style="width: 160px; border-radius: 6px;">
                        <option value="">Semua Kegiatan</option>
                        @foreach($kegiatanList as $kegiatan)
                            <option value="{{ $kegiatan->id }}" {{ request('kegiatan_id') == $kegiatan->id ? 'selected' : '' }}>
                                {{ $kegiatan->nama_kegiatan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="petugas_id" class="form-select form-select-sm" style="width: 140px; border-radius: 6px;">
                        <option value="">Semua Petugas</option>
                        @foreach($petugasList as $petugas)
                            <option value="{{ $petugas->id }}" {{ request('petugas_id') == $petugas->id ? 'selected' : '' }}>
                                {{ $petugas->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 6px;">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
                @if(request('search') || request('kegiatan_id') || request('petugas_id'))
                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 6px;">
                        <i class="bi bi-x-circle me-1"></i>Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Galeri Grid -->
    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
            <div>
                <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                    <i class="bi bi-images me-2" style="color: var(--secondary-color);"></i>Galeri Dokumentasi
                </h6>
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Foto dokumentasi kegiatan lapangan</p>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                <i class="bi bi-images me-1"></i>Total: {{ $laporans->total() }}
            </span>
        </div>

        <div class="card-body p-4">
            @if ($laporans->isEmpty())
                <x-empty-state judul="Belum ada foto" pesan="Foto dokumentasi akan tampil di bagian ini." icon="bi-images" />
            @else
                <div class="row g-3">
                    @foreach ($laporans as $laporan)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card galeri-card h-100 border-0 shadow-sm">
                                <div class="galeri-image-wrapper">
                                    <a href="{{ asset('storage/' . $laporan->foto_path) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $laporan->foto_path) }}" 
                                             alt="Foto {{ $laporan->kegiatan->nama_kegiatan }}" 
                                             class="galeri-image">
                                    </a>
                                    @if($laporan->is_featured)
                                        <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2" style="font-size: 0.55rem; padding: 2px 8px;">
                                            <i class="bi bi-star-fill me-1"></i>Utama
                                        </span>
                                    @endif
                                </div>
                                <div class="card-body p-3">
                                    <div class="fw-semibold" style="color: var(--primary-color); font-size: 0.8rem; margin-bottom: 4px;">
                                        {{ Str::limit($laporan->kegiatan->nama_kegiatan, 30) }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.65rem;">
                                        <i class="bi bi-person me-1"></i>{{ $laporan->petugas->name ?? '-' }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.6rem;">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $laporan->tanggal_laporan->translatedFormat('d M Y') }}
                                    </div>
                                    @if($laporan->keterangan_foto)
                                        <div class="text-muted small mt-1" style="font-size: 0.6rem;">
                                            <i class="bi bi-chat me-1"></i>
                                            {{ Str::limit($laporan->keterangan_foto, 40) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="card-footer bg-white border-0 d-flex gap-1 p-2">
                                    <!-- Tombol Detail -->
                                    <a href="{{ route('admin.kegiatan.detail', $laporan->kegiatan_id) }}" 
                                       class="btn btn-sm btn-outline-primary flex-fill" 
                                       style="padding: 4px 8px; font-size: 0.65rem; border-radius: 4px; text-align: center;">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                    
                                    <!-- Tombol Hapus -->
                                    <form method="POST" action="{{ route('admin.galeri.destroy', $laporan->id) }}" class="flex-fill">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger w-100" 
                                                style="padding: 4px 8px; font-size: 0.65rem; border-radius: 4px; text-align: center;"
                                                onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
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

@push('styles')
    <style>
        .galeri-card {
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .galeri-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(26, 59, 92, 0.12);
        }
        .galeri-image-wrapper {
            position: relative;
            overflow: hidden;
            background: #f8fafc;
            padding-top: 75%;
        }
        .galeri-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .galeri-image-wrapper:hover .galeri-image {
            transform: scale(1.05);
        }
        .galeri-image-wrapper a {
            display: block;
            width: 100%;
            height: 100%;
        }
        .card-footer .flex-fill {
            flex: 1 1 0% !important;
        }
        @media (max-width: 767.98px) {
            .galeri-image-wrapper {
                padding-top: 70%;
            }
            .galeri-card .card-body {
                padding: 10px 12px;
            }
            .galeri-card .card-footer .btn {
                font-size: 0.55rem !important;
                padding: 3px 6px !important;
            }
        }
    </style>
@endpush