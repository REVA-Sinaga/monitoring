@extends('pdf.layout')
@section('content')
    <h3>
        Laporan Bulanan {{ \Carbon\Carbon::create(null, $bulan)->translatedFormat('F') }} {{ $tahun }}</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Petugas</th>
                <th>Kegiatan</th>
                <th>Tanggal</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($laporan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->petugas->name }}</td>
                    <td>{{ $item->kegiatan->nama_kegiatan }}</td>
                    <td>{{ $item->tanggal_laporan->format('d-m-Y') }}</td>
                    <td>{{ $item->deskripsi_progress }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

