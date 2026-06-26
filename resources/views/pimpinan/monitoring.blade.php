@extends('layouts.app')

@section('title', 'Monitoring Kegiatan')
@section('page-title', 'Monitoring Kegiatan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Monitoring</li>
@endsection

@section('content')
    <x-alert />

    <!-- Filter -->
    <div class="card content-card mb-4 border-0 shadow-sm">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('pimpinan.monitoring') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div class="flex-grow-1" style="min-width: 180px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-radius: 8px 0 0 8px;">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0" 
                               placeholder="Cari kegiatan..." 
                               value="{{ request('search') }}"
                               style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>
                <div>
                    <select name="status" class="form-select form-select-sm" style="width: 140px; border-radius: 6px;">
                        <option value="">Semua Status</option>
                        @foreach($statusList ?? [] as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="jenis" class="form-select form-select-sm" style="width: 140px; border-radius: 6px;">
                        <option value="">Semua Jenis</option>
                        @foreach($jenisList ?? [] as $jenis)
                            <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>
                                {{ ucfirst($jenis) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 6px;">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
                @if(request('search') || request('status') || request('jenis'))
                    <a href="{{ route('pimpinan.monitoring') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 6px;">
                        <i class="bi bi-x-circle me-1"></i>Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Tabel Monitoring -->
    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
            <div>
                <h6 class="mb-0 fw-semibold" style="color: var(--primary-color);">
                    <i class="bi bi-graph-up-arrow me-2" style="color: var(--secondary-color);"></i>Daftar Kegiatan
                </h6>
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Monitoring seluruh kegiatan lapangan</p>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                <i class="bi bi-list-check me-1"></i>Total: {{ $kegiatans->total() }}
            </span>
        </div>

        <div class="card-body p-0">
            @if ($kegiatans->isEmpty())
                <x-empty-state judul="Tidak ada kegiatan" pesan="Belum ada kegiatan yang terdaftar." icon="bi-clipboard-data" />
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-2" style="min-width: 200px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Kegiatan</th>
                                <th class="py-2" style="min-width: 140px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Petugas</th>
                                <th class="py-2" style="min-width: 130px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Status</th>
                                <th class="py-2" style="min-width: 120px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Progress</th>
                                <th class="py-2" style="min-width: 140px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Tanggal Input</th>
                                <th class="pe-4 py-2 text-center" style="min-width: 100px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kegiatans as $kegiatan)
                                <tr style="border-bottom: 1px solid #f5f5f5;">
                                    <td class="ps-4 py-2">
                                        <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.82rem;">
                                            {{ $kegiatan->nama_kegiatan }}
                                        </span>
                                        <div class="text-muted small mt-1" style="font-size: 0.65rem;">
                                            <i class="bi bi-tag me-1"></i>
                                            <span style="color: #555; font-weight: 500;">{{ $kegiatan->jenis_kegiatan }}</span>
                                            <span class="mx-1">•</span>
                                            <i class="bi bi-geo-alt me-1"></i>{{ $kegiatan->lokasi }}
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        @php
                                            $petugasList = $kegiatan->petugasTugas->where('status_terima', 'diterima');
                                        @endphp
                                        @if($petugasList->isNotEmpty())
                                            @foreach($petugasList as $pt)
                                                <span class="badge" style="font-size: 0.68rem; padding: 3px 10px; font-weight: 500; background-color: #e8f3fa; color: #1A3B5C; border-radius: 4px;">
                                                    {{ $pt->petugas->name ?? '-' }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-muted" style="font-size: 0.7rem;">-</span>
                                        @endif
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
                                            $color = $statusColors[$kegiatan->status] ?? '#6c757d';
                                            $label = ucfirst(str_replace('_', ' ', $kegiatan->status));
                                        @endphp
                                        <span style="font-weight: 600; font-size: 0.75rem; color: {{ $color }};">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        @php
                                            $progress = $kegiatan->progress ?? 0;
                                            $progressColor = $progress >= 80 ? '#198754' : ($progress >= 50 ? '#FFC107' : '#ff0000');
                                        @endphp
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="width: 70px; height: 6px; background: #e9ecef; border-radius: 10px; overflow: hidden;">
                                                <div style="width: {{ $progress }}%; height: 100%; background: {{ $progressColor }}; border-radius: 10px;"></div>
                                            </div>
                                            <span style="font-weight: 600; font-size: 0.72rem; color: #1A3B5C;">{{ number_format($progress) }}%</span>
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        <span style="font-size: 0.72rem; color: var(--muted-color);">
                                            {{ $kegiatan->created_at->translatedFormat('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="pe-4 py-2 text-center">
                                        <a href="{{ route('pimpinan.kegiatan.detail', $kegiatan->id) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           style="padding: 3px 12px; font-size: 0.7rem; border-radius: 6px;">
                                            <i class="bi bi-eye me-1"></i>Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($kegiatans->hasPages())
            <div class="card-footer bg-white border-0 p-3">
                {{ $kegiatans->links() }}
            </div>
        @endif
    </div>
@endsection