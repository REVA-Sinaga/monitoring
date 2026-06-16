@extends('layouts.app')
@section('title', 'Edit Laporan')
@section('page-title', 'Edit Laporan')
@section('content')<x-alert />
    <form method="POST" enctype="multipart/form-data" action="{{ route('petugas.laporan.update', $laporan) }}" class="card content-card">
        <div class="card-body">
            @csrf
            @method('PUT')<label class="form-label">Tanggal</label>
            <input type="date" name="tanggal_laporan" value="{{ old('tanggal_laporan', $laporan->tanggal_laporan->toDateString()) }}" class="form-control mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi_progress" class="form-control mb-3" rows="5">{{ old('deskripsi_progress', $laporan->deskripsi_progress) }}</textarea>
            <label class="form-label">Ganti Foto</label>
            <input type="file" name="foto" class="form-control mb-2">
            <label>
                <input type="checkbox" name="hapus_foto" value="1"> Hapus foto lama</label>
        </div>
        <div class="card-footer bg-white">
            <button class="btn btn-primary">Perbarui</button>
        </div>
    </form>
@endsection

