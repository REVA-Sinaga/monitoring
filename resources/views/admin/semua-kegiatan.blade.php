@extends('layouts.app')
@section('title', 'Semua Kegiatan')
@section('page-title', 'Semua Kegiatan')
@section('content')
    <x-alert />
    <div class="card content-card mb-4">
        <div class="card-body">
            <form class="row g-3">
                <div class="col-md-4"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari kegiatan atau sungai"></div>
                <div class="col-md-2"><select class="form-select" name="status">
                        <option value="">Semua status</option>
                        @foreach (['direncanakan', 'siap_dikerjakan', 'dalam_proses', 'selesai', 'ditolak'] as $v)
                            <option value="{{ $v }}" @selected(request('status') === $v)>{{ str($v)->replace('_', ' ')->title() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><select class="form-select" name="jenis_kegiatan">
                        <option value="">Semua jenis</option>
                        @foreach (['survey', 'pemantauan', 'pemeliharaan'] as $v)
                            <option value="{{ $v }}" @selected(request('jenis_kegiatan') === $v)>{{ ucfirst($v) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><select class="form-select" name="tahun">
                        <option value="">Semua tahun</option>
                        @foreach ($tahunOptions as $tahun)
                            <option @selected(request('tahun') == $tahun)>{{ $tahun }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid"><button class="btn btn-primary">Filter</button></div>
            </form>
        </div>
    </div>
    <div class="card content-card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center"><strong>Daftar Kegiatan</strong><a class="btn btn-primary btn-sm"
                href="{{ route('admin.kegiatan.create') }}"><i class="bi bi-plus-lg"></i> Buat Kegiatan</a></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kegiatan</th>
                        <th>Jenis</th>
                        <th>Lokasi/Petugas</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatans as $kegiatan)
                        <tr>
                            <td>{{ $kegiatans->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $kegiatan->nama_kegiatan }}</strong><small class="d-block text-muted">{{ $kegiatan->nama_sungai_wilayah }}</small></td>
                            <td class="text-capitalize">{{ $kegiatan->jenis_kegiatan }}</td>
                            <td>{{ $kegiatan->lokasi }}<small class="d-block text-muted">{{ $kegiatan->penugasan?->petugas?->name ?? 'Belum ditugaskan' }}</small></td>
                            <td style="min-width:150px">
                                <div class="progress">
                                    <div class="progress-bar" style="width:{{ $kegiatan->progress }}%">{{ number_format($kegiatan->progress) }}%</div>
                                </div></td>
                            <td><x-badge-status :status="$kegiatan->status" /></td>
                            <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.kegiatan.detail', $kegiatan) }}">Detail</a>
                                @if ($kegiatan->status === 'dalam_proses')
                                    <form class="d-inline" method="POST" action="{{ route('admin.kegiatan.selesaikan', $kegiatan) }}">@csrf
                                        @method('PATCH')<button class="btn btn-sm btn-success" onclick="return confirm('Selesaikan kegiatan?')">Selesaikan</button>
                                    </form>
                                @endif</td>
                        </tr>
                    @empty<tr>
                            <td colspan="7"><x-empty-state judul="Belum ada kegiatan" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $kegiatans->links() }}</div>
    </div>
@endsection

