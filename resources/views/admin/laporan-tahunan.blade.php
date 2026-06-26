@extends('layouts.app')

@section('title', 'Laporan Tahunan')
@section('page-title', 'Laporan Tahunan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Laporan Tahunan</li>
@endsection

@section('content')
    <x-alert />

    <!-- Filter -->
    <div class="card content-card mb-4 border-0 shadow-sm">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('admin.laporan.tahunan') }}" class="d-flex flex-wrap align-items-center gap-2">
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
                <a href="{{ route('admin.laporan.tahunan.pdf', ['tahun' => $tahun]) }}" 
                   class="btn btn-danger" style="border-radius: 6px; margin-top: 18px;">
                    <i class="bi bi-file-pdf me-1"></i>PDF
                </a>
            </form>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row g-3 g-xl-4 mb-5">
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.kegiatan.index') }}?tahun={{ $tahun }}" 
               class="text-decoration-none d-block">
                <x-stat-card icon="bi-clipboard-data" 
                             judul="Total Kegiatan" 
                             :angka="array_sum(array_column($rekapBulanan, 'total_kegiatan'))" 
                             warna="#1A3B5C" 
                             keterangan="Seluruh data kegiatan tahun {{ $tahun }}" />
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.kegiatan.index') }}?status=selesai&tahun={{ $tahun }}" 
               class="text-decoration-none d-block">
                <x-stat-card icon="bi-check-circle" 
                             judul="Kegiatan Selesai" 
                             :angka="array_sum(array_column($rekapBulanan, 'kegiatan_selesai'))" 
                             warna="#27AE60" 
                             keterangan="Kegiatan telah diselesaikan" />
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.kegiatan.index') }}?status=dalam_proses&tahun={{ $tahun }}" 
               class="text-decoration-none d-block">
                <x-stat-card icon="bi-arrow-repeat" 
                             judul="Kegiatan Berjalan" 
                             :angka="$rekapStatus['dalam_proses'] ?? 0" 
                             warna="#F39C12" 
                             keterangan="Sedang dalam proses" />
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('admin.laporan.bulanan') }}?tahun={{ $tahun }}" 
               class="text-decoration-none d-block">
                <x-stat-card icon="bi-file-earmark-text" 
                             judul="Total Laporan" 
                             :angka="array_sum(array_column($rekapBulanan, 'total_laporan'))" 
                             warna="#3498DB" 
                             keterangan="Laporan yang dibuat" />
            </a>
        </div>
    </div>

    <!-- Tabel Rekap Bulanan -->
    <div class="card content-card border-0 shadow-sm mt-4">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
            <div>
                <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                    <i class="bi bi-calendar3 me-2" style="color: var(--secondary-color);"></i>
                    Rekap Bulanan Tahun {{ $tahun }}
                </h6>
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Rekapitulasi kegiatan per bulan</p>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                <i class="bi bi-list-check me-1"></i>Total: {{ array_sum(array_column($rekapBulanan, 'total_kegiatan')) }}
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Bulan</th>
                            <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Total Kegiatan</th>
                            <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Kegiatan Selesai</th>
                            <th class="pe-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Total Laporan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rekapBulanan as $item)
                            <tr style="border-bottom: 1px solid #f5f5f5;">
                                <td class="ps-3 py-2">
                                    <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.82rem;">
                                        {{ $item['bulan'] }}
                                    </span>
                                </td>
                                <td class="py-2">
                                    <span class="fw-bold" style="font-size: 0.85rem; color: #1A3B5C;">
                                        {{ $item['total_kegiatan'] }}
                                    </span>
                                </td>
                                <td class="py-2">
                                    <span class="fw-bold" style="font-size: 0.85rem; color: #198754;">
                                        {{ $item['kegiatan_selesai'] }}
                                    </span>
                                </td>
                                <td class="pe-3 py-2">
                                    <span class="fw-bold" style="font-size: 0.85rem; color: #0DCAF0;">
                                        {{ $item['total_laporan'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection