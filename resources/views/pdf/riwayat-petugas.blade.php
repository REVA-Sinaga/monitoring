@extends('pdf.layout')
@section('content')
    <h3>
        Riwayat Laporan Petugas</h3>
    <p>
        <strong>{{ $petugas->name }}</strong> - {{ $petugas->jabatan }}
    </p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kegiatan</th>
                <th>Jenis</th>
                <th>Tanggal</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($laporan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kegiatan->nama_kegiatan }}</td>
                    <td>{{ $item->kegiatan->jenis_kegiatan }}</td>
                    <td>{{ $item->tanggal_laporan->format('d-m-Y') }}</td>
                    <td>{{ $item->deskripsi_progress }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

