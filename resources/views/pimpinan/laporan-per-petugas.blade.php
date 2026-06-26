@extends('layouts.app')

@section('title', 'Laporan Per Petugas')
@section('page-title', 'Laporan Per Petugas')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('pimpinan.dashboard') }}">
            <i class="bi bi-house-door me-1"></i>Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Laporan Per Petugas</li>
@endsection

@section('content')
    <x-alert />

    <!-- Filter -->
    <div class="card content-card mb-4 border-0 shadow-sm">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('pimpinan.laporan.per-petugas') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div>
                    <label class="form-label small fw-semibold mb-0" style="color: var(--primary-color);">Petugas</label>
                    <select name="petugas_id" class="form-select form-select-sm" style="width: 180px; border-radius: 6px;">
                        <option value="">-- Pilih Petugas --</option>
                        @foreach($petugasList as $p)
                            <option value="{{ $p->id }}" {{ (isset($selectedPetugas) && $selectedPetugas && $selectedPetugas->id == $p->id) ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-0" style="color: var(--primary-color);">Tahun</label>
                    <select name="tahun" class="form-select form-select-sm" style="width: 120px; border-radius: 6px;">
                        @foreach($tahunList as $t)
                            <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="border-radius: 6px; margin-top: 18px;">
                    <i class="bi bi-search me-1"></i>Tampilkan
                </button>
                @if(isset($selectedPetugas) && $selectedPetugas)
                    <a href="{{ route('pimpinan.laporan.per-petugas.pdf', ['petugas_id' => $selectedPetugas->id, 'tahun' => $tahun]) }}" 
                       class="btn btn-danger" style="border-radius: 6px; margin-top: 18px;">
                        <i class="bi bi-file-pdf me-1"></i>PDF
                    </a>
                @endif
            </form>
        </div>
    </div>

    @if(isset($selectedPetugas) && $selectedPetugas)
        <!-- Statistik -->
        <div class="row g-3 g-xl-4 mb-4">
            <div class="col-12 col-sm-6 col-xl-4">
                <x-stat-card icon="bi-person" judul="Nama Petugas" :angka="$selectedPetugas->name" warna="#1A3B5C" keterangan="Petugas yang dipilih" :url="route('pimpinan.monitoring')" />
            </div>
            <div class="col-12 col-sm-6 col-xl-4">
                <x-stat-card icon="bi-file-earmark-text" judul="Total Laporan" :angka="$totalLaporan" warna="#3498DB" keterangan="Laporan yang dibuat" :url="route('pimpinan.monitoring')" />
            </div>
            <div class="col-12 col-sm-6 col-xl-4">
                <x-stat-card icon="bi-list-check" judul="Kegiatan Dikerjakan" :angka="$kegiatanDikerjakan" warna="#F39C12" keterangan="Tugas yang diterima" :url="route('pimpinan.monitoring')" />
            </div>
        </div>

        <!-- Tabel Laporan -->
        <div class="card content-card border-0 shadow-sm">
            <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
                <div>
                    <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                        <i class="bi bi-file-earmark-text me-2" style="color: var(--secondary-color);"></i>
                        Laporan {{ $selectedPetugas->name }} - Tahun {{ $tahun }}
                    </h6>
                    <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Semua laporan yang dibuat oleh {{ $selectedPetugas->name }}</p>
                </div>
                <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                    <i class="bi bi-file-earmark-text me-1"></i>Total: {{ $laporans->count() }}
                </span>
            </div>

            <div class="card-body p-0">
                @if ($laporans->isEmpty())
                    <x-empty-state judul="Tidak ada laporan" pesan="Belum ada laporan dari {{ $selectedPetugas->name }} pada tahun {{ $tahun }}." icon="bi-file-earmark-text" />
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Kegiatan</th>
                                    <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Foto</th>
                                    <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Deskripsi</th>
                                    <th class="pe-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($laporans as $laporan)
                                    <tr style="border-bottom: 1px solid #f5f5f5;">
                                        <td class="ps-3 py-2">
                                            <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.82rem;">
                                                {{ $laporan->kegiatan->nama_kegiatan }}
                                            </span>
                                            <div class="text-muted" style="font-size: 0.65rem; margin-top: 1px;">
                                                <i class="bi bi-tag me-1"></i>{{ $laporan->kegiatan->jenis_kegiatan }}
                                            </div>
                                        </td>
                                        <td class="py-2">
                                            @if ($laporan->foto_path)
                                                <a href="{{ asset('storage/' . $laporan->foto_path) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $laporan->foto_path) }}" 
                                                         alt="Foto" 
                                                         style="width: 45px; height: 45px; object-fit: cover; border-radius: 6px; border: 1px solid #e9ecef;">
                                                </a>
                                            @else
                                                <span class="text-muted" style="font-size: 0.7rem;">-</span>
                                            @endif
                                        </td>
                                        <td class="py-2">
                                            <span style="font-size: 0.78rem;">{{ Str::limit($laporan->deskripsi_progress, 80) }}</span>
                                        </td>
                                        <td class="pe-3 py-2">
                                            <span class="badge" style="font-size: 0.68rem; padding: 3px 10px; font-weight: 500; background-color: #f0f0f0; color: #555; border-radius: 4px;">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                {{ $laporan->tanggal_laporan->translatedFormat('d M Y') }}
                                            </span>
                                            <div class="text-muted" style="font-size: 0.6rem; margin-top: 2px;">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ $laporan->created_at->translatedFormat('H:i') }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="card content-card border-0 shadow-sm">
            <div class="card-body p-5 text-center">
                <div style="font-size: 48px; opacity: 0.2; margin-bottom: 16px;">👤</div>
                <h5 style="color: var(--primary-color);">Pilih Petugas</h5>
                <p class="text-muted">Silakan pilih petugas dari filter di atas untuk melihat laporannya.</p>
            </div>
        </div>
    @endif
@endsection