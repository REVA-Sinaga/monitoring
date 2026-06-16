@extends('pdf.layout')
@section('content')
    <h3>
        Laporan Tahunan {{ $tahun }}</h3>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Jumlah Laporan</th>
                <th>Kegiatan Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rekapBulanan as $item)
                <tr>
                    <td>{{ $item['bulan'] }}</td>
                    <td>{{ $item['laporan'] }}</td>
                    <td>{{ $item['selesai'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

