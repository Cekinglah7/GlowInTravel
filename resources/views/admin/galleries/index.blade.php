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
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Tambah Gallery" pageSubtitle="Data Gallery" />
    <x-datatable id="galleryContainer" url="{{ config('app.backendUrl') }}/api/galleries" page="galleries" viewMode="gallery"
        add_type="page" idKey="gallery_id" :columns="[
            [
                'label' => 'Gambar Package',
                'key' => 'images',
                'type' => 'image',
                'altField' => 'gallery-image',
                'backendUrl' => config('app.backendUrl'),
            ],
        ]" :actions="[
            'detail' => false,
            'edit' => false,
            'delete' => false,
            'add' => true,
            'export' => false,
            'detail_type' => 'modal',
        ]" :filters="$filters" pageLength="10" />

    <script>
        window.filterConfig = @json($filters);
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
