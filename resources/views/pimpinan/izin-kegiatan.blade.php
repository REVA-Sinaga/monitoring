@extends('layouts.app')
@section('title', 'Izin Kegiatan')
@section('page-title', 'Izin Kegiatan')
@section('content')<x-alert />
    <div class="card content-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Kegiatan</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatans as $k)
                        <tr>
                            <td>{{ $k->nama_kegiatan }}</td>
                            <td>{{ ucfirst($k->jenis_kegiatan) }}</td>
                            <td>{{ $k->lokasi }}</td>
                            <td>{{ $k->tanggal_mulai->translatedFormat('d F Y') }}</td>
                            <td>{{ $k->dibuatOlehAdmin->name }}</td>
                            <td>
                                <form class="d-inline" method="POST" action="{{ route('pimpinan.izin-kegiatan.setujui', $k) }}">
                                    @csrf
                                    @method('PATCH')<button class="btn btn-sm btn-success">Setujui</button>
                                </form>
                                <form class="d-inline-flex gap-1" method="POST" action="{{ route('pimpinan.izin-kegiatan.tolak', $k) }}">
                                    @csrf
                                    @method('PATCH')<input class="form-control form-control-sm" name="alasan" placeholder="Alasan" required>
                                    <button class="btn btn-sm btn-danger">Tolak</button>
                                </form></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-empty-state judul="Tidak ada izin menunggu" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $kegiatans->links() }}
    </div>
@endsection

