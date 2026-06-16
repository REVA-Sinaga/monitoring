@extends('layouts.app')
@section('title', 'Dashboard Pimpinan')
@section('page-title', 'Dashboard Pimpinan')
@section('content')
    <x-alert />
    <div class="row g-3 mb-4">
        @foreach ([['Total Kegiatan', $statistik['total'], 'bi-clipboard-data', '#1A3B5C'], ['Menunggu Izin', $statistik['menunggu'], 'bi-hourglass', '#F39C12'], ['Sedang Berjalan', $statistik['berjalan'], 'bi-arrow-repeat', '#3498DB'], ['Selesai Bulan Ini', $statistik['selesai_bulan_ini'], 'bi-check-circle', '#27AE60']] as [$judul, $angka, $icon, $warna])
            <div class="col-md-6 col-xl-3">
                <x-stat-card :judul="$judul" :angka="$angka" :icon="$icon" :warna="$warna" />
            </div>
        @endforeach
    </div>
    <div class="card content-card mb-4">
        <div class="card-body" style="height:300px">
            <canvas id="chart">
            </canvas>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card content-card">
                <div class="card-header bg-white">
                    <strong>Menunggu Persetujuan</strong>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <tbody>
                            @forelse($menunggu as $k)
                                <tr>
                                    <td>{{ $k->nama_kegiatan }}</td>
                                    <td>{{ $k->dibuatOlehAdmin->name }}</td>
                                    <td>
                                        <form class="d-inline" method="POST" action="{{ route('pimpinan.izin-kegiatan.setujui', $k) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-success">Setujui</button>
                                        </form></td>
                                </tr>
                            @empty
                                <tr>
                                    <td>Tidak ada kegiatan menunggu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card content-card">
                <div class="card-header bg-white">
                    <strong>Laporan Terbaru</strong>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($laporanTerbaru as $l)
                        <li class="list-group-item">
                            <strong>{{ $l->petugas->name }}</strong>
                            <br>{{ $l->kegiatan->nama_kegiatan }} - {{ $l->tanggal_laporan->translatedFormat('d M Y') }}</li>
                    @empty
                        <li class="list-group-item">Belum ada laporan.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        new Chart(document.getElementById('chart'), {
            type: 'bar',
            data: {
                labels: @json($grafik->pluck('label')),
                datasets: [{
                    data: @json($grafik->pluck('jumlah')),
                    backgroundColor: '#3498DB'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endpush

