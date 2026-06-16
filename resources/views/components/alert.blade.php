@props([
    'dismissible' => true,
])

@php
    $alerts = collect([
        'success' => [
            'class' => 'alert-success',
            'icon' => 'bi-check-circle-fill',
            'title' => 'Berhasil',
        ],
        'error' => [
            'class' => 'alert-danger',
            'icon' => 'bi-x-circle-fill',
            'title' => 'Terjadi Kesalahan',
        ],
        'warning' => [
            'class' => 'alert-warning',
            'icon' => 'bi-exclamation-triangle-fill',
            'title' => 'Perhatian',
        ],
        'info' => [
            'class' => 'alert-info',
            'icon' => 'bi-info-circle-fill',
            'title' => 'Informasi',
        ],
    ]);

    $sessionAlerts = $alerts->filter(fn($config, $type) => session()->has($type))->map(fn($config, $type) => [...$config, 'message' => session($type)]);
@endphp

@foreach ($sessionAlerts as $alert)
    <div
        {{ $attributes->class(['alert', $alert['class'], 'd-flex align-items-start gap-3 border-0 shadow-sm', 'alert-dismissible fade show' => $dismissible])->merge(['role' => 'alert']) }}>
        <i class="bi {{ $alert['icon'] }} fs-5 flex-shrink-0" aria-hidden="true"></i>
        <div class="flex-grow-1">
            <div class="fw-semibold">{{ $alert['title'] }}</div>
            <div>{{ $alert['message'] }}</div>
        </div>

        @if ($dismissible)
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        @endif
    </div>
@endforeach

@if ($errors->any())
    <div
        {{ $attributes->class(['alert', 'alert-danger', 'd-flex align-items-start gap-3 border-0 shadow-sm', 'alert-dismissible fade show' => $dismissible])->merge(['role' => 'alert']) }}>
        <i class="bi bi-x-circle-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
        <div class="flex-grow-1">
            <div class="fw-semibold">Data belum dapat disimpan</div>
            <ul class="mb-0 mt-1 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

        @if ($dismissible)
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        @endif
    </div>
@endif

