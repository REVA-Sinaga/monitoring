@extends('layouts.app')

@section('title', 'Daftar Tugas')
@section('page-title', 'Daftar Tugas')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Daftar Tugas</li>
@endsection

@section('content')
    <x-alert />

    <!-- Filter Status -->
    <div class="card content-card mb-4 border-0 shadow-sm">
        <div class="card-body py-2 px-4">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="text-muted small me-1" style="font-weight: 500;">
                    <i class="bi bi-funnel me-1"></i>Filter:
                </span>

                <a href="{{ route('petugas.tugas.index') }}" 
                   class="btn btn-sm rounded-pill px-3 {{ !request('status') ? 'btn-dark' : 'btn-light border-0' }}"
                   style="font-size: 0.72rem; transition: all 0.2s;">
                    Semua
                    <span class="badge {{ !request('status') ? 'bg-white text-dark' : 'bg-secondary bg-opacity-25 text-secondary' }} ms-1 rounded-pill" style="font-size: 0.5rem; padding: 2px 7px;">
                        {{ $statistikTugas['menunggu'] + $statistikTugas['diterima'] + $statistikTugas['ditolak'] + $statistikTugas['selesai'] }}
                    </span>
                </a>

                <a href="{{ route('petugas.tugas.index', ['status' => 'menunggu']) }}" 
                   class="btn btn-sm rounded-pill px-3 {{ request('status') == 'menunggu' ? 'btn-warning text-dark' : 'btn-light border-0' }}"
                   style="font-size: 0.72rem; transition: all 0.2s;">
                    <i class="bi bi-clock-history me-1"></i>Menunggu
                    <span class="badge {{ request('status') == 'menunggu' ? 'bg-dark text-warning' : 'bg-secondary bg-opacity-25 text-secondary' }} ms-1 rounded-pill" style="font-size: 0.5rem; padding: 2px 7px;">
                        {{ $statistikTugas['menunggu'] }}
                    </span>
                </a>

                <a href="{{ route('petugas.tugas.index', ['status' => 'diterima']) }}" 
                   class="btn btn-sm rounded-pill px-3 {{ request('status') == 'diterima' ? 'btn-success' : 'btn-light border-0' }}"
                   style="font-size: 0.72rem; transition: all 0.2s;">
                    <i class="bi bi-check-circle me-1"></i>Diterima
                    <span class="badge {{ request('status') == 'diterima' ? 'bg-white text-success' : 'bg-secondary bg-opacity-25 text-secondary' }} ms-1 rounded-pill" style="font-size: 0.5rem; padding: 2px 7px;">
                        {{ $statistikTugas['diterima'] }}
                    </span>
                </a>

                <a href="{{ route('petugas.tugas.index', ['status' => 'selesai']) }}" 
                   class="btn btn-sm rounded-pill px-3 {{ request('status') == 'selesai' ? 'btn-info text-white' : 'btn-light border-0' }}"
                   style="font-size: 0.72rem; transition: all 0.2s; {{ request('status') == 'selesai' ? 'background-color: #0DCAF0; border-color: #0DCAF0;' : 'color: #6c757d;' }}">
                    <i class="bi bi-check-circle-fill me-1"></i>Selesai
                    <span class="badge {{ request('status') == 'selesai' ? 'bg-white text-info' : 'bg-secondary bg-opacity-25 text-secondary' }} ms-1 rounded-pill" style="font-size: 0.5rem; padding: 2px 7px;">
                        {{ $statistikTugas['selesai'] }}
                    </span>
                </a>

                <a href="{{ route('petugas.tugas.index', ['status' => 'ditolak']) }}" 
                   class="btn btn-sm rounded-pill px-3 {{ request('status') == 'ditolak' ? 'btn-danger' : 'btn-light border-0' }}"
                   style="font-size: 0.72rem; transition: all 0.2s;">
                    <i class="bi bi-x-circle me-1"></i>Ditolak
                    <span class="badge {{ request('status') == 'ditolak' ? 'bg-white text-danger' : 'bg-secondary bg-opacity-25 text-secondary' }} ms-1 rounded-pill" style="font-size: 0.5rem; padding: 2px 7px;">
                        {{ $statistikTugas['ditolak'] }}
                    </span>
                </a>

                @if(request('status'))
                    <a href="{{ route('petugas.tugas.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3" style="font-size: 0.7rem;">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel Tugas -->
    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
            <div>
                <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                    <i class="bi bi-list-check me-2" style="color: var(--secondary-color);"></i>Daftar Tugas
                </h6>
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Semua tugas yang diberikan kepada Anda</p>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                <i class="bi bi-list-check me-1"></i>Total: {{ $tugas->total() }}
            </span>
        </div>

        <div class="card-body p-0">
            @if ($tugas->isEmpty())
                <x-empty-state judul="Tidak ada tugas" pesan="Belum ada tugas yang diberikan kepada Anda." icon="bi-list-check" />
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 py-2" style="min-width: 180px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Kegiatan</th>
                                <th class="py-2" style="min-width: 90px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Jenis</th>
                                <th class="py-2" style="min-width: 110px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Status Tugas</th>
                                <th class="py-2" style="min-width: 120px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Status Kegiatan</th>
                                <th class="py-2" style="min-width: 130px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Deadline</th>
                                <th class="pe-3 py-2 text-center" style="min-width: 140px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tugas as $item)
                                <tr style="border-bottom: 1px solid #f5f5f5;">
                                    <td class="ps-3 py-2">
                                        <div class="fw-semibold" style="color: var(--primary-color); font-size: 0.82rem;">
                                            {{ $item->kegiatan->nama_kegiatan ?? '-' }}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.65rem; margin-top: 1px;">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $item->kegiatan->lokasi ?? '-' }} 
                                            <span class="mx-1">•</span>
                                            <i class="bi bi-water me-1"></i>{{ $item->kegiatan->nama_sungai_wilayah ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        <span style="font-size: 0.75rem; color: #555; font-weight: 500;">
                                            {{ $item->kegiatan->jenis_kegiatan ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        @php
                                            $statusMap = [
                                                'menunggu' => ['label' => 'Menunggu', 'color' => '#856404'],
                                                'diterima' => ['label' => 'Diterima', 'color' => '#0f6848'],
                                                'ditolak' => ['label' => 'Ditolak', 'color' => '#842029'],
                                            ];
                                            $status = $statusMap[$item->status_terima] ?? ['label' => ucfirst($item->status_terima), 'color' => '#6c757d'];
                                        @endphp
                                        <span style="font-weight: 600; font-size: 0.75rem; color: {{ $status['color'] }};">
                                            <i class="bi {{ $item->status_terima == 'menunggu' ? 'bi-clock-history' : ($item->status_terima == 'diterima' ? 'bi-check-circle' : 'bi-x-circle') }} me-1"></i>
                                            {{ $status['label'] }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        @php
                                            $statusColors = [
                                                'direncanakan' => '#6c757d',
                                                'siap_dikerjakan' => '#0DCAF0',
                                                'dalam_proses' => '#FFC107',
                                                'selesai' => '#198754',
                                                'ditolak' => '#DC3545',
                                            ];
                                            $color = $statusColors[$item->kegiatan->status ?? 'direncanakan'] ?? '#6c757d';
                                            $label = ucfirst(str_replace('_', ' ', $item->kegiatan->status ?? 'Direncanakan'));
                                        @endphp
                                        <span style="font-weight: 600; font-size: 0.75rem; color: {{ $color }};">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        @php
                                            $sisaHari = $item->kegiatan ? $item->kegiatan->getSisaHari() : 0;
                                            $isOverdue = $item->kegiatan ? $item->kegiatan->isOverdue() : false;
                                            $deadlineDate = $item->kegiatan ? \Carbon\Carbon::parse($item->kegiatan->tanggal_selesai) : null;
                                            $statusKegiatan = $item->kegiatan->status ?? null;
                                        @endphp
                                        @if ($statusKegiatan == 'selesai')
                                            <span style="font-size: 0.72rem; color: #198754; font-weight: 600;">
                                                <i class="bi bi-check-circle me-1"></i>Selesai
                                            </span>
                                        @elseif ($statusKegiatan == 'ditolak')
                                            <span style="font-size: 0.72rem; color: #DC3545; font-weight: 600;">
                                                <i class="bi bi-x-circle me-1"></i>Ditolak
                                            </span>
                                        @elseif ($isOverdue)
                                            <span style="font-size: 0.72rem; color: #DC3545; font-weight: 600;">
                                                <i class="bi bi-exclamation-triangle me-1"></i>Terlambat
                                            </span>
                                        @elseif ($deadlineDate && $sisaHari == 0)
                                            <span style="font-size: 0.72rem; color: #F39C12; font-weight: 700;">
                                                <i class="bi bi-clock me-1"></i>Hari ini!
                                            </span>
                                        @elseif ($deadlineDate)
                                            <div>
                                                <span style="font-size: 0.72rem; color: {{ $sisaHari <= 3 ? '#F39C12' : '#6c757d' }}; font-weight: {{ $sisaHari <= 3 ? '700' : '400' }};">
                                                    <i class="bi bi-clock me-1"></i>{{ $sisaHari }} hari tersisa
                                                </span>
                                                <div style="font-size: 0.6rem; color: #adb5bd; margin-top: 1px;">
                                                    <i class="bi bi-calendar3 me-1"></i>{{ $deadlineDate->translatedFormat('d M Y') }}
                                                </div>
                                            </div>
                                        @else
                                            <span style="font-size: 0.72rem; color: #6c757d;">-</span>
                                        @endif
                                    </td>
                                    <td class="pe-3 py-2 text-center">
                                        <div class="d-flex gap-1 justify-content-center flex-wrap">
                                            @if ($item->status_terima == 'menunggu')
                                                <form method="POST" action="{{ route('petugas.tugas.terima', $item->id) }}" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-success" style="padding: 2px 12px; font-size: 0.68rem; border-radius: 4px;">
                                                        <i class="bi bi-check-lg me-1"></i>Terima
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('petugas.tugas.tolak', $item->id) }}" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-danger" style="padding: 2px 12px; font-size: 0.68rem; border-radius: 4px;" onclick="return confirm('Yakin ingin menolak tugas ini?')">
                                                        <i class="bi bi-x-lg me-1"></i>Tolak
                                                    </button>
                                                </form>
                                            @endif

                                            @if ($item->status_terima == 'diterima' && $item->kegiatan && $item->kegiatan->status != 'selesai')
                                                <a href="{{ route('petugas.laporan.create', $item->id) }}" class="btn btn-sm btn-primary" style="padding: 2px 12px; font-size: 0.68rem; border-radius: 4px;">
                                                    <i class="bi bi-plus-circle me-1"></i>Laporan
                                                </a>
                                            @endif

                                            @if ($item->kegiatan)
                                                <a href="{{ route('petugas.kegiatan.detail', $item->kegiatan->id) }}" class="btn btn-sm btn-outline-primary" style="padding: 2px 10px; font-size: 0.68rem; border-radius: 4px;">
                                                    Detail
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($tugas->hasPages())
            <div class="card-footer bg-white border-0 p-3">
                {{ $tugas->links() }}
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        .btn-light.border-0 {
            color: #6c757d !important;
        }
        .btn-light.border-0:hover {
            background-color: #e9ecef !important;
            color: #243746 !important;
        }
        .text-success { color: #198754 !important; }
        .text-danger { color: #DC3545 !important; }
        .text-warning { color: #F39C12 !important; }
        .text-muted { color: #6c757d !important; }
        .fw-bold { font-weight: 700 !important; }
    </style>
@endpush