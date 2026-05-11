@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Cari berdasarkan'],
        [
            'id' => 'typeFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Tipe',
            'dynamicSource' => config('app.backendUrl') . '/api/packages',
            'field' => 'package_type',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'destinationFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Destinasi',
            'dynamicSource' => config('app.backendUrl') . '/api/packages',
            'field' => 'itineraries.itineraryDetails.destination.destination_name',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'priceFilter',
            'type' => 'select',
            'placeholder' => 'Rentang Harga',
            'field' => 'packageprices.price_adult_low_season',
            'options' => [
                ['value' => '0.00-100.00', 'label' => '$ 0 – $ 100'],
                ['value' => '101.00-500.00', 'label' => '$ 101 – $ 500'],
                ['value' => '501.00-1000.00', 'label' => '$ 501 – $ 1.000'],
                ['value' => '1000.00-', 'label' => '>= $ 1.000'],
            ],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'package_name_asc', 'label' => 'Nama A-Z'],
                ['value' => 'package_name_desc', 'label' => 'Nama Z-A'],
                ['value' => 'package_type_desc', 'label' => 'Tipe A-Z'],
                ['value' => 'package_type_asc', 'label' => 'Tipe Z-A'],
                ['value' => 'packageprices.price_adult_low_season_asc', 'label' => 'Harga Low-High'],
                ['value' => 'packageprices.price_adult_low_season_desc', 'label' => 'Harga High-Low'],
                ['value' => 'trip_duration_asc', 'label' => 'Durasi Trip A-Z'],
                ['value' => 'trip_duration_desc', 'label' => 'Durasi Trip Z-A'],
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
            ],
        ],
    ];
@endphp

@extends('admin.layouts.layouts')

@section('content')
    <x-breadcrumb pageTitle="Package" pageSubtitle="Daftar Package" />

    <x-datatable id="package-table" url="{{ config('app.backendUrl') }}/api/packages" page="packages" viewMode="table" add_type="page" idKey="package_id"
        :slider="true" :columns="[
            ['label' => 'Judul Package', 'key' => 'package_name'],
            ['label' => 'Tipe Package', 'key' => 'package_type'],
            [
                'label' => 'Gambar Package',
                'key' => 'thumbnail',
                'type' => 'image',
                'altField' => 'package_name',
                'backendUrl' => config('app.backendUrl'),
            ],
            ['label' => 'Harga', 'key' => 'price_adult_low_season','sortKey' => 'packageprices.price_adult_low_season',],
            ['label' => 'Durasi Trip', 'key' => 'trip_duration'],
            [
                'label' => 'Status',
                'key' => 'package_status',
                'type' => 'toggle',
                'keyPayload' => 'manual_status_override',
            ],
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
