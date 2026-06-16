@extends('layouts.app')
@section('title', 'Riwayat Laporan')
@section('page-title', 'Riwayat Laporan')
@section('content')
    <form class="d-flex gap-2 mb-3">
        <input type="number" name="tahun" value="{{ request('tahun', now()->year) }}" class="form-control" style="max-width:180px">
        <button class="btn btn-primary">Filter</button>
        <a class="btn btn-danger" href="{{ route('petugas.laporan.riwayat.pdf', request()->query()) }}">PDF</a>
    </form>
    <div class="card content-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kegiatan</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporan as $l)
                        <tr>
                            <td>{{ $l->kegiatan->nama_kegiatan }}</td>
                            <td>{{ ucfirst($l->kegiatan->jenis_kegiatan) }}</td>
                            <td>{{ $l->tanggal_laporan->translatedFormat('d F Y') }}</td>
                            <td>{{ str($l->deskripsi_progress)->limit(100) }}</td>
                            <td>
                                @if ($l->foto_path)
                                    <img src="{{ asset('storage/' . $l->foto_path) }}" width="70">
                                @endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $laporan->links() }}
    </div>
@endsection

