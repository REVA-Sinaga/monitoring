@php
    $statusColors = [
        'direncanakan' => '#6c757d',
        'siap_dikerjakan' => '#0DCAF0',
        'dalam_proses' => '#FFC107',
        'selesai' => '#198754',
        'ditolak' => '#DC3545',
    ];
    $color = $statusColors[$status] ?? '#6c757d';
    $label = ucfirst(str_replace('_', ' ', $status));
@endphp

<span style="font-weight: 600; font-size: 0.75rem; color: {{ $color }};">
    {{ $label }}
</span>