@extends('layouts.app')

@section('title', 'Galeri Saya')
@section('page-title', 'Galeri Saya')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Galeri Saya</li>
@endsection

@section('content')
    <x-alert />

    <!-- Filter -->
    <div class="card content-card mb-4 border-0 shadow-sm">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('petugas.galeri.index') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="flex-grow-1" style="min-width: 200px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 8px 0 0 8px;">
                            <i class="bi bi-funnel text-muted"></i>
                        </span>
                        <select name="kegiatan_id" class="form-select border-start-0" style="border-radius: 0 8px 8px 0;">
                            <option value="">Semua Kegiatan</option>
                            @if(isset($kegiatanList) && $kegiatanList->isNotEmpty())
                                @foreach($kegiatanList as $kegiatan)
                                    <option value="{{ $kegiatan->id }}" {{ request('kegiatan_id') == $kegiatan->id ? 'selected' : '' }}>
                                        {{ $kegiatan->nama_kegiatan }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="border-radius: 8px;">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
                @if(request('kegiatan_id'))
                    <a href="{{ route('petugas.galeri.index') }}" class="btn btn-outline-secondary" style="border-radius: 8px;">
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
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Foto dokumentasi kegiatan lapangan yang telah Anda upload</p>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                <i class="bi bi-images me-1"></i>Total: {{ $laporans->total() ?? $laporans->count() }}
            </span>
        </div>

        <div class="card-body p-4">
            @if (isset($laporans) && $laporans->isEmpty())
                <x-empty-state judul="Belum ada foto" pesan="Foto dokumentasi yang Anda upload akan tampil di bagian ini." icon="bi-images" />
            @elseif (!isset($laporans) || $laporans->isEmpty())
                <x-empty-state judul="Belum ada foto" pesan="Foto dokumentasi yang Anda upload akan tampil di bagian ini." icon="bi-images" />
            @else
                <div class="row g-3">
                    @foreach ($laporans as $laporan)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card galeri-card h-100 border-0 shadow-sm">
                                <div class="galeri-image-wrapper">
                                    <a href="{{ asset('storage/' . $laporan->foto_path) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $laporan->foto_path) }}" 
                                             alt="Foto {{ $laporan->kegiatan->nama_kegiatan ?? 'Kegiatan' }}" 
                                             class="galeri-image">
                                    </a>
                                    @if(isset($laporan->is_featured) && $laporan->is_featured)
                                        <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2" style="font-size: 0.6rem;">
                                            <i class="bi bi-star-fill me-1"></i>Utama
                                        </span>
                                    @endif
                                </div>
                                <div class="card-body p-3">
                                    <div class="fw-semibold" style="color: var(--primary-color); font-size: 0.8rem;">
                                        {{ Str::limit($laporan->kegiatan->nama_kegiatan ?? 'Kegiatan', 30) }}
                                    </div>
                                    <div class="text-muted small" style="font-size: 0.65rem; margin-top: 2px;">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ isset($laporan->tanggal_laporan) ? $laporan->tanggal_laporan->translatedFormat('d M Y') : '-' }}
                                    </div>
                                    @if(isset($laporan->keterangan_foto) && $laporan->keterangan_foto)
                                        <div class="text-muted small mt-1" style="font-size: 0.6rem;">
                                            <i class="bi bi-chat me-1"></i>
                                            {{ Str::limit($laporan->keterangan_foto, 40) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        @if (isset($laporans) && method_exists($laporans, 'hasPages') && $laporans->hasPages())
            <div class="card-footer bg-white border-0 p-3">
                {{ $laporans->links() }}
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        /* ===== GALERI CARD ===== */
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

        /* ===== RESPONSIVE ===== */
        @media (max-width: 767.98px) {
            .galeri-image-wrapper {
                padding-top: 70%;
            }
        }
    </style>
@endpush