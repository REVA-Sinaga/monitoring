@extends('layouts.app')

@section('title', 'Semua Kegiatan')
@section('page-title', 'Semua Kegiatan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Semua Kegiatan</li>
@endsection

@section('content')
    <x-alert />

    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-4 pb-2">
            <div>
                <h5 class="mb-1 fw-bold" style="color: var(--primary-color);">
                    <i class="bi bi-clipboard-data me-2" style="color: var(--secondary-color);"></i>Daftar Semua Kegiatan
                </h5>
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">Seluruh data kegiatan yang ada di sistem</p>
            </div>
            <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-primary btn-sm" style="border-radius: 8px;">
                <i class="bi bi-plus-circle me-1"></i>Buat Kegiatan
            </a>
        </div>

        <!-- Filter -->
        <div class="card-body py-3 px-4 border-bottom">
            <form method="GET" action="{{ route('admin.kegiatan.index') }}" class="d-flex flex-wrap align-items-center gap-2">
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
                        @foreach($statusList as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="jenis" class="form-select form-select-sm" style="width: 140px; border-radius: 6px;">
                        <option value="">Semua Jenis</option>
                        @foreach($jenisList as $jenis)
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
                    <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 6px;">
                        <i class="bi bi-x-circle me-1"></i>Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="card-body p-0">
            @if ($kegiatans->isEmpty())
                <x-empty-state judul="Belum ada kegiatan" pesan="Kegiatan yang dibuat Admin akan tampil di bagian ini." button-text="Buat Kegiatan"
                    :button-url="route('admin.kegiatan.create')" icon="bi-clipboard-plus" />
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-2" style="min-width: 200px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Nama Kegiatan</th>
                                <th class="py-2" style="min-width: 100px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Jenis</th>
                                <th class="py-2" style="min-width: 130px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Status</th>
                                <th class="py-2" style="min-width: 140px; font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Tanggal Input</th>
                                <th class="pe-3 py-2 text-center" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Aksi</th>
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
                                            <i class="bi bi-water me-1"></i>{{ $kegiatan->nama_sungai_wilayah }}
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        <span style="font-size: 0.75rem; color: #555; font-weight: 500;">
                                            {{ $kegiatan->jenis_kegiatan }}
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
                                            $color = $statusColors[$kegiatan->status] ?? '#6c757d';
                                            $label = ucfirst(str_replace('_', ' ', $kegiatan->status));
                                        @endphp
                                        <span style="font-weight: 600; font-size: 0.75rem; color: {{ $color }};">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        <span style="font-size: 0.72rem; color: var(--muted-color);">
                                            {{ $kegiatan->created_at->translatedFormat('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="pe-4 py-2">
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('admin.kegiatan.detail', $kegiatan->id) }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               style="padding: 3px 10px; font-size: 0.7rem; border-radius: 6px;">
                                                <i class="bi bi-eye me-1"></i>Detail
                                            </a>
                                            @if($kegiatan->status == 'direncanakan' || $kegiatan->status == 'siap_dikerjakan')
                                                <a href="{{ route('admin.kegiatan.edit', $kegiatan->id) }}" 
                                                   class="btn btn-sm btn-outline-secondary" 
                                                   style="padding: 3px 10px; font-size: 0.7rem; border-radius: 6px;">
                                                    <i class="bi bi-pencil"></i>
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

        @if ($kegiatans->hasPages())
            <div class="card-footer bg-white border-0 p-4">
                {{ $kegiatans->links() }}
            </div>
        @endif
    </div>
@endsection