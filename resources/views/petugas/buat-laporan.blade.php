@extends('layouts.app')

@section('title', 'Buat Laporan')
@section('page-title', 'Buat Laporan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('petugas.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('petugas.tugas.index') }}">Daftar Tugas</a></li>
    <li class="breadcrumb-item active" aria-current="page">Buat Laporan</li>
@endsection

@section('content')
    <x-alert />

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card content-card border-0 shadow-sm">
                <div class="card-header bg-white border-0 p-3 px-4">
                    <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                        <i class="bi bi-file-earmark-text me-2" style="color: var(--secondary-color);"></i>
                        Buat Laporan Kegiatan
                    </h6>
                </div>

                <div class="card-body p-4">
                    <!-- Info Tugas -->
                    <div class="p-3 rounded mb-4" style="background: #f8f9fa;">
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <span class="badge bg-primary rounded-pill px-3 py-2">
                                <i class="bi bi-clipboard me-1"></i>
                                {{ $tugas->kegiatan->jenis_kegiatan ?? 'Kegiatan' }}
                            </span>
                            <div>
                                <h6 class="mb-0 fw-bold" style="color: var(--primary-color);">
                                    {{ $tugas->kegiatan->nama_kegiatan ?? 'Nama Kegiatan' }}
                                </h6>
                                <p class="mb-0 text-muted small">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $tugas->kegiatan->lokasi ?? 'Lokasi' }}
                                </p>
                            </div>
                            <span class="badge bg-success rounded-pill ms-auto">
                                Progress: {{ $tugas->kegiatan->progress ?? 0 }}%
                            </span>
                        </div>
                    </div>

                    <form action="{{ route('petugas.laporan.store', $tugas->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Foto -->
                        <div class="mb-3">
                            <label for="foto_path" class="form-label fw-semibold">
                                Foto Dokumentasi <span class="text-muted small">(opsional, maks 5MB)</span>
                            </label>
                            <input type="file" name="foto_path" id="foto_path" 
                                   class="form-control @error('foto_path') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/jpg">
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Format: JPG, JPEG, PNG | Maksimal 5MB
                            </div>
                            @error('foto_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Preview Foto -->
                        <div id="fotoPreview" class="mb-3 d-none">
                            <label class="form-label fw-semibold">Preview Foto</label>
                            <img id="previewImage" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label for="deskripsi_progress" class="form-label fw-semibold">
                                Deskripsi Progress <span class="text-danger">*</span>
                            </label>
                            <textarea name="deskripsi_progress" id="deskripsi_progress" rows="5" 
                                      class="form-control @error('deskripsi_progress') is-invalid @enderror" 
                                      placeholder="Jelaskan progress yang telah dilakukan..." required>{{ old('deskripsi_progress') }}</textarea>
                            @error('deskripsi_progress')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- ============================================ -->
                        <!-- ✅ BAGIAN LAPORAN DARURAT -->
                        <!-- ============================================ -->
                        <div class="card mb-4 border border-danger">
                            <div class="card-header bg-danger text-white">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <strong>Laporan Kejadian Darurat</strong>
                            </div>
                            <div class="card-body">

                                <!-- Checkbox Darurat -->
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_darurat" id="is_darurat" value="1" 
                                               class="form-check-input @error('is_darurat') is-invalid @enderror"
                                               style="width: 20px; height: 20px; margin-top: 0; cursor: pointer;">
                                        <label for="is_darurat" class="form-check-label fw-bold text-danger" style="cursor: pointer; font-size: 1rem;">
                                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                            Laporkan sebagai Kejadian Darurat
                                        </label>
                                        <p class="mb-0 text-muted small mt-1" style="font-size: 0.75rem; padding-left: 32px;">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Centang jika terjadi kejadian darurat yang memerlukan penanganan segera.
                                        </p>
                                        @error('is_darurat')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- LEVEL KEJADIAN -->
                                <div class="mb-3" id="levelContainer" style="display: none;">
                                    <label for="level" class="form-label fw-semibold">
                                        Level Kejadian <span class="text-danger">*</span>
                                    </label>
                                    <select name="level" id="level" class="form-select @error('level') is-invalid @enderror">
                                        <option value="">-- Pilih Level --</option>
                                        <option value="ringan" {{ old('level') == 'ringan' ? 'selected' : '' }}>🟢 Ringan</option>
                                        <option value="sedang" {{ old('level') == 'sedang' ? 'selected' : '' }}>🟡 Sedang</option>
                                        <option value="berat" {{ old('level') == 'berat' ? 'selected' : '' }}>🟠 Berat</option>
                                        <option value="kritis" {{ old('level') == 'kritis' ? 'selected' : '' }}>🔴 Kritis</option>
                                    </select>
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Pilih level keparahan kejadian darurat.
                                    </div>
                                    @error('level')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- LOKASI KOORDINAT -->
                                <div class="mb-3" id="koordinatContainer" style="display: none;">
                                    <label for="lokasi_koordinat" class="form-label fw-semibold">
                                        Koordinat Lokasi <span class="text-muted small">(opsional)</span>
                                    </label>
                                    <input type="text" name="lokasi_koordinat" id="lokasi_koordinat" 
                                           class="form-control @error('lokasi_koordinat') is-invalid @enderror" 
                                           placeholder="Contoh: 2.9211000, 99.6989000"
                                           value="{{ old('lokasi_koordinat') }}">
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Masukkan koordinat lokasi kejadian (latitude, longitude).
                                    </div>
                                    @error('lokasi_koordinat')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary" id="btnSubmit">
                                <i class="bi bi-send me-1"></i>
                                Kirim Laporan
                            </button>
                            <a href="{{ route('petugas.tugas.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Preview foto
    document.getElementById('foto_path').addEventListener('change', function(e) {
        const preview = document.getElementById('fotoPreview');
        const image = document.getElementById('previewImage');
        
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(event) {
                image.src = event.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(this.files[0]);
        } else {
            preview.classList.add('d-none');
        }
    });

    // Tampilkan/Sembunyikan input darurat berdasarkan checkbox
    document.getElementById('is_darurat').addEventListener('change', function() {
        const levelContainer = document.getElementById('levelContainer');
        const koordinatContainer = document.getElementById('koordinatContainer');
        
        if (this.checked) {
            // Konfirmasi
            if (!confirm('⚠️ PERINGATAN!\n\nAnda akan melaporkan kejadian ini sebagai DARURAT.\n\nLaporan akan langsung dikirim ke Admin dan Pimpinan.\n\nApakah Anda yakin?')) {
                this.checked = false;
                levelContainer.style.display = 'none';
                koordinatContainer.style.display = 'none';
                return;
            }
            
            // Tampilkan input tambahan
            levelContainer.style.display = 'block';
            koordinatContainer.style.display = 'block';
            
            // Set required
            document.getElementById('level').setAttribute('required', 'required');
            
            // Scroll ke level
            setTimeout(function() {
                document.getElementById('level').focus();
            }, 300);
        } else {
            levelContainer.style.display = 'none';
            koordinatContainer.style.display = 'none';
            document.getElementById('level').removeAttribute('required');
        }
    });

    // Jika checkbox sudah dicentang karena old value, tampilkan input
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('is_darurat').checked) {
            document.getElementById('levelContainer').style.display = 'block';
            document.getElementById('koordinatContainer').style.display = 'block';
            document.getElementById('level').setAttribute('required', 'required');
        }
    });
</script>
@endpush