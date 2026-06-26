@extends('layouts.app')

@section('title', 'Laporan Bulanan')
@section('page-title', 'Laporan Bulanan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Laporan Bulanan</li>
@endsection

@section('content')
    <x-alert />

    <!-- Filter -->
    <div class="card content-card mb-4 border-0 shadow-sm">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('admin.laporan.bulanan') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="d-flex gap-2">
                    <div>
                        <label class="form-label small fw-semibold mb-0" style="color: var(--primary-color);">Tahun</label>
                        <select name="tahun" class="form-select form-select-sm" style="width: 120px; border-radius: 6px;">
                            @foreach($tahunList as $t)
                                <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold mb-0" style="color: var(--primary-color);">Bulan</label>
                        <select name="bulan" class="form-select form-select-sm" style="width: 130px; border-radius: 6px;">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                    {{ Carbon\Carbon::createFromDate(null, $m, 1)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="border-radius: 6px; margin-top: 18px;">
                    <i class="bi bi-search me-1"></i>Tampilkan
                </button>
                <a href="{{ route('admin.laporan.bulanan.pdf', ['tahun' => $tahun, 'bulan' => $bulan]) }}" 
                   class="btn btn-danger" style="border-radius: 6px; margin-top: 18px;">
                    <i class="bi bi-file-pdf me-1"></i>PDF
                </a>
            </form>
        </div>
    </div>

<!-- Statistik -->
<div class="row g-3 g-xl-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <x-stat-card icon="bi-clipboard-data" judul="Total Kegiatan" :angka="$kegiatans->count()" warna="#1A3B5C" keterangan="Seluruh data kegiatan" :url="route('admin.kegiatan.index')" />
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <x-stat-card icon="bi-check-circle" judul="Kegiatan Selesai" :angka="$kegiatans->where('status', 'selesai')->count()" warna="#27AE60" keterangan="Kegiatan telah diselesaikan" :url="route('admin.kegiatan.index', ['status' => 'selesai'])" />
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <x-stat-card icon="bi-arrow-repeat" judul="Kegiatan Berjalan" :angka="$kegiatans->where('status', 'dalam_proses')->count()" warna="#F39C12" keterangan="Sedang dalam proses" :url="route('admin.kegiatan.index', ['status' => 'dalam_proses'])" />
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <x-stat-card icon="bi-file-earmark-text" judul="Total Laporan" :angka="$laporans->count()" warna="#3498DB" keterangan="Laporan yang dibuat" :url="route('admin.kegiatan.index')" />
    </div>
</div>

    <!-- Tabel Kegiatan -->
    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
            <div>
                <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                    <i class="bi bi-calendar-month me-2" style="color: var(--secondary-color);"></i>
                    Laporan Bulan {{ $namaBulan }} {{ $tahun }}
                </h6>
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Daftar kegiatan dan laporan pada bulan {{ $namaBulan }}</p>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                <i class="bi bi-list-check me-1"></i>Total: {{ $kegiatans->count() }}
            </span>
        </div>

        <div class="card-body p-0">
            @if ($kegiatans->isEmpty())
                <x-empty-state judul="Tidak ada kegiatan" pesan="Belum ada kegiatan pada bulan {{ $namaBulan }} {{ $tahun }}." icon="bi-calendar-month" />
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Nama Kegiatan</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Jenis</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Status</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Laporan</th>
                                <th class="pe-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Tanggal Input</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kegiatans->sortByDesc('created_at') as $kegiatan)
                                <tr style="border-bottom: 1px solid #f5f5f5;">
                                    <td class="ps-3 py-2">
                                        <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.82rem;">
                                            {{ $kegiatan->nama_kegiatan }}
                                        </span>
                                        <div class="text-muted" style="font-size: 0.65rem; margin-top: 1px;">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $kegiatan->lokasi }}
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        <span class="badge" style="font-size: 0.68rem; padding: 3px 10px; font-weight: 500; background-color: #f0f0f0; color: #555; border-radius: 4px;">
                                            {{ $kegiatan->jenis_kegiatan }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        @php
                                            $statusKegiatan = $kegiatan->status;
                                            $statusColors = [
                                                'direncanakan' => 'color: #6c757d;',
                                                'siap_dikerjakan' => 'color: #0DCAF0;',
                                                'dalam_proses' => 'color: #FFC107;',
                                                'selesai' => 'color: #198754;',
                                                'ditolak' => 'color: #DC3545;',
                                            ];
                                            $color = $statusColors[$statusKegiatan] ?? 'color: #6c757d;';
                                            $label = ucfirst(str_replace('_', ' ', $statusKegiatan));
                                        @endphp
                                        <span style="font-weight: 600; font-size: 0.75rem; {{ $color }}">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        <span class="badge" style="font-size: 0.68rem; padding: 3px 10px; font-weight: 500; background-color: #cff4fc; color: #055160; border-radius: 4px;">
                                            {{ $kegiatan->laporans->count() }}
                                        </span>
                                    </td>
                                    <td class="pe-3 py-2">
                                        <span style="font-size: 0.72rem; color: #6c757d;">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $kegiatan->created_at->translatedFormat('d M Y') }}
                                        </span>
                                        <div style="font-size: 0.6rem; color: #adb5bd;">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $kegiatan->created_at->translatedFormat('H:i') }}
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
@endsection