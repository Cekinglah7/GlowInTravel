@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Cari berdasarkan'],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'title_desc', 'label' => 'Judul A-Z'],
                ['value' => 'title_asc', 'label' => 'Judul Z-A'],
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Kategori Additional" pageSubtitle="Daftar Kategori Additional" />
    <x-datatable id="additional-category-table" url="{{ config('app.backendUrl') }}/api/additional-service-categories" page="additional-service-categories" viewMode="table" add_type="modal"
        idKey="additional_service_category_id" :columns="[
            ['label' => 'Nama Kategori Additional', 'key' => 'additional_service_category_name'],
        ]" :actions="[
            'detail' => false,
            'edit' => true,
            'delete' => true,
            'add' => true,
            'export' => false,
            'detail_type' => 'modal',
            'edit_type' => 'modal',
        ]" :filters="$filters" pageLength="10" />
        <script>
            window.filterConfig = @json($filters);
        </script>
        <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
