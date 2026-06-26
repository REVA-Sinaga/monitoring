@extends('layouts.app')

@section('title', 'Detail Kegiatan')
@section('page-title', 'Detail Kegiatan')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('petugas.tugas.index') }}">
            Daftar Tugas
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Detail Kegiatan</li>
@endsection

@section('content')
    <x-alert />

    <div class="row g-4">
        <!-- Informasi Kegiatan -->
        <div class="col-12 col-lg-8">
            <div class="card content-card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
                    <div>
                        <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                            <i class="bi bi-info-circle me-2" style="color: var(--secondary-color);"></i>Informasi Kegiatan
                        </h6>
                    </div>
                    <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                        {{ $kegiatan->status }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- NAMA KEGIATAN -->
<div class="col-12" style="margin-bottom: 12px;">
    <h5 class="fw-bold" style="color: var(--primary-color); font-size: 1.15rem; margin-bottom: 6px; display: block; width: 100%;">
        {{ $kegiatan->nama_kegiatan }}
    </h5>
    <p class="text-muted" style="font-size: 0.9rem; margin-top: 4px; margin-bottom: 0; line-height: 1.6; display: block; width: 100%;">
        {{ $kegiatan->deskripsi ?? 'Tidak ada deskripsi' }}
    </p>
    <hr style="margin: 12px 0 14px 0; border: 0; border-top: 2px solid #f0f0f0;">
</div>

                        <!-- INFORMASI DETAIL -->
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-tag" style="color: var(--secondary-color);"></i>
                                <span class="fw-semibold">Jenis:</span>
                                <span class="text-capitalize">{{ $kegiatan->jenis_kegiatan }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-geo-alt" style="color: var(--secondary-color);"></i>
                                <span class="fw-semibold">Lokasi:</span>
                                <span>{{ $kegiatan->lokasi }}</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-water" style="color: var(--secondary-color);"></i>
                                <span class="fw-semibold">Sungai/Wilayah:</span>
                                <span>{{ $kegiatan->nama_sungai_wilayah }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-calendar3" style="color: var(--secondary-color);"></i>
                                <span class="fw-semibold">Tanggal Mulai:</span>
                                <span>{{ $kegiatan->tanggal_mulai->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-calendar-check" style="color: var(--secondary-color);"></i>
                                <span class="fw-semibold">Tanggal Selesai:</span>
                                <span>{{ $kegiatan->tanggal_selesai->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-clock" style="color: var(--secondary-color);"></i>
                                <span class="fw-semibold">Deadline:</span>
                                @php
                                    $sisaHari = $kegiatan->getSisaHari();
                                    $deadlineDate = \Carbon\Carbon::parse($kegiatan->tanggal_selesai);
                                    $isOverdue = $kegiatan->isOverdue();
                                @endphp
                                @if($kegiatan->status == 'selesai')
                                    <span class="text-success">Selesai</span>
                                @elseif($kegiatan->status == 'ditolak')
                                    <span class="text-danger">Ditolak</span>
                                @elseif($isOverdue)
                                    <span class="text-danger fw-bold">⚠️ Terlambat!</span>
                                @elseif($sisaHari == 0)
                                    <span class="text-warning fw-bold">Hari ini!</span>
                                @else
                                    <span class="{{ $sisaHari <= 3 ? 'text-warning fw-bold' : 'text-muted' }}">
                                        {{ $sisaHari }} hari tersisa
                                    </span>
                                @endif
                                <span class="text-muted" style="font-size: 0.7rem;">
                                    ({{ $deadlineDate->translatedFormat('d F Y') }})
                                </span>
                            </div>
                        </div>

                        <!-- ===== PROGRESS - WARNA MERAH JIKA < 100% ===== -->
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-graph-up" style="color: var(--secondary-color);"></i>
                                <span class="fw-semibold">Progress:</span>
                                @php
                                    $progress = $kegiatan->progress ?? 0;
                                    $progressColor = $progress >= 100 ? 'var(--secondary-color)' : '#DC3545';
                                @endphp
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress-tugas" style="width: 100px; height: 6px;">
                                        <div class="progress-bar" style="width: {{ $progress }}%; background-color: {{ $progressColor }};"></div>
                                    </div>
                                    <span class="fw-semibold" style="color: {{ $progressColor }};">{{ number_format($progress) }}%</span>
                                </div>
                            </div>
                        </div>
                        <!-- ===== SAMPAI SINI ===== -->

                        @if($kegiatan->koordinat)
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-pin-map" style="color: var(--secondary-color);"></i>
                                <span class="fw-semibold">Koordinat:</span>
                                <span>{{ $kegiatan->koordinat }}</span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="col-12 col-lg-4">
            <div class="card content-card border-0 shadow-sm">
                <div class="card-header bg-white border-0 p-3 px-4">
                    <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                        <i class="bi bi-bar-chart me-2" style="color: var(--secondary-color);"></i>Statistik
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-3 text-center">
                                <span class="text-muted small">Total Laporan</span>
                                <h5 class="fw-bold mt-1" style="color: var(--primary-color);">{{ $kegiatan->laporans->count() }}</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-3 text-center">
                                <span class="text-muted small">Target Laporan</span>
                                <h5 class="fw-bold mt-1" style="color: var(--primary-color);">{{ $kegiatan->getTargetLaporan() }}</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-3 text-center">
                                <span class="text-muted small">Progress</span>
                                @php
                                    $progressStat = $kegiatan->progress ?? 0;
                                    $progressColorStat = $progressStat >= 100 ? 'var(--secondary-color)' : '#DC3545';
                                @endphp
                                <h5 class="fw-bold mt-1" style="color: {{ $progressColorStat }};">{{ number_format($progressStat) }}%</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-3 text-center">
                                <span class="text-muted small">Status</span>
                                <h6 class="fw-bold mt-1">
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
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="card content-card border-0 shadow-sm mt-4">
                <div class="card-body p-4">
                    <div class="d-grid gap-2">
                        @php
                            $tugasPetugas = $kegiatan->petugasTugas->where('petugas_id', auth()->id())->first();
                        @endphp
                        @if($tugasPetugas && $tugasPetugas->status_terima == 'diterima' && $kegiatan->status != 'selesai')
                            <a href="{{ route('petugas.laporan.create', $tugasPetugas->id) }}" class="btn btn-primary" style="border-radius: 8px; font-weight: 600;">
                                <i class="bi bi-plus-circle me-2"></i>Buat Laporan
                            </a>
                        @endif
                        <a href="{{ route('petugas.tugas.index') }}" class="btn btn-outline-secondary" style="border-radius: 8px;">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Tugas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan -->
    <div class="row g-4 mt-3">
        <div class="col-12">
            <div class="card content-card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
                    <div>
                        <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                            <i class="bi bi-file-earmark-text me-2" style="color: var(--secondary-color);"></i>Daftar Laporan
                        </h6>
                        <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Laporan yang telah dibuat untuk kegiatan ini</p>
                    </div>
                    <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                        Total: {{ $kegiatan->laporans->count() }}
                    </span>
                </div>
                <div class="card-body p-0">
                    @if ($kegiatan->laporans->isEmpty())
                        <x-empty-state judul="Belum ada laporan" pesan="Laporan akan tampil di bagian ini setelah petugas membuatnya." icon="bi-file-earmark-text" />
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3 py-2" style="font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Petugas</th>
                                        <th class="py-2" style="font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Foto</th>
                                        <th class="py-2" style="font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Deskripsi</th>
                                        <th class="pe-3 py-2" style="font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kegiatan->laporans as $laporan)
                                        <tr style="border-bottom: 1px solid #f5f5f5;">
                                            <td class="ps-3 py-2">
                                                <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.82rem;">
                                                    {{ $laporan->petugas->name ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="py-2">
                                                @if ($laporan->foto_path)
                                                    <a href="{{ asset('storage/' . $laporan->foto_path) }}" target="_blank">
                                                        <img src="{{ asset('storage/' . $laporan->foto_path) }}" 
                                                             alt="Foto Laporan" 
                                                             style="width: 45px; height: 45px; object-fit: cover; border-radius: 6px; border: 1px solid #e9ecef;">
                                                    </a>
                                                @else
                                                    <span class="text-muted" style="font-size: 0.7rem;">Tidak ada</span>
                                                @endif
                                            </td>
                                            <td class="py-2">
                                                <span style="font-size: 0.78rem;">{{ Str::limit($laporan->deskripsi_progress, 80) }}</span>
                                            </td>
                                            <td class="pe-3 py-2">
                                                <span class="text-muted" style="font-size: 0.7rem;">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ $laporan->tanggal_laporan->translatedFormat('d M Y') }}
                                                </span>
                                                <div class="text-muted" style="font-size: 0.6rem;">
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
    </style>
@endpush