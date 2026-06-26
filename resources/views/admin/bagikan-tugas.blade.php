@extends('layouts.app')

@section('title', 'Bagikan Tugas')
@section('page-title', 'Bagikan Tugas')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.kegiatan.index') }}">Semua Kegiatan</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.kegiatan.detail', $kegiatan->id) }}">Detail Kegiatan</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Bagikan Tugas</li>
@endsection

@section('content')
    <x-alert />

    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 p-3 px-4">
            <h6 class="mb-0 fw-semibold" style="color: var(--primary-color);">
                <i class="bi bi-person-plus me-2" style="color: var(--secondary-color);"></i>Bagikan Tugas
            </h6>
            <p class="mb-0 text-muted small" style="font-size: 0.72rem;">
                Kegiatan: {{ $kegiatan->nama_kegiatan }}
            </p>
        </div>

        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.tugas.simpan', $kegiatan->id) }}">
                @csrf

                <div class="mb-3">
                    <label for="petugas_id" class="form-label fw-semibold" style="font-size: 0.82rem; color: var(--primary-color);">
                        Pilih Petugas <span class="text-danger">*</span>
                    </label>
                    <select name="petugas_id" id="petugas_id" class="form-select @error('petugas_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Petugas --</option>
                        @foreach($petugasTersedia as $petugas)
                            <option value="{{ $petugas->id }}" {{ old('petugas_id') == $petugas->id ? 'selected' : '' }}>
                                {{ $petugas->name }} - {{ $petugas->jabatan ?? 'Petugas' }}
                            </option>
                        @endforeach
                    </select>
                    @error('petugas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if($petugasTersedia->isEmpty())
                        <div class="text-muted small mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Semua petugas sudah ditugaskan pada kegiatan ini.
                        </div>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" style="border-radius: 8px; font-weight: 600; padding: 8px 28px;" {{ $petugasTersedia->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-save me-1"></i>Bagikan Tugas
                    </button>
                    <a href="{{ route('admin.kegiatan.detail', $kegiatan->id) }}" class="btn btn-outline-secondary" style="border-radius: 8px;">
                        <i class="bi bi-arrow-left me-1"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection