@extends('layouts.app')
@section('title', 'Detail Kegiatan')
@section('page-title', 'Detail Kegiatan')
@section('content')<x-alert />
    <div class="card content-card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h4>{{ $kegiatan->nama_kegiatan }}</h4>
                <x-badge-status :status="$kegiatan->status" />
            </div>
            <p>{{ $kegiatan->deskripsi }}</p>
            <p>{{ $kegiatan->lokasi }}, {{ $kegiatan->kabupaten }}</p>
            <div class="progress mb-3">
                <div class="progress-bar" style="width:{{ $kegiatan->progress }}%">{{ number_format($kegiatan->progress) }}%
                </div>
            </div>
            @if ($kegiatan->koordinat)
                <div id="map" style="height:300px">
                </div>
            @endif
            @if ($kegiatan->status === 'dalam_proses')
                <a class="btn btn-primary mt-3" href="{{ route('petugas.laporan.create', $tugas) }}">Buat Laporan</a>
            @endif
        </div>
    </div>
    <div class="card content-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Foto</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $l)
                        <tr>
                            <td>{{ $l->tanggal_laporan->translatedFormat('d F Y') }}</td>
                            <td>
                                @if ($l->foto_path)
                                    <img src="{{ asset('storage/' . $l->foto_path) }}" width="80">
                                @endif</td>
                            <td>{{ $l->deskripsi_progress }}</td>
                            <td>
                                @if ($kegiatan->status !== 'selesai')
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('petugas.laporan.edit', $l) }}">Edit</a>
                                @endif</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <x-empty-state judul="Belum ada laporan" /></td>
                        </tr>
                    @endforelse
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

