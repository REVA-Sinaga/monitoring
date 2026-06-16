@extends('layouts.app')
@section('title', 'Penilaian Saya')
@section('page-title', 'Penilaian Saya')
@section('content')<x-stat-card judul="Rata-rata Nilai" :angka="number_format($rataRata ?? 0, 1)" icon="bi-award" warna="#F39C12" class="mb-4" />
    <div class="card content-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kegiatan</th>
                        <th>Tanggal Selesai</th>
                        <th>Nilai</th>
                        <th>Catatan</th>
                        <th>Dinilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penilaian as $p)
                        <tr>
                            <td>{{ $p->kegiatan->nama_kegiatan }}</td>
                            <td>{{ $p->kegiatan->updated_at->translatedFormat('d F Y') }}</td>
                            <td>
                                <span
                                    class="badge {{ $p->nilai >= 80 ? 'text-bg-success' : ($p->nilai >= 60 ? 'text-bg-warning' : 'text-bg-danger') }}">{{ $p->nilai }}</span></td>
                            <td>{{ $p->catatan_penilaian }}</td>
                            <td>{{ $p->dinilai_at->translatedFormat('d F Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

