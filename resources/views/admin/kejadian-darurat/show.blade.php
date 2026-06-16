@extends('layouts.app')
@section('title', 'Detail Darurat')
@section('page-title', 'Detail Kejadian Darurat')
@section('content')
    <x-alert />
    <div class="card content-card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h4>{{ $kejadian->judul }}</h4>
                <x-badge-level :level="$kejadian->level" />
            </div>
            <p>{{ $kejadian->deskripsi }}</p>
            <p>
                <strong>Kegiatan:</strong> {{ $kejadian->kegiatan->nama_kegiatan }}<br>
                <strong>Petugas:</strong> {{ $kejadian->petugas->name }}<br>
                <strong>Status:</strong> {{ ucfirst($kejadian->status) }}
            </p>
            @if ($kejadian->foto_path)
                <img src="{{ asset('storage/' . $kejadian->foto_path) }}" class="img-fluid rounded mb-3" style="max-height:400px">
            @endif
            @if ($kejadian->lokasi_koordinat)
                <div id="map" style="height:300px">
                </div>
            @endif
            @if ($kejadian->status === 'pending')
                <form class="mt-3" method="POST" action="{{ route('admin.kejadian-darurat.proses', $kejadian) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-warning">Proses</button>
                </form>
            @endif
            @if ($kejadian->status !== 'selesai')
                <form class="mt-3" method="POST" action="{{ route('admin.kejadian-darurat.selesai', $kejadian) }}">
                    @csrf
                    @method('PATCH')
                    <textarea class="form-control mb-2" name="tindakan_admin" placeholder="Tindakan admin" required>
</textarea>
                    <button class="btn btn-success">Selesaikan</button>
                </form>
            @endif
        </div>
    </div>
@endsection
@push('scripts')
    @if ($kejadian->lokasi_koordinat)
        @php($mapCoordinates = array_map('trim', explode(',', $kejadian->lokasi_koordinat)))
        <script>
            const c = @json($mapCoordinates);
            const m = L.map('map').setView(c, 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(m);
            L.marker(c).addTo(m);
        </script>
    @endif
@endpush

