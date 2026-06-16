@props([
    'icon' => 'bi-bar-chart',
    'judul',
    'angka',
    'warna' => '#1A3B5C',
    'keterangan' => null,
    'url' => null,
])

@php
    $cardContent = trim((string) $slot);
@endphp

<div {{ $attributes->class(['card border-0 h-100 shadow-sm overflow-hidden']) }}>
    <div class="card-body position-relative p-4">
        <span class="position-absolute top-0 start-0 h-100" style="width: 5px; background-color: {{ $warna }};" aria-hidden="true"></span>

        <div class="d-flex align-items-center justify-content-between gap-3">
            <div class="min-w-0">
                <div class="mb-2 text-muted small fw-semibold text-uppercase">
                    {{ $judul }}
                </div>
                <div class="fs-2 fw-bold lh-1" style="color: {{ $warna }};">
                    {{ $angka }}
                </div>

                @if ($keterangan)
                    <div class="mt-2 text-muted small">{{ $keterangan }}</div>
                @endif

                @if ($cardContent !== '')
                    <div class="mt-2 text-muted small">{{ $slot }}</div>
                @endif
            </div>

            <div class="d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-3"
                style="
                    width: 58px;
                    height: 58px;
                    color: {{ $warna }};
                    background-color: color-mix(in srgb, {{ $warna }} 14%, white);
                ">
                <i class="bi {{ $icon }} fs-3" aria-hidden="true"></i>
            </div>
        </div>

        @if ($url)
            <a href="{{ $url }}" class="stretched-link" aria-label="Lihat detail {{ $judul }}"></a>
        @endif
    </div>
</div>

