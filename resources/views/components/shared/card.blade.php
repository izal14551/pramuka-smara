@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'headerClass' => 'app-header',
    'bodyClass' => '',
])

<div {{ $attributes->merge(['class' => 'card shadow-sm border-0 dashboard-card h-100']) }}>
    @if($title || isset($headerAction))
        <div class="card-header {{ $headerClass }} d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                @if($title)
                    <h5 class="mb-0 d-flex align-items-center gap-2">
                        @if($icon)
                            @if(str_contains($icon, 'bi-') || str_contains($icon, 'bi '))
                                <i class="{{ $icon }}"></i>
                            @else
                                <span>{{ $icon }}</span>
                            @endif
                        @endif
                        {{ $title }}
                    </h5>
                @endif

                @if($subtitle)
                    <small class="d-block mt-1">{{ $subtitle }}</small>
                @endif
            </div>

            @if(isset($headerAction))
                <div>
                    {{ $headerAction }}
                </div>
            @endif
        </div>
    @endif

    <div class="card-body {{ $bodyClass }}">
        {{ $slot }}
    </div>
</div>
