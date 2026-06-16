<div class="card content-card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-5">
                <select name="petugas_id" class="form-select">
                    <option value="">Semua Petugas</option>
                    @foreach ($petugasList as $p)
                        <option value="{{ $p->id }}" @selected($petugas?->id === $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary">Filter</button>
            </div>
            <div class="col-md-2 d-grid">
                <a class="btn btn-danger" href="{{ url()->current() . '/pdf?' . http_build_query(request()->query()) }}">PDF</a>
            </div>
        </form>
    </div>
</div>
@if ($petugas)
    <div class="card content-card mb-4">
        <div class="card-body">
            <h5>{{ $petugas->name }}</h5>
            <p class="mb-0">{{ $petugas->jabatan }} | Total tugas: {{ $info['total_tugas'] }} | Selesai: {{ $info['total_selesai'] }} | Rata-rata:
                {{ number_format($info['rata_rata'] ?? 0, 1) }}</p>
        </div>
    </div>
@endif
<div class="card content-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $item)
                    <tr>
                        <td>{{ $item->kegiatan->nama_kegiatan }}</td>
                        <td>{{ ucfirst($item->kegiatan->jenis_kegiatan) }}</td>
                        <td>{{ $item->tanggal_laporan->translatedFormat('d F Y') }}</td>
                        <td>
                            <x-badge-status :status="$item->kegiatan->status" /></td>
                        <td>{{ $item->kegiatan->penugasan?->nilai ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state judul="Tidak ada data" /></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

