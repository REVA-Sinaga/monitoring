@extends('layouts.app')
@section('title', 'Daftar Tugas')
@section('page-title', 'Daftar Tugas')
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
                        <th>Status Terima</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tugas as $t)
                        <tr>
                            <td>{{ $t->kegiatan->nama_kegiatan }}</td>
                            <td>{{ ucfirst($t->kegiatan->jenis_kegiatan) }}</td>
                            <td>{{ $t->kegiatan->lokasi }}</td>
                            <td>{{ $t->kegiatan->tanggal_mulai->translatedFormat('d M Y') }} - {{ $t->kegiatan->tanggal_selesai->translatedFormat('d M Y') }}</td>
                            <td>{{ ucfirst($t->status_terima) }}</td>
                            <td class="text-nowrap">
                                @if ($t->status_terima === 'menunggu')
                                    <form class="d-inline" method="POST" action="{{ route('petugas.tugas.terima', $t) }}">
                                        @csrf
                                        @method('PATCH')<button class="btn btn-sm btn-success">Terima</button>
                                    </form>
                                    <form class="d-inline" method="POST" action="{{ route('petugas.tugas.tolak', $t) }}">
                                        @csrf
                                        @method('PATCH')<button class="btn btn-sm btn-danger">Tolak</button>
                                    </form>
                                @endif
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('petugas.kegiatan.detail', $t->kegiatan_id) }}">
                                    Detail</a>
                                @if ($t->status_terima === 'diterima' && $t->kegiatan->status === 'dalam_proses')
                                    <a class="btn btn-sm btn-primary" href="{{ route('petugas.laporan.create', $t) }}">Lapor</a>
                                @endif</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-empty-state judul="Belum ada tugas" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $tugas->links() }}
    </div>
@endsection

