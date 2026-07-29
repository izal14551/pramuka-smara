@props([
    'variant' => 'warning',
    'title' => '',
    'actionUrl' => null,
    'actionText' => 'Lihat Detail',
])

@php
    $alertClass = match($variant) {
        'success' => 'alert-success',
        'danger' => 'alert-danger',
        'info' => 'alert-info',
        default => 'alert-warning',
    };

    $btnClass = match($variant) {
        'success' => 'btn-success',
        'danger' => 'btn-danger',
        'info' => 'btn-info',
        default => 'btn-warning',
    };
@endphp

<div {{ $attributes->merge(['class' => "alert $alertClass border-0 shadow-sm mb-4"]) }}>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            @if($title)
                <h5 class="mb-1 fw-bold">{{ $title }}</h5>
            @endif

            <p class="mb-0">
                {{ $slot }}
            </p>
        </div>

        @if($actionUrl)
            <a href="{{ $actionUrl }}" class="btn {{ $btnClass }} btn-header">
                {{ $actionText }}
            </a>
        @endif
    </div>
</div>
