@extends('layouts.app')
@section('title', 'Penilaian')
@section('page-title', 'Penilaian Petugas')
@section('content')<x-alert />
    <div class="card content-card mb-4">
        <div class="card-header bg-white">
            <strong>Belum Dinilai</strong>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Petugas</th>
                        <th>Kegiatan</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($belumDinilai as $tugas)
                        <tr>
                            <td>{{ $tugas->petugas->name }}</td>
                            <td>{{ $tugas->kegiatan->nama_kegiatan }}</td>
                            <td>
                                <form class="row g-2" method="POST" action="{{ route('admin.penilaian.store', $tugas) }}">
                                    @csrf
                                    <div class="col">
                                        <input type="number" min="1" max="100" name="nilai" class="form-control" required>
                                    </div>
                                    <div class="col">
                                        <input name="catatan_penilaian" class="form-control" placeholder="Catatan">
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-primary">Simpan</button>
                                    </div>
                                </form></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Semua tugas selesai sudah dinilai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card content-card">
        <div class="card-header bg-white">
            <strong>Sudah Dinilai</strong>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Petugas</th>
                        <th>Kegiatan</th>
                        <th>Nilai</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sudahDinilai as $tugas)
                        <tr>
                            <td>{{ $tugas->petugas->name }}</td>
                            <td>{{ $tugas->kegiatan->nama_kegiatan }}</td>
                            <td>{{ $tugas->nilai }}</td>
                            <td>{{ $tugas->dinilai_at?->translatedFormat('d F Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $sudahDinilai->links() }}
    </div>
@endsection

