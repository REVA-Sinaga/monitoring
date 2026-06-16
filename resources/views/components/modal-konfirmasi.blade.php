@props([
    'id',
    'judul' => 'Konfirmasi Aksi',
    'pesan' => 'Apakah Anda yakin ingin melanjutkan aksi ini?',
    'action' => null,
    'method' => 'POST',
    'buttonText' => 'Ya, Lanjutkan',
    'buttonClass' => 'btn-danger',
    'icon' => 'bi-exclamation-triangle',
    'iconColor' => '#E74C3C',
    'formId' => null,
])

@php
    $httpMethod = strtoupper($method);
    $resolvedFormId = $formId ?: "{$id}Form";
@endphp

<div {{ $attributes->class(['modal fade']) }} id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="{{ $id }}Label">
                    {{ $judul }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body text-center px-4 py-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                    style="
                        width: 72px;
                        height: 72px;
                        color: {{ $iconColor }};
                        background-color: color-mix(in srgb, {{ $iconColor }} 12%, white);
                    ">
                    <i class="bi {{ $icon }} fs-1" aria-hidden="true"></i>
                </div>

                <h5 class="fw-bold mb-2">{{ $judul }}</h5>
                <p class="text-muted mb-0">{{ $pesan }}</p>

                @if (trim((string) $slot) !== '')
                    <div class="mt-3 text-start">{{ $slot }}</div>
                @endif
            </div>

            <div class="modal-footer border-0 justify-content-center pt-0 pb-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                    Batal</button>

                @if ($action)
                    <form id="{{ $resolvedFormId }}" method="POST" action="{{ $action }}">
                        @csrf
                        @if (!in_array($httpMethod, ['GET', 'POST'], true))
                            @method($httpMethod)
                        @endif

                        <button type="submit" class="btn {{ $buttonClass }} px-4">
                            {{ $buttonText }}</button>
                    </form>
                @else
                    <button type="button" class="btn {{ $buttonClass }} px-4" data-confirm-button>
                        {{ $buttonText }}</button>
                @endif
            </div>
        </div>
    </div>
</div>

