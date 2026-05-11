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
    <x-breadcrumb pageTitle="Carousel" pageSubtitle="Data Carousel" />
    <x-datatable id="carousel-table" url="{{ config('app.backendUrl') }}/api/carousels" page="carousels" viewMode="table"
        add_type="page" idKey="carousel_id" :columns="[
            [
                'label' => 'Gambar Carousel',
                'key' => 'carousel_image',
                'type' => 'image',
                'altField' => 'carousel-image',
                'backendUrl' => config('app.backendUrl'),
            ],
            ['label' => 'Title', 'key' => 'carousel_title'],
            ['label' => 'Sub Title', 'key' => 'carousel_subtitle'],
            ['label' => 'Description', 'key' => 'carousel_description'],
        ]" :actions="[
            'detail' => true,
            'edit' => true,
            'delete' => true,
            'add' => true,
            'export' => false,
            'detail_type' => 'modal',
        ]" :filters="$filters" pageLength="10" />

    <script>
        window.filterConfig = @json($filters);
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection

