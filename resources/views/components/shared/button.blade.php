@props([
    'type' => 'submit',
    'variant' => 'primary',
    'fullWidth' => true,
])

@php
    $baseClass = match($variant) {
        'secondary' => 'btn-secondary-custom',
        'danger' => 'btn-danger-custom',
        'outline' => 'btn-outline-custom',
        default => 'btn-login',
    };

    $widthClass = $fullWidth ? 'w-100' : '';
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "$baseClass $widthClass"]) }}>
    {{ $slot }}
</button>
