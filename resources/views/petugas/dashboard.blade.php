@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Petugas')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Ringkasan</li>
@endsection

@section('content')
    <x-alert />

    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <x-stat-card icon="bi-clipboard-check" judul="Total Tugas" :angka="$statistik['total']" warna="#1A3B5C" keterangan="Seluruh tugas yang diterima" :url="route('petugas.tugas.index')" />
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <x-stat-card icon="bi-arrow-repeat" judul="Sedang Dikerjakan" :angka="$statistik['dikerjakan']" warna="#F39C12" keterangan="Tugas dalam proses" :url="route('petugas.tugas.index', ['status' => 'diterima'])" />
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <x-stat-card icon="bi-check-circle" judul="Tugas Selesai" :angka="$statistik['selesai']" warna="#27AE60" keterangan="Tugas telah diselesaikan" :url="route('petugas.tugas.index', ['status' => 'selesai'])" />
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-8">
            <div class="card content-card h-100">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-4 pb-2">
                    <div>
                        <h5 class="mb-1 fw-bold" style="color: var(--primary-color);">
                            Tugas Per Bulan
                        </h5>
                        <p class="mb-0 text-muted small">Jumlah tugas berdasarkan tanggal diterima tahun {{ $tahun }}</p>
                    </div>
                    <span class="badge rounded-pill px-3 py-2" style="color: #1A3B5C; background-color: #E8F3FA;">
                        {{ $tahun }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <div style="position: relative; min-height: 310px;">
                        <canvas id="monthlyTaskChart" aria-label="Grafik tugas per bulan" role="img"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card content-card h-100">
                <div class="card-header bg-white border-0 p-4 pb-2">
                    <h5 class="mb-1 fw-bold" style="color: var(--primary-color);">
                        Status Tugas
                    </h5>
                    <p class="mb-0 text-muted small">Komposisi status tugas Anda</p>
                </div>
                <div class="card-body p-4">
                    <div class="mx-auto" style="position: relative; max-width: 310px; min-height: 260px;">
                        <canvas id="taskStatusChart" aria-label="Grafik distribusi status tugas" role="img"></canvas>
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
        <div class="col-12">
            <div class="card content-card">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-4 pb-3">
                    <div>
                        <h5 class="mb-1 fw-bold" style="color: var(--primary-color);">
                            Tugas Sedang Dikerjakan
                        </h5>
                        <p class="mb-0 text-muted small">Tugas yang sedang aktif</p>
                    </div>
                    <a href="{{ route('petugas.tugas.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>

                <div class="card-body p-0">
                    @if ($tugasAktif->isEmpty())
                        <x-empty-state judul="Tidak ada tugas aktif" pesan="Tugas yang diterima akan tampil di bagian ini." icon="bi-list-check" />
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" style="min-width: 200px;">Nama Kegiatan</th>
                                        <th style="min-width: 150px;">Lokasi</th>
                                        <th style="min-width: 130px;">Progress</th>
                                        <th style="min-width: 180px;">Deadline</th>
                                        <th class="pe-4 text-center" style="min-width: 160px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tugasAktif as $tugas)
                                        <tr>
                                            <td class="ps-4">
                                                <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.9rem;">
                                                    {{ $tugas->kegiatan->nama_kegiatan }}
                                                </span>
                                                <div class="text-muted small mt-1">
                                                    <i class="bi bi-tag me-1"></i>
                                                    {{ $tugas->kegiatan->jenis_kegiatan }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-muted small">
                                                    <i class="bi bi-geo-alt me-1"></i>
                                                    {{ $tugas->kegiatan->lokasi }}
                                                </span>
                                                <div class="text-muted small mt-1">
                                                    <i class="bi bi-water me-1"></i>
                                                    {{ $tugas->kegiatan->nama_sungai_wilayah }}
                                                </div>
                                            </td>
                                            <!-- ===== PROGRESS - DIUBAH ===== -->
                                            <td>
                                                @php
                                                    $progress = $tugas->kegiatan->progress ?? 0;
                                                    $progressColor = $progress >= 100 ? 'var(--secondary-color)' : '#DC3545';
                                                @endphp
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress-tugas" style="width: 80px; height: 6px;">
                                                        <div class="progress-bar" style="width: {{ $progress }}%; background-color: {{ $progressColor }};"></div>
                                                    </div>
                                                    <span class="small fw-semibold" style="color: {{ $progressColor }}; min-width: 40px;">
                                                        {{ number_format($progress) }}%
                                                    </span>
                                                </div>
                                            </td>
                                            <!-- ===== SAMPAI SINI ===== -->
                                            <td>
                                                @php
                                                    $sisaHari = $tugas->kegiatan->getSisaHari();
                                                    $deadlineDate = \Carbon\Carbon::parse($tugas->kegiatan->tanggal_selesai);
                                                    $isOverdue = $tugas->kegiatan->isOverdue();
                                                @endphp
                                                <div class="d-flex flex-column">
                                                    @if($tugas->kegiatan->status == 'selesai')
                                                        <span class="text-success small">
                                                            <i class="bi bi-check-circle me-1"></i>Selesai
                                                        </span>
                                                    @elseif($isOverdue)
                                                        <span class="text-danger small fw-bold">
                                                            <i class="bi bi-exclamation-triangle me-1"></i>Terlambat!
                                                        </span>
                                                    @elseif($sisaHari == 0)
                                                        <span class="text-warning small fw-bold">
                                                            <i class="bi bi-clock me-1"></i>Hari ini!
                                                        </span>
                                                    @else
                                                        <span class="{{ $sisaHari <= 3 ? 'text-warning fw-bold' : 'text-muted' }} small">
                                                            <i class="bi bi-clock me-1"></i>
                                                            {{ $sisaHari }} hari tersisa
                                                        </span>
                                                    @endif
                                                    <span class="text-muted small mt-1">
                                                        <i class="bi bi-calendar3 me-1"></i>
                                                        {{ $deadlineDate->translatedFormat('d F Y') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="pe-4 text-center">
                                                <div class="d-flex gap-2 justify-content-center flex-wrap">
                                                    <a href="{{ route('petugas.laporan.create', $tugas->id) }}" 
                                                       class="btn btn-sm btn-primary" 
                                                       style="padding: 4px 14px; font-size: 0.75rem; border-radius: 6px;">
                                                        <i class="bi bi-plus-circle me-1"></i> Laporan
                                                    </a>
                                                    <a href="{{ route('petugas.kegiatan.detail', $tugas->kegiatan->id) }}" 
                                                       class="btn btn-sm btn-outline-secondary"
                                                       style="padding: 4px 12px; font-size: 0.75rem; border-radius: 6px;">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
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
        </div>
    </div>

    <div class="row g-4 mt-3">
        <div class="col-12 col-xl-7">
            <div class="card content-card">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-4 pb-3">
                    <div>
                        <h5 class="mb-1 fw-bold" style="color: var(--primary-color);">
                            Laporan Terbaru
                        </h5>
                        <p class="mb-0 text-muted small">Lima laporan terakhir yang dibuat</p>
                    </div>
                    <a href="{{ route('petugas.laporan.riwayat') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>

                <div class="card-body p-0">
                    @if ($laporanTerbaru->isEmpty())
                        <x-empty-state judul="Belum ada laporan" pesan="Laporan yang dibuat akan tampil di bagian ini." icon="bi-file-earmark-text" />
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" style="min-width: 200px;">Kegiatan</th>
                                        <th style="min-width: 150px;">Foto</th>
                                        <th class="pe-4" style="min-width: 130px;">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($laporanTerbaru as $laporan)
                                        <tr>
                                            <td class="ps-4">
                                                <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.9rem;">
                                                    {{ $laporan->kegiatan->nama_kegiatan }}
                                                </span>
                                                <div class="text-muted small mt-1">
                                                    <i class="bi bi-file-text me-1"></i>
                                                    {{ Str::limit($laporan->deskripsi_progress, 50) }}
                                                </div>
                                            </td>
                                            <td>
                                                @if ($laporan->foto_path)
                                                    <a href="{{ asset('storage/' . $laporan->foto_path) }}" target="_blank" 
                                                       class="d-inline-block" style="position: relative;">
                                                        <img src="{{ asset('storage/' . $laporan->foto_path) }}" 
                                                             alt="Foto Laporan" 
                                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #e9ecef;">
                                                        <span class="position-absolute top-0 end-0 bg-primary text-white rounded-circle" 
                                                              style="width: 18px; height: 18px; font-size: 0.5rem; display: flex; align-items: center; justify-content: center; transform: translate(6px, -6px);">
                                                            <i class="bi bi-eye"></i>
                                                        </span>
                                                    </a>
                                                @else
                                                    <span class="text-muted small">
                                                        <i class="bi bi-image"></i> Tidak ada
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="pe-4">
                                                <span class="badge text-bg-light border" style="font-size: 0.75rem; padding: 4px 12px;">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ $laporan->tanggal_laporan->translatedFormat('d M Y') }}
                                                </span>
                                                <div class="text-muted small mt-1">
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
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .progress-tugas {
            height: 6px;
            border-radius: 10px;
            background-color: #e9ecef;
            overflow: hidden;
            flex-shrink: 0;
        }
        .progress-tugas .progress-bar {
            height: 100%;
            border-radius: 10px;
            transition: width 0.6s ease;
            font-size: 0;
        }
        .text-success { color: #198754 !important; }
        .text-danger { color: #DC3545 !important; }
        .text-warning { color: #F39C12 !important; }
        .text-muted { color: #6c757d !important; }
        .fw-bold { font-weight: 700 !important; }
        .table thead th {
            background-color: #f8fafc;
            color: var(--primary-color);
            font-weight: 700;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 2px solid rgba(26, 59, 92, 0.06);
            padding: 10px 14px;
            white-space: nowrap;
        }
        .table tbody td {
            padding: 12px 14px;
            vertical-align: middle;
            border-bottom: 1px solid rgba(0, 0, 0, 0.03);
            font-size: 0.82rem;
        }
        .table tbody tr:hover {
            background-color: #f8fafc;
        }
        @media (max-width: 767.98px) {
            .table thead th,
            .table tbody td {
                padding: 8px 10px;
                font-size: 0.75rem;
            }
            .table thead th {
                font-size: 0.6rem;
            }
            .table tbody td img {
                width: 40px;
                height: 40px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const monthlyData = @json($grafikBulanan);
            const statusData = @json($distribusiStatus);
            const primaryColor = '#1A3B5C';
            const secondaryColor = '#3498DB';

            Chart.defaults.font.family = '"Segoe UI", Tahoma, Geneva, Verdana, sans-serif';
            Chart.defaults.color = '#7F8C8D';

            new Chart(document.getElementById('monthlyTaskChart'), {
                type: 'bar',
                data: {
                    labels: monthlyData.map(item => item.label),
                    datasets: [{
                        label: 'Jumlah Tugas',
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
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: context => `${context.parsed.y} tugas`
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, stepSize: 1 },
                            grid: { color: 'rgba(127, 140, 141, 0.13)' },
                            border: { display: false }
                        }
                    }
                }
            });

            new Chart(document.getElementById('taskStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: statusData.map(item => item.label),
                    datasets: [{
                        data: statusData.map(item => item.jumlah),
                        backgroundColor: ['#7F8C8D', '#3498DB', '#27AE60'],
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
                                label: context => `${context.label}: ${context.parsed} tugas`
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush