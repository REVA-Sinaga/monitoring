@extends('layouts.app')

@section('title', 'Kejadian Darurat')
@section('page-title', 'Kejadian Darurat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pimpinan.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Kejadian Darurat</li>
@endsection

@section('content')
    <x-alert />

    <!-- Filter -->
    <div class="card content-card mb-4 border-0 shadow-sm">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('pimpinan.kejadian-darurat.index') }}" class="d-flex flex-wrap align-items-center gap-2">
                <div>
                    <label class="form-label small fw-semibold mb-0" style="color: var(--primary-color);">Level</label>
                    <select name="level" class="form-select form-select-sm" style="width: 130px; border-radius: 6px;">
                        <option value="">Semua level</option>
                        <option value="ringan" {{ request('level') == 'ringan' ? 'selected' : '' }}>🟢 Ringan</option>
                        <option value="sedang" {{ request('level') == 'sedang' ? 'selected' : '' }}>🟡 Sedang</option>
                        <option value="berat" {{ request('level') == 'berat' ? 'selected' : '' }}>🟠 Berat</option>
                        <option value="kritis" {{ request('level') == 'kritis' ? 'selected' : '' }}>🔴 Kritis</option>
                    </select>
                </div>
                <div>
                    <label class="form-label small fw-semibold mb-0" style="color: var(--primary-color);">Status</label>
                    <select name="status" class="form-select form-select-sm" style="width: 130px; border-radius: 6px;">
                        <option value="">Semua status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>🔄 Diproses</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm" style="margin-top: 18px;">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
                <a href="{{ route('pimpinan.kejadian-darurat.index') }}" class="btn btn-outline-secondary btn-sm" style="margin-top: 18px;">
                    <i class="bi bi-arrow-repeat me-1"></i>Reset
                </a>
            </form>
        </div>
    </div>

    <!-- Daftar Kejadian Darurat -->
    <div class="card content-card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between p-3 px-4">
            <div>
                <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                    <i class="bi bi-exclamation-triangle me-2" style="color: #dc3545;"></i>
                    Daftar Kejadian Darurat
                </h6>
                <p class="mb-0 text-muted small" style="font-size: 0.72rem;">
                    Semua laporan yang ditandai sebagai kejadian darurat
                </p>
            </div>
            <span class="badge rounded-pill px-3 py-1" style="color: #1A3B5C; background-color: #E8F3FA; font-weight: 500; font-size: 0.7rem;">
                <i class="bi bi-list-check me-1"></i>Total: {{ $kejadian->total() }}
            </span>
        </div>

        <div class="card-body p-0">
            @if($kejadian->isEmpty())
                <x-empty-state 
                    judul="Tidak ada kejadian darurat" 
                    pesan="Belum ada laporan kejadian darurat dari petugas." 
                    icon="bi-exclamation-triangle" />
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d;">No</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d;">Deskripsi</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d;">Kegiatan</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d;">Petugas</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d;">Level</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d;">Status</th>
                                <th class="pe-3 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kejadian as $item)
                                <tr style="border-bottom: 1px solid #f5f5f5;">
                                    <td class="ps-3 py-2">{{ $loop->iteration }}</td>
                                    <td class="py-2">
                                        <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.82rem;">
                                            {{ Str::limit($item->deskripsi_progress, 50) }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        <span style="font-size: 0.78rem;">
                                            {{ $item->kegiatan->nama_kegiatan ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        <span style="font-size: 0.78rem;">
                                            {{ $item->petugas->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        @php
                                            $levelColors = [
                                                'ringan' => 'success',
                                                'sedang' => 'warning',
                                                'berat' => 'danger',
                                                'kritis' => 'dark',
                                            ];
                                            $levelColor = $levelColors[$item->level] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $levelColor }}">
                                            {{ ucfirst($item->level ?? '-') }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'diproses' => 'info',
                                                'selesai' => 'success',
                                            ];
                                            $statusColor = $statusColors[$item->status] ?? 'secondary';
                                            $statusLabels = [
                                                'pending' => '⏳ Pending',
                                                'diproses' => '🔄 Diproses',
                                                'selesai' => '✅ Selesai',
                                            ];
                                            $statusLabel = $statusLabels[$item->status] ?? ucfirst($item->status);
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="pe-3 py-2">
                                        <a href="{{ route('pimpinan.kejadian-darurat.show', $item->id) }}" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $kejadian->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection