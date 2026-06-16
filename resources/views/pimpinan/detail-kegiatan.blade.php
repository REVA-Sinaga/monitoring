@extends('layouts.app')
@section('title', 'Detail Kegiatan')
@section('page-title', 'Detail Kegiatan')
@section('content')
    <div class="card content-card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h4>{{ $kegiatan->nama_kegiatan }}</h4>
                <x-badge-status :status="$kegiatan->status" />
            </div>
            <p>{{ $kegiatan->deskripsi }}</p>
            <p>{{ $kegiatan->lokasi }}, {{ $kegiatan->kecamatan }}, {{ $kegiatan->kabupaten }}<br>Petugas: {{ $kegiatan->penugasan?->petugas?->name ?? '-' }}</p>
            <div class="progress">
                <div class="progress-bar" style="width:{{ $kegiatan->progress }}%">{{ number_format($kegiatan->progress) }}%</div>
            </div>
            @if ($kegiatan->koordinat)
                <div id="map" class="mt-3" style="height:300px">
                </div>
            @endif
        </div>
    </div>
    <div class="card content-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                        <th>Deskripsi</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kegiatan->laporan as $l)
                        <tr>
                            <td>{{ $l->tanggal_laporan->translatedFormat('d F Y') }}</td>
                            <td>{{ $l->petugas->name }}</td>
                            <td>{{ $l->deskripsi_progress }}</td>
                            <td>
                                @if ($l->foto_path)
                                    <img src="{{ asset('storage/' . $l->foto_path) }}" width="80">
                                @endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
@push('scripts')
    @if ($kegiatan->koordinat)
        @php($mapCoordinates = array_map('trim', explode(',', $kegiatan->koordinat)))
        <script>
            const c = @json($mapCoordinates);
            const m = L.map('map').setView(c, 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(m);
            L.marker(c).addTo(m);
        </script>
    @endif
@endpush

