@props(['level'])

@php
    $normalizedLevel = strtolower((string) $level);

    $levelConfig = match ($normalizedLevel) {
        'ringan' => [
            'label' => 'Ringan',
            'background' => '#27AE60',
            'color' => '#FFFFFF',
            'icon' => 'bi-info-circle',
        ],
        'sedang' => [
            'label' => 'Sedang',
            'background' => '#F1C40F',
            'color' => '#1A3B5C',
            'icon' => 'bi-exclamation-circle',
        ],
        'berat' => [
            'label' => 'Berat',
            'background' => '#F39C12',
            'color' => '#FFFFFF',
            'icon' => 'bi-exclamation-triangle',
        ],
        'kritis' => [
            'label' => 'Kritis',
            'background' => '#E74C3C',
            'color' => '#FFFFFF',
            'icon' => 'bi-exclamation-octagon',
        ],
        default => [
            'label' => str($normalizedLevel)->replace('_', ' ')->title()->toString(),
            'background' => '#7F8C8D',
            'color' => '#FFFFFF',
            'icon' => 'bi-question-circle',
        ],
    };
@endphp

<span
    {{ $attributes->class(['badge', 'd-inline-flex align-items-center gap-1', 'rounded-pill px-3 py-2'])->style(["background-color: {$levelConfig['background']}", "color: {$levelConfig['color']}"]) }}>
    <i class="bi {{ $levelConfig['icon'] }}" aria-hidden="true"></i>
    <span>{{ $levelConfig['label'] }}</span></span>

