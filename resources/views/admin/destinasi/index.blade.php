@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Search'],
        [
            'id' => 'province_name',
            'type' => 'select',
            'placeholder' => 'Pilih Provinsi',
            'dynamicSource' => config('app.backendUrl') . '/api/destinations',
            'field' => 'city.province.province_name',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'destination_name_asc', 'label' => 'Nama A-Z'],
                ['value' => 'destination_name_desc', 'label' => 'Nama Z-A'],
                ['value' => 'city.city_name_asc', 'label' => 'Kota A-Z'],
                ['value' => 'city.city_name_desc', 'label' => 'Kota Z-A'],
                ['value' => 'city.province.province_name_asc', 'label' => 'Prov A-Z'],
                ['value' => 'city.province.province_name_desc', 'label' => 'Prov Z-A'],
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Destinasi" pageSubtitle="Daftar Destinasi" />
    <x-datatable id="destination-table" url="{{ config('app.backendUrl') }}/api/destinations" page="destinations" viewMode="table" add_type="page"
        idKey="destination_id" slider="false" :columns="[
            [
                'label' => 'Gambar',
                'key' => 'thumbnail',
                'type' => 'image',
                'altField' => 'destination_name',
                'backendUrl' => config('app.backendUrl'),
            ],
            ['label' => 'Nama Destinasi', 'key' => 'destination_name'],
            ['label' => 'Kota', 'key' => 'city_name'],
            ['label' => 'Provinsi', 'key' => 'province_name'],
        ]" :actions="[
            'detail' => true,
            'detail_type' => 'page',
            'edit' => true,
            'delete' => true,
            'add' => true,
            'export' => false,
        ]" :filters="$filters" pageLength="10" />

    <script>
        window.filterConfig = @json($filters);
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
