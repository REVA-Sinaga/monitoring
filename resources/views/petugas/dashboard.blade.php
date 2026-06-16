@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Petugas')
@section('content')<x-alert />
    <div class="row g-3 mb-4">
        @foreach ([['Total Tugas Diterima', $statistik['diterima']], ['Tugas Dikerjakan', $statistik['dikerjakan']], ['Tugas Selesai', $statistik['selesai']]] as [$j, $a])
            <div class="col-md-4">
                <x-stat-card :judul="$j" :angka="$a" icon="bi-list-check" warna="#3498DB" />
            </div>
        @endforeach
    </div>
    <h5>Tugas Sedang Dikerjakan</h5>
    <div class="row g-3 mb-4">
        @forelse($tugasAktif as $t)
            <div class="col-md-6">
                <div class="card content-card">
                    <div class="card-body">
                        <h5>{{ $t->kegiatan->nama_kegiatan }}</h5>
                        <div class="progress mb-3">
                            <div class="progress-bar" style="width:{{ $t->kegiatan->progress }}%">{{ number_format($t->kegiatan->progress) }}%</div>
                        </div>
                        <a class="btn btn-primary" href="{{ route('petugas.laporan.create', $t) }}">Buat Laporan</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <x-empty-state judul="Tidak ada tugas aktif" />
            </div>
        @endforelse
    </div>
    <div class="card content-card">
        <div class="card-header bg-white">
            <strong>Laporan Terbaru</strong>
        </div>
        <ul class="list-group list-group-flush">
            @foreach ($laporanTerbaru as $l)
                <li class="list-group-item">{{ $l->kegiatan->nama_kegiatan }} - {{ $l->tanggal_laporan->translatedFormat('d F Y') }}</li>
            @endforeach
        </ul>
    </div>
@endsection

