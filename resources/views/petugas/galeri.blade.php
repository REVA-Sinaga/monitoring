@extends('layouts.app')
@section('title', 'Galeri Saya')
@section('page-title', 'Galeri Saya')
@section('content')
    <form class="card content-card mb-4">
        <div class="card-body row g-2">
            <div class="col-md-4">
                <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari kegiatan">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="kegiatan_id">
                    <option value="">Semua kegiatan</option>
                    @foreach ($kegiatans as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kegiatan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="tanggal">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary">Filter</button>
            </div>
        </div>
    </form>
    @include('galeri.grid')
@endsection

