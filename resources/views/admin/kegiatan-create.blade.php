@extends('layouts.app')
@section('title', 'Buat Kegiatan')
@section('page-title', 'Buat Kegiatan')
@section('content')
    <x-alert />
    <form method="POST" action="{{ route('admin.kegiatan.store') }}" class="card content-card">
        <div class="card-body row g-3">
            @csrf
            @foreach (['nama_kegiatan' => 'Nama Kegiatan', 'nama_sungai_wilayah' => 'Nama Sungai/Wilayah', 'lokasi' => 'Lokasi', 'kecamatan' => 'Kecamatan', 'kabupaten' => 'Kabupaten', 'koordinat' => 'Koordinat (lat, lng)'] as $name => $label)
                <div class="col-md-6">
                    <label class="form-label">{{ $label }}</label>
                    <input class="form-control
@error($name) is-invalid
@enderror" name="{{ $name }}" value="{{ old($name) }}" required>
                    @error($name)
                        <div class="invalid-feedback">{{ $message }}
                        </div>
                    @enderror
                </div>
            @endforeach
            <div class="col-md-4">
                <label class="form-label">Jenis</label>
                <select class="form-select" name="jenis_kegiatan" required>
                    @foreach (['survey', 'pemantauan', 'pemeliharaan'] as $v)
                        <option value="{{ $v }}" @selected(old('jenis_kegiatan') === $v)>{{ ucfirst($v) }}</option>
                    @endforeach
                </select>
            </div>
            @foreach (['tanggal_mulai' => 'Tanggal Mulai', 'tanggal_selesai' => 'Tanggal Selesai', 'target_selesai' => 'Target Selesai'] as $name => $label)
                <div class="col-md-{{ $name === 'target_selesai' ? 4 : 4 }}">
                    <label class="form-label">{{ $label }}</label>
                    <input type="date" class="form-control" name="{{ $name }}" value="{{ old($name) }}" required>
                </div>
            @endforeach
            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" rows="5" name="deskripsi" required>{{ old('deskripsi') }}
</textarea>
            </div>
        </div>
        <div class="card-footer bg-white text-end">
            <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-light">Batal
            </a>
            <button class="btn btn-primary">Simpan Kegiatan</button>
        </div>
    </form>
@endsection

