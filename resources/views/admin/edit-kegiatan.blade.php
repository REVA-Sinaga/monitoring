@extends('layouts.app')

@section('title', 'Edit Kegiatan')
@section('page-title', 'Edit Kegiatan')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.kegiatan.index') }}">
            Semua Kegiatan
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.kegiatan.detail', $kegiatan->id) }}">
            Detail Kegiatan
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Edit Kegiatan</li>
@endsection

@section('content')
    <x-alert />

    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 p-3 px-4">
            <h6 class="mb-0 fw-semibold" style="color: var(--primary-color);">
                <i class="bi bi-pencil-square me-2" style="color: var(--secondary-color);"></i>Edit Kegiatan
            </h6>
            <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Ubah data kegiatan lapangan</p>
        </div>

        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.kegiatan.update', $kegiatan->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Nama Kegiatan -->
                    <div class="col-12">
                        <label for="nama_kegiatan" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Nama Kegiatan <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="nama_kegiatan" id="nama_kegiatan" 
                               class="form-control @error('nama_kegiatan') is-invalid @enderror" 
                               value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" 
                               placeholder="Masukkan nama kegiatan" required>
                        @error('nama_kegiatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jenis Kegiatan -->
                    <div class="col-12 col-md-6">
                        <label for="jenis_kegiatan" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Jenis Kegiatan <span class="text-danger">*</span>
                        </label>
                        <select name="jenis_kegiatan" id="jenis_kegiatan" 
                                class="form-select @error('jenis_kegiatan') is-invalid @enderror" required>
                            <option value="survey" {{ old('jenis_kegiatan', $kegiatan->jenis_kegiatan) == 'survey' ? 'selected' : '' }}>Survey</option>
                            <option value="pemantauan" {{ old('jenis_kegiatan', $kegiatan->jenis_kegiatan) == 'pemantauan' ? 'selected' : '' }}>Pemantauan</option>
                            <option value="pemeliharaan" {{ old('jenis_kegiatan', $kegiatan->jenis_kegiatan) == 'pemeliharaan' ? 'selected' : '' }}>Pemeliharaan</option>
                        </select>
                        @error('jenis_kegiatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Sungai/Wilayah -->
                    <div class="col-12 col-md-6">
                        <label for="nama_sungai_wilayah" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Nama Sungai / Wilayah <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="nama_sungai_wilayah" id="nama_sungai_wilayah" 
                               class="form-control @error('nama_sungai_wilayah') is-invalid @enderror" 
                               value="{{ old('nama_sungai_wilayah', $kegiatan->nama_sungai_wilayah) }}" 
                               placeholder="Masukkan nama sungai atau wilayah" required>
                        @error('nama_sungai_wilayah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Lokasi -->
                    <div class="col-12 col-md-6">
                        <label for="lokasi" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Lokasi <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="lokasi" id="lokasi" 
                               class="form-control @error('lokasi') is-invalid @enderror" 
                               value="{{ old('lokasi', $kegiatan->lokasi) }}" 
                               placeholder="Masukkan lokasi kegiatan" required>
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kecamatan -->
                    <div class="col-12 col-md-6">
                        <label for="kecamatan" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Kecamatan
                        </label>
                        <input type="text" name="kecamatan" id="kecamatan" 
                               class="form-control @error('kecamatan') is-invalid @enderror" 
                               value="{{ old('kecamatan', $kegiatan->kecamatan) }}" 
                               placeholder="Masukkan kecamatan">
                        @error('kecamatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kabupaten -->
                    <div class="col-12 col-md-6">
                        <label for="kabupaten" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Kabupaten
                        </label>
                        <input type="text" name="kabupaten" id="kabupaten" 
                               class="form-control @error('kabupaten') is-invalid @enderror" 
                               value="{{ old('kabupaten', $kegiatan->kabupaten) }}" 
                               placeholder="Masukkan kabupaten">
                        @error('kabupaten')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Koordinat -->
                    <div class="col-12 col-md-6">
                        <label for="koordinat" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Koordinat
                        </label>
                        <input type="text" name="koordinat" id="koordinat" 
                               class="form-control @error('koordinat') is-invalid @enderror" 
                               value="{{ old('koordinat', $kegiatan->koordinat) }}" 
                               placeholder="Contoh: 2.9211000, 99.6989000">
                        <small class="text-muted" style="font-size: 0.65rem;">Format: lintang, bujur</small>
                        @error('koordinat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="col-12 col-md-6">
                        <label for="tanggal_mulai" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Tanggal Mulai <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" 
                               class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                               value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai->format('Y-m-d')) }}" required>
                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Selesai -->
                    <div class="col-12 col-md-6">
                        <label for="tanggal_selesai" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Tanggal Selesai <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" 
                               class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                               value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai->format('Y-m-d')) }}" required>
                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Target Selesai -->
                    <div class="col-12 col-md-6">
                        <label for="target_selesai" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Target Selesai
                        </label>
                        <input type="date" name="target_selesai" id="target_selesai" 
                               class="form-control @error('target_selesai') is-invalid @enderror" 
                               value="{{ old('target_selesai', optional($kegiatan->target_selesai)->format('Y-m-d')) }}">
                        @error('target_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="col-12">
                        <label for="deskripsi" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                            Deskripsi
                        </label>
                        <textarea name="deskripsi" id="deskripsi" 
                                  class="form-control @error('deskripsi') is-invalid @enderror" 
                                  rows="4" 
                                  placeholder="Masukkan deskripsi kegiatan">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary" style="border-radius: 8px; font-weight: 600; padding: 8px 28px;">
                        <i class="bi bi-save me-1"></i>Update
                    </button>
                    <a href="{{ route('admin.kegiatan.detail', $kegiatan->id) }}" class="btn btn-outline-secondary" style="border-radius: 8px;">
                        <i class="bi bi-arrow-left me-1"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection