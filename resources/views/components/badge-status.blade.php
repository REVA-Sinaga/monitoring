@props(['status'])

@php
    $normalizedStatus = strtolower((string) $status);

    $statusConfig = match ($normalizedStatus) {
        'direncanakan' => [
            'label' => 'Direncanakan',
            'background' => '#7F8C8D',
            'color' => '#FFFFFF',
            'icon' => 'bi-clock',
        ],
        'siap_dikerjakan' => [
            'label' => 'Siap Dikerjakan',
            'background' => '#3498DB',
            'color' => '#FFFFFF',
            'icon' => 'bi-clipboard-check',
        ],
        'dalam_proses' => [
            'label' => 'Dalam Proses',
            'background' => '#F1C40F',
            'color' => '#1A3B5C',
            'icon' => 'bi-arrow-repeat',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'background' => '#27AE60',
            'color' => '#FFFFFF',
            'icon' => 'bi-check-circle',
        ],
        'ditolak' => [
            'label' => 'Ditolak',
            'background' => '#E74C3C',
            'color' => '#FFFFFF',
            'icon' => 'bi-x-circle',
        ],
        default => [
            'label' => str($normalizedStatus)->replace('_', ' ')->title()->toString(),
            'background' => '#7F8C8D',
            'color' => '#FFFFFF',
            'icon' => 'bi-question-circle',
        ],
    };
@endphp

<span
    {{ $attributes->class(['badge', 'd-inline-flex align-items-center gap-1', 'rounded-pill px-3 py-2'])->style(["background-color: {$statusConfig['background']}", "color: {$statusConfig['color']}"]) }}>
    <i class="bi {{ $statusConfig['icon'] }}" aria-hidden="true"></i>
    <span>{{ $statusConfig['label'] }}</span></span>

