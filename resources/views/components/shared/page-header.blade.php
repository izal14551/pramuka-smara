@props([
    'title' => '',
    'subtitle' => null,
    'icon' => null,
])

<div {{ $attributes->merge(['class' => 'card-header app-header d-flex justify-content-between align-items-center flex-wrap gap-3 py-3 px-4']) }}>
    <div class="header-brand-box d-flex align-items-center justify-content-start text-start gap-3">
        @if($icon)
            <div class="card-header-icon flex-shrink-0">
                @if(str_contains($icon, 'bi-') || str_contains($icon, 'bi '))
                    <i class="{{ $icon }}"></i>
                @else
                    <span>{{ $icon }}</span>
                @endif
            </div>
        @endif
        <div class="header-title-text text-start">
            <h4 class="mb-0 fw-bold text-white fs-5 text-start">{{ $title }}</h4>
            @if($subtitle)
                <small class="text-white-50 d-block mt-1 text-start" style="font-size: 0.875rem;">{{ $subtitle }}</small>
            @endif
        </div>
    </div>

    @if(isset($actionSlot) || $slot->isNotEmpty())
        <div class="action-buttons d-flex align-items-center justify-content-start justify-content-md-end gap-2 flex-wrap ms-auto">
            {{ $actionSlot ?? $slot }}
        </div>
    @endif
</div>
