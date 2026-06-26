@extends('layouts.app')

@section('title', 'Detail Kejadian Darurat')
@section('page-title', 'Detail Kejadian Darurat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.kejadian-darurat.index') }}">Kejadian Darurat</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail</li>
@endsection

@section('content')
    <x-alert />

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card content-card border-0 shadow-sm">
                <div class="card-body p-4">
                    <!-- Header -->
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="badge bg-danger p-3">
                            <i class="bi bi-exclamation-triangle-fill fs-3"></i>
                        </span>
                        <div>
                            <h5 class="fw-bold mb-0" style="color: var(--primary-color);">
                                Kejadian Darurat
                            </h5>
                            <div class="d-flex gap-2 mt-1 flex-wrap">
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'diproses' => 'info',
                                        'selesai' => 'success',
                                    ];
                                    $statusColor = $statusColors[$kejadian->status] ?? 'secondary';
                                    $levelColors = [
                                        'ringan' => 'success',
                                        'sedang' => 'warning',
                                        'berat' => 'danger',
                                        'kritis' => 'dark',
                                    ];
                                    $levelColor = $levelColors[$kejadian->level] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $statusColor }} rounded-pill">
                                    Status: {{ ucfirst($kejadian->status ?? 'pending') }}
                                </span>
                                <span class="badge bg-{{ $levelColor }} rounded-pill">
                                    Level: {{ ucfirst($kejadian->level ?? '-') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="p-2 rounded" style="background: #f8f9fa;">
                                <label class="text-muted small mb-0">Kegiatan</label>
                                <div class="fw-semibold">{{ $kejadian->kegiatan->nama_kegiatan ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 rounded" style="background: #f8f9fa;">
                                <label class="text-muted small mb-0">Lokasi</label>
                                <div class="fw-semibold">{{ $kejadian->kegiatan->lokasi ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 rounded" style="background: #f8f9fa;">
                                <label class="text-muted small mb-0">Dilaporkan Oleh</label>
                                <div class="fw-semibold">{{ $kejadian->petugas->name ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 rounded" style="background: #f8f9fa;">
                                <label class="text-muted small mb-0">Waktu Laporan</label>
                                <div class="fw-semibold">{{ $kejadian->created_at->translatedFormat('d M Y H:i') }}</div>
                            </div>
                        </div>
                        @if($kejadian->lokasi_koordinat)
                        <div class="col-md-12">
                            <div class="p-2 rounded" style="background: #f8f9fa;">
                                <label class="text-muted small mb-0">Koordinat</label>
                                <div class="fw-semibold">{{ $kejadian->lokasi_koordinat }}</div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label class="fw-semibold mb-2" style="color: var(--primary-color);">Deskripsi Kejadian</label>
                        <div class="p-3 rounded" style="background: #f8f9fa; border-left: 3px solid #dc3545;">
                            {{ $kejadian->deskripsi_progress ?? $kejadian->deskripsi ?? 'Tidak ada deskripsi' }}
                        </div>
                    </div>

                    <!-- Foto -->
                    @if($kejadian->foto_path)
                        <div class="mb-4">
                            <label class="fw-semibold mb-2" style="color: var(--primary-color);">Foto Dokumentasi</label>
                            <div>
                                <img src="{{ asset('storage/' . $kejadian->foto_path) }}" 
                                     alt="Foto kejadian" 
                                     class="img-fluid rounded" 
                                     style="max-height: 300px; width: auto;">
                            </div>
                        </div>
                    @endif

                    <!-- Tombol Aksi Admin -->
                    <div class="d-flex gap-2 mt-4 flex-wrap">
                        <a href="{{ route('admin.kejadian-darurat.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                        @if($kejadian->status == 'pending')
                            <form action="{{ route('admin.kejadian-darurat.proses', $kejadian->id) }}" 
                                  method="POST" 
                                  style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-info">
                                    <i class="bi bi-arrow-clockwise me-1"></i>
                                    Proses
                                </button>
                            </form>
                        @endif
                        @if($kejadian->status == 'diproses')
                            <form action="{{ route('admin.kejadian-darurat.selesai', $kejadian->id) }}" 
                                  method="POST" 
                                  style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check2 me-1"></i>
                                    Selesai
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection