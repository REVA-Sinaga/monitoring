@extends('layouts.app')
@section('title', 'Bagikan Tugas')
@section('page-title', 'Bagikan Tugas')
@section('content')
    <x-alert />
    <div class="card content-card">
        <div class="card-body">
            <h5>{{ $kegiatan->nama_kegiatan }}</h5>
            <form method="POST" action="{{ route('admin.tugas.simpan', $kegiatan) }}">
                @csrf<label class="form-label mt-3">Pilih Petugas</label>
                <select class="form-select" name="petugas_id" required>
                    <option value="">Pilih petugas</option>
                    @foreach ($petugas as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->jabatan }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary mt-3">Bagikan Tugas</button>
            </form>
        </div>
    </div>
@endsection

