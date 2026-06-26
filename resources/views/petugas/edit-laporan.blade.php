@extends('layouts.app')

@section('title', 'Edit Laporan')
@section('page-title', 'Edit Laporan')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('petugas.tugas.index') }}">
            Daftar Tugas
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('petugas.kegiatan.detail', $kegiatan->id) }}">
            Detail Kegiatan
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Edit Laporan</li>
@endsection

@section('content')
    <x-alert />

    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 p-3 px-4">
            <h6 class="mb-0 fw-semibold" style="color: var(--primary-color);">
                <i class="bi bi-pencil-square me-2" style="color: var(--secondary-color);"></i>Edit Laporan
            </h6>
            <p class="mb-0 text-muted small" style="font-size: 0.72rem;">
                {{ $kegiatan->nama_kegiatan }}
            </p>
        </div>

        <div class="card-body p-4">
            <form method="POST" action="{{ route('petugas.laporan.update', $laporan->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Informasi Kegiatan -->
                <div class="bg-light rounded-3 p-3 mb-4">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <span class="text-muted small">Kegiatan</span>
                            <div class="fw-semibold">{{ $kegiatan->nama_kegiatan }}</div>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small">Jenis</span>
                            <div class="fw-semibold text-capitalize">{{ $kegiatan->jenis_kegiatan }}</div>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small">Tanggal Laporan</span>
                            <div class="fw-semibold">{{ $laporan->tanggal_laporan->translatedFormat('d F Y') }}</div>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small">Status Kegiatan</span>
                            <div class="fw-semibold">
                                @php
                                    $statusColors = [
                                        'direncanakan' => '#6c757d',
                                        'siap_dikerjakan' => '#0DCAF0',
                                        'dalam_proses' => '#FFC107',
                                        'selesai' => '#198754',
                                        'ditolak' => '#DC3545',
                                    ];
                                    $color = $statusColors[$kegiatan->status] ?? '#6c757d';
                                    $label = ucfirst(str_replace('_', ' ', $kegiatan->status));
                                @endphp
                                <span style="color: {{ $color }};">{{ $label }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Foto Saat Ini -->
                @if($laporan->foto_path)
                    <div class="mb-3">
                        <span class="text-muted small">Foto Saat Ini</span>
                        <div class="mt-1">
                            <img src="{{ asset('storage/' . $laporan->foto_path) }}" 
                                 alt="Foto Laporan" 
                                 style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #e9ecef;">
                        </div>
                    </div>
                @endif

                <div class="row g-3">
                    <!-- Foto Baru -->
                    <div class="col-12">
                        <label for="foto_path" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Ganti Foto <span class="text-muted small">(opsional, maks 5MB)</span>
                        </label>
                        <input type="file" name="foto_path" id="foto_path" 
                               class="form-control @error('foto_path') is-invalid @enderror" 
                               accept="image/*">
                        <small class="text-muted" style="font-size: 0.65rem;">Format: JPG, PNG, JPEG</small>
                        @error('foto_path')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="col-12">
                        <label for="deskripsi_progress" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Deskripsi Progress <span class="text-danger">*</span>
                        </label>
                        <textarea name="deskripsi_progress" id="deskripsi_progress" 
                                  class="form-control @error('deskripsi_progress') is-invalid @enderror" 
                                  rows="5" 
                                  placeholder="Jelaskan progress yang telah dilakukan..." required>{{ old('deskripsi_progress', $laporan->deskripsi_progress) }}</textarea>
                        @error('deskripsi_progress')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary" style="border-radius: 8px; font-weight: 600; padding: 8px 28px;">
                        <i class="bi bi-save me-1"></i>Update Laporan
                    </button>
                    <a href="{{ route('petugas.kegiatan.detail', $kegiatan->id) }}" class="btn btn-outline-secondary" style="border-radius: 8px;">
                        <i class="bi bi-arrow-left me-1"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection