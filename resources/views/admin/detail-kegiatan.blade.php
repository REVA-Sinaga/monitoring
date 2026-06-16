@extends('layouts.app')
@section('title', 'Detail Kegiatan')
@section('page-title', 'Detail Kegiatan')
@section('content')
    <x-alert />
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card content-card">
                <div class="card-header bg-white d-flex justify-content-between"><strong>{{ $kegiatan->nama_kegiatan }}</strong><x-badge-status :status="$kegiatan->status" />
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach (['Jenis' => $kegiatan->jenis_kegiatan, 'Sungai/Wilayah' => $kegiatan->nama_sungai_wilayah, 'Lokasi' => $kegiatan->lokasi, 'Kecamatan' => $kegiatan->kecamatan, 'Kabupaten' => $kegiatan->kabupaten, 'Tanggal Mulai' => $kegiatan->tanggal_mulai->translatedFormat('d F Y'), 'Tanggal Selesai' => $kegiatan->tanggal_selesai->translatedFormat('d F Y'), 'Target' => $kegiatan->target_selesai->translatedFormat('d F Y')] as $label => $value)
                            <div class="col-md-6"><small class="text-muted">{{ $label }}</small>
                                <div class="fw-semibold text-capitalize">{{ $value }}</div>
                            </div>
                        @endforeach
                    </div>
                    <hr>
                    <p>{{ $kegiatan->deskripsi }}</p>
                    <label>Progress {{ number_format($kegiatan->progress) }}%</label>
                    <div class="progress mb-3">
                        <div class="progress-bar" style="width:{{ $kegiatan->progress }}%"></div>
                    </div>
                    @if ($kegiatan->koordinat)
                        <div id="map" style="height:300px"></div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card content-card mb-4">
                <div class="card-header bg-white"><strong>Petugas</strong></div>
                <div class="card-body">
                    @if ($kegiatan->penugasan)
                        <h5>{{ $kegiatan->penugasan->petugas->name }}</h5>
                        <p>Status: {{ ucfirst($kegiatan->penugasan->status_terima) }}</p>
                        @if ($kegiatan->penugasan->nilai)
                            <p>Nilai: <strong>{{ $kegiatan->penugasan->nilai }}</strong></p>
                    @endif @else<p class="text-muted">Belum ada petugas.</p>
                    @endif
                    @if ($kegiatan->status === 'siap_dikerjakan' && !$kegiatan->penugasan)
                        <a class="btn btn-primary w-100" href="{{ route('admin.tugas.bagikan', $kegiatan) }}">Bagikan Tugas</a>
                    @endif
                    @if ($kegiatan->status === 'dalam_proses')
                        <form method="POST" action="{{ route('admin.kegiatan.selesaikan', $kegiatan) }}">@csrf @method('PATCH')<button
                                class="btn btn-success w-100" onclick="return confirm('Selesaikan kegiatan?')">Selesaikan Kegiatan</button></form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="card content-card mt-4">
        <div class="card-header bg-white"><strong>Laporan Kegiatan</strong></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Tanggal</th>
                        <th>Foto</th>
                        <th>Deskripsi</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatan->laporan as $laporan)
                        <tr>
                            <td>{{ $laporan->urutan_ke }}</td>
                            <td>{{ $laporan->tanggal_laporan->translatedFormat('d F Y') }}</td>
                            <td>
                                @if ($laporan->foto_path)
                                    <img src="{{ asset('storage/' . $laporan->foto_path) }}" width="80" class="rounded">
                                @endif</td>
                            <td>{{ $laporan->deskripsi_progress }}</td>
                            <td>{{ $laporan->petugas->name }}</td>
                    </tr>@empty<tr>
                            <td colspan="5"><x-empty-state judul="Belum ada laporan" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
@push('scripts')@if ($kegiatan->koordinat)
    @php($mapCoordinates = array_map('trim', explode(',', $kegiatan->koordinat)))@php($mapPopup = $kegiatan->nama_kegiatan . ' - ' . $kegiatan->lokasi)
    <script>
        const c = @json($mapCoordinates);
        const map = L.map('map').setView(c, 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        L.marker(c).addTo(map).bindPopup(@json($mapPopup)).openPopup();
    </script>
@endif @endpush

