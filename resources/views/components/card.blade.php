{{-- resources/views/components/card.blade.php --}}
@props([
    'url' => null,
    'filters' => [],
    'type' => 'default',
    'perPage' => 9,
    'requireLogin' => false,
    'pagination' => false,
])

<div class="container my-4">
    {{-- Filters --}}
    <div class="row g-3 mb-3 align-items-center">
        @foreach ($filters as $filter)
            @php
                $filterType = $filter['type'] ?? (isset($filter['options']) ? 'select' : 'text');
                $filterId = $filter['id'] ?? $filter['name'] ?? \Illuminate\Support\Str::slug($filter['placeholder'] ?? $filter['label'] ?? 'filter-'.$loop->index);
            @endphp

            @if ($filterType === 'text')
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0"><i data-feather="search"></i></span>
                        <input id="{{ $filterId }}" type="text" class="form-control"
                            placeholder="{{ $filter['placeholder'] ?? $filter['label'] ?? '' }}">
                    </div>
                </div>
            @elseif ($filterType === 'select')
                <div class="col-md-2">
                    <select id="{{ $filterId }}" class="form-select">
                        <option value="">Semua</option>
                        @foreach($filter['options'] ?? [] as $opt)
                            <option value="{{ $opt['value'] ?? $opt['key'] ?? '' }}">{{ $opt['label'] ?? $opt['value'] ?? $opt['key'] ?? '' }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        @endforeach
    </div>

    {{-- Cards grid --}}
    <div id="cardsWrapper"
        class="row g-4 js-list-mb_substr_count"
        data-url="{{ $url }}"
        data-type="{{ $type }}"
        data-perpage="{{ $perPage }}"
        data-pagination-id="cardsPagination"
        data-require-login="{{ $requireLogin ? 'true' : 'false' }}">
    </div>

    {{-- Pagination --}}
    @if($pagination)
        <nav aria-label="Pagination" class="mt-4">
            <ul id="cardsPagination" class="pagination justify-content-center"></ul>
        </nav>
    @endif
</div>

{{-- Pass data to JavaScript --}}
<script>
    // Global configuration for the card component
    window.cardComponentConfig = {
        url: @json($url),
        filters: @json($filters),
        pagination: @json($pagination),
        backendUrl: @json(config('app.backendUrl'))
    };
</script>

{{-- Include the JavaScript component --}}
<script src="{{ asset('js/login-gate.js') }}"></script>
<script src="{{ asset('js/card.js') }}"></script>

