@extends('layouts.app')
@section('title', 'Penilaian')
@section('page-title', 'Rekap Penilaian Petugas')
@section('content')
    <div class="row g-3 mb-4">
        @foreach (['Rata-rata' => $statistik['rata_rata'], 'Tertinggi' => $statistik['tertinggi'], 'Terendah' => $statistik['terendah']] as $j => $a)
            <div class="col-md-4">
                <x-stat-card :judul="$j" :angka="number_format($a ?? 0, 1)" icon="bi-star" warna="#F39C12" />
            </div>
        @endforeach
    </div>
    <div class="card content-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Petugas</th>
                        <th>Total Tugas</th>
                        <th>Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekap as $r)
                        <tr>
                            <td>{{ $r->petugas->name }}</td>
                            <td>{{ $r->total_tugas }}</td>
                            <td>{{ number_format($r->rata_rata, 1) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card content-card mt-4">
        <div class="card-body" style="height:300px">
            <canvas id="nilaiChart">
            </canvas>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        new Chart(document.getElementById('nilaiChart'), {
            type: 'bar',
            data: {
                labels: @json($rekap->map(fn($r) => $r->petugas->name)),
                datasets: [{
                    data: @json($rekap->pluck('rata_rata')),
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
                },
                scales: {
                    y: {
                        max: 100,
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endpush

