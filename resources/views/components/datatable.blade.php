@props([
    'id',
    'url',
    'columns',
    'page',
    'viewMode',
    'add_type',
    'slider' => false,
    'idKey' => null,
    'backendUrl' => config('app.backendUrl'),
    'actions' => [
        'detail' => false,
        'detail_type' => '',
        'edit' => false,
        'delete' => false,
        'add' => false,
        'export' => false,
    ],
    'filters' => [],
    'pageLength' => 10,
])



<div class="search-box p-4 rounded mb-3 box-shadow custom-dropdown">
    <form class="forms-sample">
        <div class="row align-items-center">
            @foreach ($filters as $filter)
                <div class="col-lg-{{ $filter['col'] ?? 2 }} col-md-4 mb-2">
                    @if ($filter['type'] === 'text')
                        <div class="input-group border border-2 rounded rounded-sm" style="height: 52px;">
                            <span class="input-group-text bg-white border-0">
                                <i data-feather="search"></i>
                            </span>
                            <input type="text" id="{{ $filter['id'] }}" placeholder="{{ $filter['placeholder'] }}"
                                class="form-control border-0">
                        </div>
                    @elseif ($filter['type'] === 'select')
                        <div class="dropdown custom-dropdown option-select" data-select-id="{{ $filter['id'] }}">
                            <button class="dropdown-toggle" type="button" id="{{ $filter['id'] }}Dropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="selected-label" style="color: #adb5bd">{{ $filter['placeholder'] }}</span>
                            </button>
                            <ul class="dropdown-menu w-100" aria-labelledby="{{ $filter['id'] }}Dropdown"></ul>
                            <input type="hidden" name="{{ $filter['id'] }}" id="{{ $filter['id'] }}">
                        </div>
                    @endif
                </div>
            @endforeach

            @if ($actions['add'])
                <div class="col-lg-2 ms-auto text-end">
                    @if ($add_type === 'page')
                        <a href="{{ url('admin/' . $page . '/create') }}" class="btn btn-secondary"
                            style="font-size: 16px;"><i class="link-icon" data-feather="plus"></i>Tambah</a>
                    @elseif ($add_type === 'modal' && $page === 'information-types')
                        <button type="button" class="btn btn-secondary" style="font-size: 16px;"
                            onclick="addInformationsType()">
                            <i class="link-icon" data-feather="plus"></i>Tambah
                        </button>
                    @elseif ($add_type === 'modal' && $page === 'preview-destinations')
                        <button type="button" class="btn btn-secondary" style="font-size: 16px;"
                            onclick="addDestinationPreview()">
                            <i class="link-icon" data-feather="plus"></i>Tambah
                        </button>
                    @elseif ($add_type === 'modal' && $page === 'additional-service-categories')
                        <button type="button" class="btn btn-secondary" style="font-size: 16px;"
                            onclick="addAdditionalServiceCategories()">
                            <i class="link-icon" data-feather="plus"></i>Tambah
                        </button>
                    @elseif ($add_type === 'modal' && $page === 'seasons')
                        <button type="button" class="btn btn-secondary" style="font-size: 16px;" onclick="addSeason()">
                            <i class="link-icon" data-feather="plus"></i>Tambah
                        </button>
                    @endif
                </div>
            @endif
            @if ($actions['export'] == true)
                
                <div class="col-md-4 col-lg-4 col-sm-12 ms-auto text-end">
                    <a id="export-pdf" href="" target="_blank" class="btn btn-danger me-2"
                        style="font-size: 16px;">
                        <i class="link-icon" data-feather="file-text"></i> PDF
                    </a>
                    <a id="export-xlsx" href="" target="_blank" class="btn btn-success" style="font-size: 16px;">
                        <i class="link-icon" data-feather="file"></i> XLS
                    </a>
                </div>
            @endif

        </div>
    </form>
</div>
@if ($page === 'packages' || $page === 'informations')
    <div class="card mb-3">
        <div class="card-body d-flex align-items-center flex-wrap">
            <i data-feather="check-square" class="me-2" style="color: #E15932;"></i>
            <div class="d-flex flex-column flex-grow-1">
                <span class="me-3 fw-semibold">
                    @if ($page === 'packages')
                        Pilih Preview Package (<span id="selected-count">0</span>/10)
                    @else
                        Pilih Preview Information (<span id="selected-count">0</span>/10)
                    @endif
                </span>
            </div>
            @php
                $uploadUrl =
                    $page === 'packages'
                        ? config('app.backendUrl') . '/api/preview-packages'
                        : config('app.backendUrl') . '/api/preview-informations';
            @endphp
            <form action="{{ $uploadUrl }}" class="ms-auto d-flex align-items-center" id="preview-form">
                @csrf
                @if ($page === 'packages')
                    <input type="hidden" name="package_ids" id="package_ids[]" value="">
                    <input type="hidden" name="preview_package_id" id="preview_package_id" value="">
                @else
                    <input type="hidden" name="information_ids" id="information_ids[]" value="">
                    <input type="hidden" name="preview_information_id" id="preview_information_id" value="">
                @endif
                <button type="submit" class="btn btn-primary" style="font-size: 16px;" id="upload-btn">
                    <i class="link-icon" data-feather="upload"></i> Unggah
                </button>
            </form>
            <small class="text-muted w-100 mt-2">
                Silakan pilih paket yang diinginkan dengan mengklik kotak centang pada daftar di bawah ini. Setelah
                selesai memilih, klik tombol "Unggah" untuk menambahkan paket yang telah dipilih.
            </small>
        </div>
    </div>
@endif

@if ($viewMode === 'table')
    <div class="row mt-4">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="table-responsive">
                    <table class="table" style="width:100%;border-radius:0.5rem;overflow:hidden;">
                        @isset($header)
                            {!! $header !!}
                        @else
                            <thead style="background-color:#E15932;">
                                <tr>
                                    @if ($page === 'packages' || $page === 'informations')
                                        <th style="color: white; text-transform: none;">PILIH</th>
                                    @endif
                                    <th style="color:#fff; width: 60px;">No</th>
                                    @foreach ($columns as $col)
                                        <th
                                            style="color:#fff;cursor:pointer"
                                            data-key="{{ $col['key'] }}"
                                            @if ($col['key'] === 'rating' || $col['key'] === 'total_booking') class="text-center" @endif
                                        >
                                            {{ $col['label'] }}
                                            <span class="sort-icon"
                                                data-sort="{{ $col['sortKey'] ?? $col['key'] }}"></span>
                                        </th>
                                    @endforeach
                                    @if ($actions['detail'] || $actions['edit'] || $actions['delete'])
                                        <th class="text-center" style="color:#fff">Actions</th>
                                    @endif
                                </tr>
                            </thead>
                        @endisset

                        <tbody id="{{ $id }}"></tbody>
                    </table>

                </div>
            </div>
        </div>
    @elseif($viewMode === 'gallery')
        <div class="row mt-4">
            <div class="col-md-12 grid-margin">
                <div class="row" id="{{ $id }}">
                    <!-- Data akan diisi melalui JavaScript -->
                </div>
            </div>
        </div>
@endif

{{-- Pagination --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
    <div class="dataTables_info d-flex flex-column flex-sm-row align-items-start align-items-sm-center">
        <div class="row g-2 align-items-center flex-nowrap">
            <div class="col-auto">
                <p class="mb-0">Menampilkan</p>
            </div>
            <div class="col-auto">
                <select id="perPageSelect" class="form-select w-auto px-2" style="min-width: 60px;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <div class="col-auto">
                <p class="mb-0 info-count">dari 500</p>
            </div>
        </div>
    </div>
    <div class="dataTables_paginate">
        <ul class="pagination m-0 justify-content-center">
            <li class="paginate_button page-item"><a href="#" class="page-link">Previous</a></li>
            <li class="paginate_button page-item active"><a href="#" class="page-link">1</a></li>
            <li class="paginate_button page-item"><a href="#" class="page-link">2</a></li>
            <li class="paginate_button page-item"><a href="#" class="page-link">3</a></li>
            <li class="paginate_button page-item"><a href="#" class="page-link">Next</a></li>
        </ul>
    </div>
</div>

{{-- PASANG CONFIG UNTUK filters.js --}}
<script>
    window.tableConfig = {
        url: "{{ $url }}",
        tableBodyId: "{{ $id }}",
        viewMode: "{{ $viewMode }}",
        columns: @json($columns),
        actions: @json($actions),
        idKey: "{{ $idKey }}",
        backendUrl: "{{ $backendUrl }}",
        page: "{{ $page }}",
        defaultSortBy: "created_at",
        defaultSortOrder: "desc",
        pageLength: {{ $pageLength ?? 10 }},
        slider: @json($slider),
    };
    window.filterConfig = @json($filters);
</script>
<script src="{{ asset('js/datatable.js') }}"></script>
