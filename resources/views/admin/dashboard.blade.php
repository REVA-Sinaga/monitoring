@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Ringkasan</li>
@endsection

@section('content')
    <x-alert />

<div class="row g-3 g-xl-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <x-stat-card icon="bi-clipboard-data" judul="Total Kegiatan" :angka="$statistik['total_kegiatan'] ?? 0" warna="#1A3B5C" keterangan="Seluruh data kegiatan" :url="route('admin.kegiatan.index')" />
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <x-stat-card icon="bi-check-circle" judul="Kegiatan Selesai" :angka="$statistik['kegiatan_selesai'] ?? 0" warna="#27AE60" keterangan="Kegiatan telah diselesaikan" :url="route('admin.kegiatan.index', ['status' => 'selesai'])" />
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <x-stat-card icon="bi-arrow-repeat" judul="Kegiatan Berjalan" :angka="$statistik['kegiatan_berjalan'] ?? 0" warna="#F39C12" keterangan="Sedang dalam proses" :url="route('admin.kegiatan.index', ['status' => 'dalam_proses'])" />
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <x-stat-card icon="bi-people" judul="Petugas Aktif" :angka="$statistik['petugas_aktif'] ?? 0" warna="#3498DB" keterangan="Akun dengan role petugas" :url="route('admin.users.index', ['role' => 'petugas'])" />
    </div>
</div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-8">
            <div class="card content-card h-100">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-4 pb-2">
                    <div>
                        <h5 class="mb-1 fw-bold" style="color: var(--primary-color);">
                            Kegiatan Per Bulan
                        </h5>
                        <p class="mb-0 text-muted small">Jumlah kegiatan berdasarkan tanggal mulai tahun {{ $tahun }}</p>
                    </div>
                    <span class="badge rounded-pill px-3 py-2" style="color: #1A3B5C; background-color: #E8F3FA;">
                        {{ $tahun }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <div style="position: relative; min-height: 310px;">
                        <canvas id="monthlyActivityChart" aria-label="Grafik kegiatan per bulan" role="img"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card content-card h-100">
                <div class="card-header bg-white border-0 p-4 pb-2">
                    <h5 class="mb-1 fw-bold" style="color: var(--primary-color);">
                        Distribusi Status
                    </h5>
                    <p class="mb-0 text-muted small">Komposisi status seluruh kegiatan</p>
                </div>
                <div class="card-body p-4">
                    <div class="mx-auto" style="position: relative; max-width: 310px; min-height: 260px;">
                        <canvas id="statusDistributionChart" aria-label="Grafik distribusi status kegiatan" role="img"></canvas>
                    </div>

                    <div class="row g-2 mt-3">
                        @foreach ($distribusiStatus as $status)
                            <div class="col-6">
                                <div class="d-flex align-items-center justify-content-between gap-2 rounded-3 bg-light px-3 py-2">
                                    <span class="text-muted small">{{ $status['label'] }}</span>
                                    <span class="fw-bold" style="color: var(--primary-color);">{{ $status['jumlah'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
<div class="col-12 col-xl-7">
    <div class="card content-card h-100">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-4 pb-3">
            <div>
                <h5 class="mb-1 fw-bold" style="color: var(--primary-color);">
                    Kegiatan Terbaru
                </h5>
                <p class="mb-0 text-muted small">Lima kegiatan yang terakhir ditambahkan</p>
            </div>
            <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-sm btn-outline-primary">
                Lihat Semua
            </a>
        </div>

        <div class="card-body p-0">
            @if ($kegiatanTerbaru->isEmpty())
                <x-empty-state judul="Belum ada kegiatan" pesan="Kegiatan yang dibuat Admin akan tampil di bagian ini." button-text="Buat Kegiatan"
                    :button-url="route('admin.kegiatan.create')" icon="bi-clipboard-plus" />
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Nama Kegiatan</th>
                                <th style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Jenis</th>
                                <th style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Status</th>
                                <th class="pe-4" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Tanggal Input</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kegiatanTerbaru as $kegiatan)
                                <tr>
                                    <td class="ps-4">
                                        <a href="{{ route('admin.kegiatan.detail', $kegiatan->id) }}" 
                                           class="fw-semibold" 
                                           style="color: var(--primary-color); font-size: 0.82rem; text-decoration: none;">
                                            {{ $kegiatan->nama_kegiatan }}
                                        </a>
                                        <div class="text-muted small mt-1" style="font-size: 0.65rem;">
                                            <i class="bi bi-water me-1"></i>{{ $kegiatan->nama_sungai_wilayah }}
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-size: 0.75rem; color: #555; font-weight: 500;">
                                            {{ $kegiatan->jenis_kegiatan }}
                                        </span>
                                    </td>
                                    <td>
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
                                        <span style="font-weight: 600; font-size: 0.75rem; color: {{ $color }};">
                                            {{ $label }}
                                        </span>
                                    </td>
<td class="pe-4">
    <span style="font-size: 0.72rem; color: var(--muted-color);">
        {{ $kegiatan->created_at->translatedFormat('d M Y') }}
    </span>
</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
        <div class="col-12 col-xl-5">
            <div class="card content-card h-100">
                <div class="card-header bg-white border-0 p-4 pb-3">
                    <h5 class="mb-1 fw-bold" style="color: var(--primary-color);">
                        Laporan Terbaru
                    </h5>
                    <p class="mb-0 text-muted small">Lima laporan terakhir dari petugas</p>
                </div>

                <div class="card-body p-0">
                    @if ($laporanTerbaru->isEmpty())
                        <x-empty-state judul="Belum ada laporan" pesan="Laporan lapangan dari petugas akan tampil di bagian ini." icon="bi-file-earmark-text" />
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Petugas</th>
                                        <th>Kegiatan</th>
                                        <th class="pe-4">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($laporanTerbaru as $laporan)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-circle text-white fw-bold"
                                                        style="width: 34px; height: 34px; background-color: var(--secondary-color); font-size: 0.75rem;">
                                                        {{ mb_strtoupper(mb_substr($laporan->petugas->name, 0, 1)) }}
                                                    </span>
                                                    <span class="fw-semibold" style="font-size: 0.85rem; color: var(--primary-color);">
                                                        {{ $laporan->petugas->name }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.kegiatan.detail', $laporan->kegiatan_id) }}" 
                                                   class="fw-semibold" 
                                                   style="font-size: 0.85rem; color: var(--primary-color); text-decoration: none;">
                                                    {{ $laporan->kegiatan->nama_kegiatan }}
                                                </a>
                                            </td>
                                            <td class="pe-4 text-nowrap" style="font-size: 0.82rem; color: var(--muted-color);">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                {{ $laporan->tanggal_laporan->translatedFormat('d M Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const monthlyData = @json($grafikBulanan);
            const statusData = @json($distribusiStatus);
            const primaryColor = '#1A3B5C';
            const secondaryColor = '#3498DB';

            Chart.defaults.font.family = '"Segoe UI", Tahoma, Geneva, Verdana, sans-serif';
            Chart.defaults.color = '#7F8C8D';

            new Chart(document.getElementById('monthlyActivityChart'), {
                type: 'bar',
                data: {
                    labels: monthlyData.map(item => item.label),
                    datasets: [{
                        label: 'Jumlah Kegiatan',
                        data: monthlyData.map(item => item.jumlah),
                        backgroundColor: secondaryColor,
                        borderColor: primaryColor,
                        borderWidth: 1,
                        borderRadius: 7,
                        borderSkipped: false,
                        maxBarThickness: 38
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: context => `${context.parsed.y} kegiatan`
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                stepSize: 1
                            },
                            grid: {
                                color: 'rgba(127, 140, 141, 0.13)'
                            },
                            border: {
                                display: false
                            }
                        }
                    }
                }
            });

            new Chart(document.getElementById('statusDistributionChart'), {
                type: 'doughnut',
                data: {
                    labels: statusData.map(item => item.label),
                    datasets: [{
                        data: statusData.map(item => item.jumlah),
                        backgroundColor: [
                            '#7F8C8D',
                            '#3498DB',
                            '#F1C40F',
                            '#27AE60',
                            '#E74C3C'
                        ],
                        borderColor: '#FFFFFF',
                        borderWidth: 4,
                        hoverOffset: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 8,
                                padding: 14
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: context => `${context.label}: ${context.parsed} kegiatan`
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush