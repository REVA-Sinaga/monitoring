@props(['judul', 'angka', 'icon', 'warna' => '#1A3B5C', 'keterangan' => '', 'url' => null])

@if($url)
    <a href="{{ $url }}" class="stat-link" style="text-decoration: none; display: block; height: 100%; width: 100%;">
@endif
        <div class="stat-card">
            <div class="stat-card-body">
                <div class="stat-icon" style="background-color: {{ $warna }};">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-number" style="color: {{ $warna }};">{{ $angka }}</div>
                    <div class="stat-label">{{ $judul }}</div>
                    @if($keterangan)
                        <div class="stat-desc">{{ $keterangan }}</div>
                    @endif
                </div>
            </div>
        </div>
@if($url)
    </a>
@endif