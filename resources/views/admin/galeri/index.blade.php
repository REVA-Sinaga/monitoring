@extends('layouts.app')
@section('title', 'Galeri')
@section('page-title', 'Galeri Dokumentasi')
@section('content')<x-alert />
    <form class="card content-card mb-4">
        <div class="card-body row g-2">
            <div class="col-md-4">
                <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari kegiatan">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="kegiatan_id">
                    <option value="">Semua kegiatan</option>
                    @foreach ($kegiatans as $k)
                        <option value="{{ $k->id }}" @selected(request('kegiatan_id') == $k->id)>{{ $k->nama_kegiatan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="petugas_id">
                    <option value="">Petugas</option>
                    @foreach ($petugas as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary">Filter</button>
            </div>
        </div>
    </form>
    @include('galeri.grid')
@endsection

