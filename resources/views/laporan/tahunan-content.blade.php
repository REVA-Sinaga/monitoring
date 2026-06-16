<div class="card content-card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-6">
                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control">
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-primary">Filter</button>
            </div>
            <div class="col-md-3 d-grid">
                <a class="btn btn-danger" href="{{ url()->current() . '/pdf?tahun=' . $tahun }}">Export PDF
                </a>
            </div>
        </form>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card content-card">
            <div class="card-header bg-white">
                <strong>Rekap Per Bulan</strong>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Jumlah Laporan</th>
                            <th>Kegiatan Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rekapBulanan as $item)
                            <tr>
                                <td>{{ $item['bulan'] }}</td>
                                <td>{{ $item['laporan'] }}</td>
                                <td>{{ $item['selesai'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card content-card mb-4">
            <div class="card-header bg-white">
                <strong>Per Jenis</strong>
            </div>
            <ul class="list-group list-group-flush">
                @foreach (['survey', 'pemantauan', 'pemeliharaan'] as $jenis)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ ucfirst($jenis) }}</span>
                        <strong>{{ $rekapJenis[$jenis] ?? 0 }}</strong></li>
                @endforeach
            </ul>
        </div>
        <div class="card content-card">
            <div class="card-header bg-white">
                <strong>Per Status</strong>
            </div>
            <ul class="list-group list-group-flush">
                @foreach ($rekapStatus as $status => $jumlah)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ str($status)->replace('_', ' ')->title() }}</span>
                        <strong>{{ $jumlah }}</strong></li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
<div class="card content-card mt-4">
    <div class="card-body" style="height:320px">
        <canvas id="annualChart">
        </canvas>
    </div>
</div>
@push('scripts')
    <script>
        new Chart(document.getElementById('annualChart'), {
            type: 'bar',
            data: {
                labels: @json($rekapBulanan->pluck('bulan')),
                datasets: [{
                    label: 'Laporan',
                    data: @json($rekapBulanan->pluck('laporan')),
                    backgroundColor: '#3498DB'
                }, {
                    label: 'Selesai',
                    data: @json($rekapBulanan->pluck('selesai')),
                    backgroundColor: '#27AE60'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
@endpush

