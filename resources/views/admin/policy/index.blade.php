@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Search'],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'policy_title_asc', 'label' => 'Judul A-Z'],
                ['value' => 'policy_title_desc', 'label' => 'Judul Z-A'],
                ['value' => 'policy_text_asc', 'label' => 'Deskripsi A-Z'],
                ['value' => 'policy_text_desc', 'label' => 'Deskripsi Z-A'],
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Policy" pageSubtitle="Data Policy" />
    <x-datatable id="policy-table" url="{{ config('app.backendUrl') }}/api/policies" page="policies" viewMode="table" add_type="page" idKey="policy_id" :columns="[
        ['label' => 'Judul', 'key' => 'policy_title'],
        ['label' => 'Deskripsi', 'key' => 'policy_text'],
    ]" :actions="[
        'detail' => true,
        'edit' => true,
        'delete' => true,
        'add' => true,
        'export' => false,
        'detail_type' => 'page',
    ]" :filters="$filters" pageLength="10" />

<script>
    window.filterConfig = @json($filters);
</script>
<script src="{{ asset('js/datatable.js') }}"></script>
@endsection