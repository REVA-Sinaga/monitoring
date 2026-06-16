@props([
    'judul' => 'Belum ada data',
    'pesan' => 'Data yang Anda cari belum tersedia.',
    'buttonText' => null,
    'buttonUrl' => null,
    'icon' => 'bi-inbox',
])

<div {{ $attributes->class(['text-center py-5 px-3']) }}>
    <div class="mx-auto mb-4" style="max-width: 240px;">
        <svg viewBox="0 0 320 190" class="img-fluid" role="img" aria-label="Ilustrasi data kosong">
            <ellipse cx="160" cy="170" rx="112" ry="12" fill="#DDE5EA"></ellipse>
            <path d="M77 67c0-9 7-16 16-16h134c9 0 16 7 16 16v84c0 9-7 16-16 16H93c-9 0-16-7-16-16V67z" fill="#FFFFFF" stroke="#B8C7D1" stroke-width="4"></path>
            <path d="M77 89h48l15 20h40l15-20h48" fill="none" stroke="#3498DB" stroke-linecap="round" stroke-linejoin="round" stroke-width="5"></path>
            <circle cx="160" cy="62" r="34" fill="#ECF6FC"></circle>
            <circle cx="160" cy="62" r="24" fill="#3498DB"></circle>
            <path d="M151 62h18M160 53v18" stroke="#FFFFFF" stroke-linecap="round" stroke-width="5"></path>
        </svg>
    </div>

    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
        style="width: 48px; height: 48px; color: #1A3B5C; background-color: #E8F3FA;">
        <i class="bi {{ $icon }} fs-4" aria-hidden="true"></i>
    </div>

    <h5 class="mb-2 fw-bold" style="color: #1A3B5C;">{{ $judul }}</h5>
    <p class="mx-auto mb-0 text-muted" style="max-width: 480px;">{{ $pesan }}</p>

    @if (trim((string) $slot) !== '')
        <div class="mt-4">{{ $slot }}</div>
    @elseif ($buttonText && $buttonUrl)
        <a href="{{ $buttonUrl }}" class="btn btn-primary mt-4 px-4">
            {{ $buttonText }}
        </a>
    @endif
</div>

