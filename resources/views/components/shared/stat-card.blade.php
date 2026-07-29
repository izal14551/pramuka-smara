@props([
    'icon' => 'bi bi-info-circle',
    'label' => '',
    'value' => '0',
    'subtext' => null,
    'variant' => 'green',
])

@php
    $variantClass = match($variant) {
        'red' => 'stat-red',
        'gold' => 'stat-gold',
        'blue' => 'stat-blue',
        'dark' => 'stat-dark',
        default => 'stat-green',
    };
@endphp

<div {{ $attributes->merge(['class' => "stat-card $variantClass"]) }}>
    <div class="stat-icon">
        @if(str_contains($icon, 'bi-') || str_contains($icon, 'bi '))
            <i class="{{ $icon }}"></i>
        @else
            {{ $icon }}
        @endif
    </div>

    <p>{{ $label }}</p>

    <h2>{{ $value }}</h2>

    @if($subtext)
        <small>{{ $subtext }}</small>
    @endif
</div>
