@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Search'],
        [
            'id' => 'amenity_type',
            'type' => 'select',
            'placeholder' => 'Pilih Tipe Amenity',
            'dynamicSource' => config('app.backendUrl') . '/api/amenities',
            'field' => 'amenity_type',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
                ['value' => 'amenity_name_asc', 'label' => 'Nama A-Z'],
                ['value' => 'amenity_name_desc', 'label' => 'Nama Z-A'],
                ['value' => 'amenity_type_asc', 'label' => 'Tipe A-Z'],
                ['value' => 'amenity_type_desc', 'label' => 'Tipe Z-A'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Amenities" pageSubtitle="Daftar Amenities" />
    <x-datatable id="amenities-table" url="{{ config('app.backendUrl') }}/api/amenities" page="amenities" add_type="page" viewMode="table" idKey="amenity_id"
        :columns="[
            [
                'label' => 'Ikon',
                'key' => 'icon',
                'type' => 'image',
                'altField' => 'amenity_name',
                'backendUrl' => config('app.backendUrl'),
                'relation' => 'icon', //(Gunakan ini jika ada relasi untuk mengambil gambar)
                'relationField' => 'icon', //(Gunakan ini jika ada relasi untuk mengambil gambar)
                // 'folderPath' => 'amenity/icon', //(Gunakan ini jika ada relasi untuk mengambil gambar)
            ],
            ['label' => 'Nama Amenities', 'key' => 'amenity_name'],
            ['label' => 'Tipe Amenities', 'key' => 'amenity_type'],
        ]" :actions="[
            'detail' => false,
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
