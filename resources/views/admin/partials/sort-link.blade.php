{{-- Column header that toggles sorting. Expects: $column, $label, $sort, $direction --}}
@php
    $active = $sort === $column;
    $next = $active && $direction === 'desc' ? 'asc' : 'desc';
@endphp
<a class="sort-link" href="{{ request()->fullUrlWithQuery(['sort' => $column, 'direction' => $next, 'page' => null]) }}">
    {{ $label }}
    @if ($active)
        <i class="fa {{ $direction === 'desc' ? 'fa-sort-amount-down' : 'fa-sort-amount-up' }} ml-1"></i>
    @endif
</a>
