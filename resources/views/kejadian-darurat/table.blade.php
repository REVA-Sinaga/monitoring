<form class="card content-card mb-4">
    <div class="card-body row g-2">
        <div class="col-md-5">
            <select name="level" class="form-select">
                <option value="">Semua level</option>
                @foreach (['ringan', 'sedang', 'berat', 'kritis'] as $v)
                    <option value="{{ $v }}" @selected(request('level') === $v)>{{ ucfirst($v) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (['pending', 'diproses', 'selesai'] as $v)
                    <option value="{{ $v }}" @selected(request('status') === $v)>{{ ucfirst($v) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary">Filter</button>
        </div>
    </div>
</form>
<div class="card content-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kegiatan</th>
                    <th>Petugas</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kejadians as $kejadian)
                    <tr>
                        <td>{{ $kejadian->judul }}</td>
                        <td>{{ $kejadian->kegiatan->nama_kegiatan }}</td>
                        <td>{{ $kejadian->petugas->name }}</td>
                        <td>
                            <x-badge-level :level="$kejadian->level" /></td>
                        <td>{{ ucfirst($kejadian->status) }}</td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route(auth()->user()->role . '.kejadian-darurat.show', $kejadian) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-empty-state judul="Tidak ada kejadian darurat" /></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $kejadians->links() }}</div>
</div>

