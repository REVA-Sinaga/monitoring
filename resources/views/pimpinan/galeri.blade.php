@extends('layouts.app')
@section('title', 'Galeri')
@section('page-title', 'Galeri Dokumentasi')
@section('content')
    <form class="card content-card mb-4">
        <div class="card-body row g-2">
            <div class="col-md-5">
                <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari kegiatan">
            </div>
            <div class="col-md-5">
                <select class="form-select" name="kegiatan_id">
                    <option value="">Semua kegiatan</option>
                    @foreach ($kegiatans as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kegiatan }}</option>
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

