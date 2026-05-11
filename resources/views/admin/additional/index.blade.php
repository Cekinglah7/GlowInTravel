@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Search'],
        [
            'id' => 'AdditionalCategoryFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Kategori',
            'dynamicSource' => config('app.backendUrl') . '/api/additional-services',
            'field' => 'additional_service_category.additional_service_category_name',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
                ['value' => 'additional_name_asc', 'label' => 'Nama A-Z'],
                ['value' => 'additional_name_desc', 'label' => 'Nama Z-A'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Additional" pageSubtitle="Daftar Additional" />
    <x-datatable id="additional-table" url="{{ config('app.backendUrl') }}/api/additional-services" page="additional-services"
        viewMode="table" add_type="page" idKey="additional_id" :columns="[
            [
                'label' => 'Gambar Additional',
                'key' => 'thumbnail',
                'type' => 'image',
                'altField' => 'additional_name',
                'backendUrl' => config('app.backendUrl'),
            ],
            ['label' => 'Nama Additional', 'key' => 'additional_name'],
            ['label' => 'Kategori Additional', 'key' => 'additional_service_category.additional_service_category_name'],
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
