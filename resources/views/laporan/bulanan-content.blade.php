<x-alert />
<div class="card content-card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-4">
                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control">
            </div>
            <div class="col-md-4">
                <select name="bulan" class="form-select">
                    @foreach (range(1, 12) as $m)
                        <option value="{{ $m }}" @selected($bulan === $m)>{{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary">Filter</button>
            </div>
            <div class="col-md-2 d-grid">
                <a class="btn btn-danger" href="{{ url()->current() . '/pdf?' . http_build_query(request()->query()) }}">Export PDF</a>
            </div>
        </form>
    </div>
</div>
<div class="row g-3 mb-4">
    @foreach (['Total Laporan' => $statistik['total_laporan'], 'Kegiatan Aktif' => $statistik['aktif'], 'Kegiatan Selesai' => $statistik['selesai']] as $label => $value)
        <div class="col-md-4">
            <x-stat-card icon="bi-file-earmark-text" :judul="$label" :angka="$value" warna="#3498DB" />
        </div>
    @endforeach
</div>
<div class="card content-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Petugas</th>
                    <th>Kegiatan</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $item)
                    <tr>
                        <td>{{ $laporan->firstItem() + $loop->index }}</td>
                        <td>{{ $item->petugas->name }}</td>
                        <td>{{ $item->kegiatan->nama_kegiatan }}</td>
                        <td>{{ ucfirst($item->kegiatan->jenis_kegiatan) }}</td>
                        <td>{{ $item->tanggal_laporan->translatedFormat('d F Y') }}</td>
                        <td>{{ str($item->deskripsi_progress)->limit(80) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-empty-state judul="Tidak ada laporan" /></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $laporan->links() }}</div>
</div>

