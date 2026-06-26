@extends('layouts.app')

@section('title', 'Detail Kegiatan')
@section('page-title', 'Detail Kegiatan')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('pimpinan.izin-kegiatan') }}">
            Izin Kegiatan
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Detail Kegiatan</li>
@endsection

@section('content')
    <x-alert />

    <div class="row g-4">
        <!-- Informasi Kegiatan -->
        <div class="col-lg-8">
            <div class="card content-card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
                    <h5 class="mb-0 fw-semibold" style="color: var(--primary-color);">
                        <i class="bi bi-info-circle me-2" style="color: var(--secondary-color);"></i>
                        {{ $kegiatan->nama_kegiatan }}
                    </h5>
                    <x-badge-status :status="$kegiatan->status" />
                </div>

                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Jenis</span>
                                <span class="info-value text-capitalize">{{ $kegiatan->jenis_kegiatan }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Sungai / Wilayah</span>
                                <span class="info-value">{{ $kegiatan->nama_sungai_wilayah }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Lokasi</span>
                                <span class="info-value">{{ $kegiatan->lokasi }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Kecamatan</span>
                                <span class="info-value">{{ $kegiatan->kecamatan ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Kabupaten</span>
                                <span class="info-value">{{ $kegiatan->kabupaten ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Koordinat</span>
                                <span class="info-value">{{ $kegiatan->koordinat ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Tanggal Mulai</span>
                                <span class="info-value">{{ $kegiatan->tanggal_mulai->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Tanggal Selesai</span>
                                <span class="info-value">{{ $kegiatan->tanggal_selesai->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Target Selesai</span>
                                <span class="info-value">{{ optional($kegiatan->target_selesai)->translatedFormat('d F Y') ?? '-' }}</span>
                            </div>
                        </div>

                        <!-- DEADLINE -->
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Deadline</span>
                                @php
                                    $sisaHari = $kegiatan->getSisaHari();
                                    $deadlineDate = \Carbon\Carbon::parse($kegiatan->tanggal_selesai);
                                    $isOverdue = $kegiatan->isOverdue();
                                @endphp
                                @if($kegiatan->status == 'selesai')
                                    <span class="info-value text-success">Selesai</span>
                                @elseif($kegiatan->status == 'ditolak')
                                    <span class="info-value text-danger">Ditolak</span>
                                @elseif($isOverdue)
                                    <span class="info-value text-danger fw-bold">⚠️ Terlambat!</span>
                                @elseif($sisaHari == 0)
                                    <span class="info-value text-warning fw-bold">Hari ini!</span>
                                @else
                                    <span class="info-value {{ $sisaHari <= 3 ? 'text-warning fw-bold' : 'text-muted' }}">
                                        {{ $sisaHari }} hari tersisa
                                    </span>
                                @endif
                                <span class="text-muted" style="font-size: 0.7rem; display: block;">
                                    ({{ $deadlineDate->translatedFormat('d F Y') }})
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Dibuat Oleh</span>
                                <span class="info-value">{{ $kegiatan->pembuat->name ?? 'Admin' }}</span>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <span class="info-label">Deskripsi</span>
                        <p class="info-value mt-1" style="font-size: 0.9rem; line-height: 1.6;">
                            {{ $kegiatan->deskripsi ?? 'Tidak ada deskripsi' }}
                        </p>
                    </div>

                    <div class="mt-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="info-label" style="font-size: 0.82rem;">Progress</span>
                            <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.9rem;">
                                {{ number_format($kegiatan->progress ?? 0) }}%
                            </span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 8px; background-color: #e9ecef;">
                            <div class="progress-bar" style="width: {{ $kegiatan->progress ?? 0 }}%; background: linear-gradient(90deg, var(--secondary-color), var(--primary-color)); border-radius: 8px;"></div>
                        </div>
                    </div>

                    @if ($kegiatan->koordinat)
                        <div class="mt-4">
                            <span class="info-label">Lokasi Peta</span>
                            <div id="map" style="height: 250px; border-radius: 8px; margin-top: 6px;"></div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar - Petugas & Aksi -->
        <div class="col-lg-4">
            <div class="card content-card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h6 class="mb-0 fw-semibold" style="color: var(--primary-color);">
                        <i class="bi bi-people me-2" style="color: var(--secondary-color);"></i>Petugas
                    </h6>
                </div>
                <div class="card-body p-4">
                    @php
                        $petugasList = $kegiatan->petugasTugas ?? collect();
                        $tugasAktif = $petugasList->where('status_terima', 'diterima')->first();
                    @endphp

                    @if($tugasAktif && $tugasAktif->petugas)
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white"
                                 style="width: 48px; height: 48px; background-color: var(--secondary-color); font-size: 1.2rem; font-weight: 600;">
                                {{ strtoupper(substr($tugasAktif->petugas->name ?? 'P', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold" style="color: var(--primary-color);">
                                    {{ $tugasAktif->petugas->name ?? '-' }}
                                </div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    {{ $tugasAktif->petugas->jabatan ?? 'Petugas' }}
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <span class="text-muted" style="font-size: 0.78rem;">Status Tugas</span>
                            @php
                                $statusMap = [
                                    'menunggu' => ['label' => 'Menunggu', 'class' => 'text-warning'],
                                    'diterima' => ['label' => 'Diterima', 'class' => 'text-success'],
                                    'ditolak' => ['label' => 'Ditolak', 'class' => 'text-danger'],
                                ];
                                $st = $statusMap[$tugasAktif->status_terima] ?? ['label' => ucfirst($tugasAktif->status_terima), 'class' => 'text-secondary'];
                            @endphp
                            <span class="fw-semibold {{ $st['class'] }}" style="font-size: 0.78rem;">
                                <i class="bi {{ $tugasAktif->status_terima == 'diterima' ? 'bi-check-circle' : ($tugasAktif->status_terima == 'menunggu' ? 'bi-clock' : 'bi-x-circle') }} me-1"></i>
                                {{ $st['label'] }}
                            </span>
                        </div>
                        @if($tugasAktif->diterima_at)
                            <div class="text-muted mt-2" style="font-size: 0.72rem;">
                                <i class="bi bi-clock me-1"></i>
                                Diterima: {{ $tugasAktif->diterima_at->translatedFormat('d F Y H:i') }}
                            </div>
                        @endif
                    @else
                        <div class="text-muted" style="font-size: 0.85rem; text-align: center; padding: 12px 0;">
                            <i class="bi bi-person-x d-block mb-2" style="font-size: 1.8rem;"></i>
                            Belum ada petugas ditugaskan.
                        </div>
                    @endif

                    @if($petugasList->count() > 1)
                        <hr>
                        <div class="text-muted" style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04rem;">
                            Riwayat Penugasan
                        </div>
                        @foreach($petugasList as $tugas)
                            @if($tugas->petugas && ($tugas->status_terima != 'diterima' || $tugas->petugas_id != $tugasAktif?->petugas_id))
                                <div class="d-flex justify-content-between align-items-center py-1">
                                    <span style="font-size: 0.8rem;">{{ $tugas->petugas->name ?? '-' }}</span>
                                    <span class="text-muted" style="font-size: 0.7rem;">{{ ucfirst($tugas->status_terima) }}</span>
                                </div>
                            @endif
                        @endforeach
                    @endif

                    <hr>

                    <div class="d-grid gap-2">
                        @if ($kegiatan->status === 'direncanakan')
                            <form method="POST" action="{{ route('pimpinan.kegiatan.approve', $kegiatan->id) }}" class="w-100">
                                @csrf
                                @method('POST')
                                <button type="submit" class="btn btn-success w-100" style="border-radius: 8px; font-weight: 600;">
                                    <i class="bi bi-check-lg me-1"></i>Setujui Kegiatan
                                </button>
                            </form>
                            <form method="POST" action="{{ route('pimpinan.kegiatan.reject', $kegiatan->id) }}" class="w-100">
                                @csrf
                                @method('POST')
                                <button type="submit" class="btn btn-danger w-100" style="border-radius: 8px; font-weight: 600;" onclick="return confirm('Yakin ingin menolak kegiatan ini?')">
                                    <i class="bi bi-x-lg me-1"></i>Tolak Kegiatan
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('pimpinan.izin-kegiatan') }}" class="btn btn-outline-secondary w-100" style="border-radius: 8px;">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan Kegiatan -->
    <div class="card content-card border-0 shadow-sm mt-4">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
            <h6 class="mb-0 fw-semibold" style="color: var(--primary-color);">
                <i class="bi bi-file-earmark-text me-2" style="color: var(--secondary-color);"></i>Laporan Kegiatan
            </h6>
            <span class="badge rounded-pill px-3 py-1" style="background-color: #E8F3FA; color: #1A3B5C; font-weight: 500;">
                {{ $kegiatan->laporans->count() }} laporan
            </span>
        </div>
        <div class="card-body p-0">
            @if($kegiatan->laporans->isEmpty())
                <x-empty-state judul="Belum ada laporan" pesan="Laporan dari petugas akan tampil di sini." icon="bi-file-earmark-text" />
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">#</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Tanggal</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Foto</th>
                                <th class="py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Deskripsi</th>
                                <th class="pe-4 py-2" style="font-weight: 600; font-size: 0.68rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.04rem;">Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kegiatan->laporans as $index => $laporan)
                                <tr>
                                    <td class="ps-4 py-2">{{ $index + 1 }}</td>
                                    <td class="py-2">{{ $laporan->tanggal_laporan->translatedFormat('d F Y') }}</td>
                                    <td class="py-2">
                                        @if ($laporan->foto_path)
                                            <a href="{{ asset('storage/' . $laporan->foto_path) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $laporan->foto_path) }}" 
                                                     width="50" height="50" 
                                                     class="rounded" 
                                                     style="object-fit: cover; border: 1px solid #e9ecef;">
                                            </a>
                                        @else
                                            <span class="text-muted" style="font-size: 0.7rem;">-</span>
                                        @endif
                                    </td>
                                    <td class="py-2" style="font-size: 0.8rem;">{{ Str::limit($laporan->deskripsi_progress, 80) }}</td>
                                    <td class="pe-4 py-2">{{ $laporan->petugas->name ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .info-item {
            display: flex;
            flex-direction: column;
            padding: 4px 0;
        }

        .info-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04rem;
            color: #adb5bd;
        }

        .info-value {
            font-size: 0.9rem;
            color: #243746;
            font-weight: 500;
        }

        .info-value.text-capitalize {
            text-transform: capitalize;
        }

        .text-success { color: #198754 !important; }
        .text-danger { color: #DC3545 !important; }
        .text-warning { color: #F39C12 !important; }
        .text-muted { color: #6c757d !important; }
        .fw-bold { font-weight: 700 !important; }

        .progress {
            height: 8px;
            border-radius: 8px;
            background-color: #e9ecef;
        }
        .progress .progress-bar {
            border-radius: 8px;
        }
    </style>
@endpush

@push('scripts')
    @if ($kegiatan->koordinat)
        @php
            $coords = array_map('trim', explode(',', $kegiatan->koordinat));
        @endphp
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const coords = @json($coords);
                if (coords.length === 2 && !isNaN(coords[0]) && !isNaN(coords[1])) {
                    const map = L.map('map').setView(coords, 13);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);
                    L.marker(coords).addTo(map).bindPopup(@json($kegiatan->nama_kegiatan . ' - ' . $kegiatan->lokasi)).openPopup();
                }
            });
        </script>
    @endif
@endpush