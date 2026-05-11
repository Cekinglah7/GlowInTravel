@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Search'],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Amenities" pageSubtitle="Daftar Icons" />
    <x-datatable id="icons-table" url="{{ config('app.backendUrl') }}/api/icons" page="icons" add_type="page" viewMode="table"
        idKey="icon_id" :columns="[
            [
                'label' => 'Ikon',
                'key' => 'icon',
                'type' => 'image',
                'altField' => 'icon_name',
                'backendUrl' => config('app.backendUrl'),
                'relation' => 'icon', //(Gunakan ini jika ada relasi untuk mengambil gambar)
                'relationField' => 'icon', //(Gunakan ini jika ada relasi untuk mengambil gambar)
                // 'folderPath' => 'amenity/icon', //(Gunakan ini jika ada relasi untuk mengambil gambar)
            ],
            ['label' => 'Nama Icon', 'key' => 'icon_name'],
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
