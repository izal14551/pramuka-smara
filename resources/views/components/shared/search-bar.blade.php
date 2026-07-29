@props([
    'action' => '',
    'name' => 'search',
    'value' => '',
    'placeholder' => 'Cari data...',
])

<form method="GET" action="{{ $action }}" class="mb-4 search-bar-widget">
    <div class="input-group shadow-sm rounded-3 overflow-hidden">
        <span class="input-group-text bg-white border-end-0 text-success ps-3">
            <i class="bi bi-search"></i>
        </span>
        <input
            type="text"
            name="{{ $name }}"
            class="form-control border-start-0 ps-1"
            value="{{ request($name, $value) }}"
            placeholder="{{ $placeholder }}"
            autocomplete="off"
        >
        <button type="submit" class="btn btn-success px-4">
            <i class="bi bi-search me-1"></i> Cari
        </button>
        @if(request($name))
            <a href="{{ $action }}" class="btn btn-secondary px-3">
                <i class="bi bi-arrow-clockwise me-1"></i> Reset
            </a>
        @endif
    </div>
</form>
