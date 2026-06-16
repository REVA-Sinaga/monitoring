@extends('layouts.app')
@section('title', 'Detail Darurat')
@section('page-title', 'Detail Kejadian Darurat')
@section('content')
    <div class="card content-card">
        <div class="card-body">
            <h4>{{ $kejadian->judul }}</h4>
            <x-badge-level :level="$kejadian->level" />
            <p class="mt-3">{{ $kejadian->deskripsi }}</p>
            <p>
                <strong>Kegiatan:</strong> {{ $kejadian->kegiatan->nama_kegiatan }}<br>
                <strong>Petugas:</strong> {{ $kejadian->petugas->name }}<br>
                <strong>Status:</strong> {{ ucfirst($kejadian->status) }}<br>
                <strong>Tindakan:</strong> {{ $kejadian->tindakan_admin ?? '-' }}
            </p>
            @if ($kejadian->foto_path)
                <img src="{{ asset('storage/' . $kejadian->foto_path) }}" class="img-fluid rounded">
            @endif
        </div>
    </div>
@endsection

