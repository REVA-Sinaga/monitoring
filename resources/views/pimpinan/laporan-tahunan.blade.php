@extends('layouts.app')

@section('title', 'Laporan Tahunan')
@section('page-title', 'Laporan Tahunan')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('pimpinan.dashboard') }}">
            <i class="bi bi-house-door me-1"></i>Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Laporan Tahunan</li>
@endsection

@section('content')
    <x-alert />

    <!-- Filter -->
    <div class="card content-card mb-4 border-0 shadow-sm">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('pimpinan.laporan.tahunan') }}" class="d-flex flex-wrap align-items-center gap-2">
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
                <a href="{{ route('pimpinan.laporan.tahunan.pdf', ['tahun' => $tahun]) }}" 
                   class="btn btn-danger" style="border-radius: 6px; margin-top: 18px;">
                    <i class="bi bi-file-pdf me-1"></i>PDF
                </a>
            </form>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <x-stat-card icon="bi-clipboard-data" judul="Total Kegiatan" :angka="isset($rekapBulanan) ? array_sum(array_column($rekapBulanan, 'total_kegiatan')) : 0" warna="#1A3B5C" keterangan="Seluruh data kegiatan" :url="route('pimpinan.monitoring')" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-stat-card icon="bi-check-circle" judul="Kegiatan Selesai" :angka="isset($rekapBulanan) ? array_sum(array_column($rekapBulanan, 'kegiatan_selesai')) : 0" warna="#27AE60" keterangan="Kegiatan telah diselesaikan" :url="route('pimpinan.monitoring', ['status' => 'selesai'])" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-stat-card icon="bi-file-earmark-text" judul="Total Laporan" :angka="isset($rekapBulanan) ? array_sum(array_column($rekapBulanan, 'total_laporan')) : 0" warna="#3498DB" keterangan="Laporan yang dibuat" :url="route('pimpinan.monitoring')" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-stat-card icon="bi-tag" judul="Jenis Kegiatan" :angka="isset($rekapJenis) ? array_sum($rekapJenis) : 0" warna="#F39C12" keterangan="Total semua jenis" :url="route('pimpinan.monitoring')" />
        </div>
    </div>

    <!-- Rekap Bulanan -->
    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
            <div>
                <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                    <i class="bi bi-calendar3 me-2" style="color: var(--secondary-color);"></i>
                    Rekap Tahunan {{ $tahun }}
                </h6>
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Rekapitulasi kegiatan dan laporan per bulan</p>
            </div>
        </div>

        <div class="card-body p-0">
            @if(isset($rekapBulanan) && !empty($rekapBulanan))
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
                            @foreach ($rekapBulanan as $item)
                                <tr style="border-bottom: 1px solid #f5f5f5;">
                                    <td class="ps-3 py-2">
                                        <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.82rem;">
                                            {{ $item['bulan'] }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        <span class="badge" style="font-size: 0.68rem; padding: 3px 10px; font-weight: 500; background-color: #e9ecef; color: #555; border-radius: 4px;">
                                            {{ $item['total_kegiatan'] }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        <span class="badge" style="font-size: 0.68rem; padding: 3px 10px; font-weight: 500; background-color: #d1e7dd; color: #0f6848; border-radius: 4px;">
                                            {{ $item['kegiatan_selesai'] }}
                                        </span>
                                    </td>
                                    <td class="pe-3 py-2">
                                        <span class="badge" style="font-size: 0.68rem; padding: 3px 10px; font-weight: 500; background-color: #cff4fc; color: #055160; border-radius: 4px;">
                                            {{ $item['total_laporan'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty-state judul="Tidak ada data" pesan="Belum ada data untuk tahun {{ $tahun }}." icon="bi-calendar3" />
            @endif
        </div>
    </div>

    <!-- Rekap Jenis & Status -->
    @if(isset($rekapJenis) && isset($rekapStatus))
    <div class="row g-4 mt-3">
        <div class="col-md-6">
            <div class="card content-card border-0 shadow-sm">
                <div class="card-header bg-white border-0 p-3 px-4">
                    <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                        <i class="bi bi-tag me-2" style="color: var(--secondary-color);"></i>Rekap Jenis Kegiatan
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Jenis</th>
                                    <th class="pe-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-3 py-2">Survey</td>
                                    <td class="pe-3 py-2">{{ $rekapJenis['survey'] ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-3 py-2">Pemantauan</td>
                                    <td class="pe-3 py-2">{{ $rekapJenis['pemantauan'] ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-3 py-2">Pemeliharaan</td>
                                    <td class="pe-3 py-2">{{ $rekapJenis['pemeliharaan'] ?? 0 }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card content-card border-0 shadow-sm">
                <div class="card-header bg-white border-0 p-3 px-4">
                    <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                        <i class="bi bi-circle me-2" style="color: var(--secondary-color);"></i>Rekap Status Kegiatan
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Status</th>
                                    <th class="pe-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-3 py-2">Direncanakan</td>
                                    <td class="pe-3 py-2">{{ $rekapStatus['direncanakan'] ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-3 py-2">Siap Dikerjakan</td>
                                    <td class="pe-3 py-2">{{ $rekapStatus['siap_dikerjakan'] ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-3 py-2">Dalam Proses</td>
                                    <td class="pe-3 py-2">{{ $rekapStatus['dalam_proses'] ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-3 py-2">Selesai</td>
                                    <td class="pe-3 py-2">{{ $rekapStatus['selesai'] ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-3 py-2">Ditolak</td>
                                    <td class="pe-3 py-2">{{ $rekapStatus['ditolak'] ?? 0 }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection