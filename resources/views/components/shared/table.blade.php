@props([
    'headers' => [],
    'pagination' => null,
    'minWidth' => '850px',
    'striped' => true,
    'hover' => true,
    'bordered' => true,
    'nowrap' => false,
    'fixed' => false,
])

@php
    $tableClasses = 'table align-middle mb-0';
    if ($striped) $tableClasses .= ' table-striped';
    if ($hover) $tableClasses .= ' table-hover';
    if ($bordered) $tableClasses .= ' table-bordered';
    if ($nowrap) $tableClasses .= ' text-nowrap';
    
    $tableStyle = "min-width: {$minWidth};";
    if ($fixed) {
        $tableStyle .= " table-layout: fixed; width: 100%;";
    }
@endphp

<div class="table-responsive rounded-3 shadow-sm border mb-0" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
    <table {{ $attributes->merge(['class' => $tableClasses]) }} style="{{ $tableStyle }}">
        @if(count($headers) > 0)
            <colgroup>
                @foreach($headers as $header)
                    @php
                        $style = is_array($header) ? ($header['style'] ?? '') : '';
                    @endphp
                    <col style="{{ $style }}">
                @endforeach
            </colgroup>
            <thead class="table-success text-center">
                <tr>
                    @foreach($headers as $header)
                        @php
                            $label = is_array($header) ? ($header['label'] ?? '') : $header;
                            $class = is_array($header) ? ($header['class'] ?? '') : '';
                            $style = is_array($header) ? ($header['style'] ?? '') : '';
                        @endphp
                        <th class="{{ $class }}" style="padding: 12px 14px; {{ $style }}">
                            {{ $label }}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>

@if($pagination)
    <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-3">
        <small class="text-muted fw-semibold">
            Menampilkan {{ $pagination->firstItem() ?? 0 }} - {{ $pagination->lastItem() ?? 0 }} dari total {{ $pagination->total() }} data
        </small>
        <div class="pagination-wrapper">
            {{ $pagination->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif
