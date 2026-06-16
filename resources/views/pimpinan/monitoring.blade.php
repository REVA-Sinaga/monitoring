@extends('layouts.app')
@section('title', 'Monitoring')
@section('page-title', 'Monitoring Kegiatan')
@section('content')
    <form class="card content-card mb-4">
        <div class="card-body row g-2">
            <div class="col-md-4">
                <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari kegiatan">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Status</option>
                    @foreach (['direncanakan', 'siap_dikerjakan', 'dalam_proses', 'selesai', 'ditolak'] as $v)
                        <option value="{{ $v }}">{{ str($v)->replace('_', ' ')->title() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="jenis_kegiatan" class="form-select">
                    <option value="">Jenis</option>
                    @foreach (['survey', 'pemantauan', 'pemeliharaan'] as $v)
                        <option>{{ $v }}</option>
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
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Kegiatan</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kegiatans as $k)
                        <tr onclick="location.href='{{ route('pimpinan.kegiatan.detail', $k) }}'" style="cursor:pointer">
                            <td>{{ $k->nama_kegiatan }}</td>
                            <td>{{ $k->penugasan?->petugas?->name ?? '-' }}</td>
                            <td>
                                <x-badge-status :status="$k->status" /></td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar" style="width:{{ $k->progress }}%">{{ number_format($k->progress) }}%</div>
                                </div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $kegiatans->links() }}
    </div>
@endsection

