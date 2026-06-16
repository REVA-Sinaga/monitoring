@extends('layouts.app')
@section('title', 'Buat Laporan')
@section('page-title', 'Buat Laporan')
@section('content')<x-alert />
    <form method="POST" enctype="multipart/form-data" action="{{ route('petugas.laporan.store', $tugas) }}" class="card content-card">
        <div class="card-body row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label">Foto (JPG/PNG maks 5MB)</label>
                <input id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png" class="form-control" required>
                <img id="preview" class="img-fluid mt-2 d-none" style="max-height:250px">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Laporan</label>
                <input type="date" name="tanggal_laporan" value="{{ old('tanggal_laporan', now()->toDateString()) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi Progress</label>
                <textarea name="deskripsi_progress" class="form-control" rows="5" required>{{ old('deskripsi_progress') }}</textarea>
            </div>
            <div class="col-12 form-check ms-2">
                <input type="checkbox" class="form-check-input" value="1" name="ada_darurat" id="darurat">
                <label class="form-check-label">Ada Kejadian Darurat</label>
            </div>
            <div id="daruratFields" class="row g-3 d-none">
                <div class="col-md-6">
                    <input name="judul_darurat" class="form-control" placeholder="Judul darurat">
                </div>
                <div class="col-md-6">
                    <select name="level_darurat" class="form-select">
                        <option value="">Pilih level</option>
                        @foreach (['ringan', 'sedang', 'berat', 'kritis'] as $v)
                            <option value="{{ $v }}">{{ ucfirst($v) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <textarea name="deskripsi_darurat" class="form-control" placeholder="Deskripsi darurat">
</textarea>
                </div>
                <div class="col-md-6">
                    <input type="file" name="foto_darurat" class="form-control">
                </div>
                <div class="col-md-6">
                    <input name="koordinat_darurat" class="form-control" placeholder="lat, lng">
                </div>
            </div>
        </div>
        <div class="card-footer bg-white">
            <button class="btn btn-primary">Simpan Laporan</button>
        </div>
    </form>
@endsection
@push('scripts')
    <script>
        document.getElementById('darurat').addEventListener('change', e => document.getElementById('daruratFields').classList.toggle('d-none', !e.target.checked));
        document.getElementById('foto').addEventListener('change', e => {
            const p = document.getElementById('preview');
            if (e.target.files[0]) {
                p.src = URL.createObjectURL(e.target.files[0]);
                p.classList.remove('d-none')
            }
        });
    </script>
@endpush

