@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Search'],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
                ['value' => 'partnership_name_asc', 'label' => 'Nama A-Z'],
                ['value' => 'partnership_name_desc', 'label' => 'Nama Z-A'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Partnership" pageSubtitle="Data Partner" />
    <x-datatable id="partnership-table" page="partnerships" viewMode="table" add_type="page" idKey="partnership_id"
        url="{{ config('app.backendUrl') }}/api/partnerships" :columns="[
            [
                'label' => 'Logo Perusahaan',
                'type' => 'image',
                'altField' => 'partnership_name',
                'key' => 'partnership_logo',
                'backendUrl' => config('app.backendUrl'),
            ],
            ['label' => 'Nama Perusahaan', 'key' => 'partnership_name'],
        ]" :actions="[
            'detail' => false,
            'edit' => true,
            'delete' => true,
            'add' => true,
            'export' => false,
            'detail_type' => 'page',
        ]" :filters="$filters"
        pageLength="10" />

    <script>
        window.filterConfig = @json($filters);
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
