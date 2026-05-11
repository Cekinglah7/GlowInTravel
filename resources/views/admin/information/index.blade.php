@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Cari berdasarkan'],
        [
            'id' => 'typeFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Kategori',
            'dynamicSource' => config('app.backendUrl') . '/api/informations',
            'field' => 'information_type',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'title_asc', 'label' => 'Judul A-Z'],
                ['value' => 'title_desc', 'label' => 'Judul Z-A'],
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Informasi" pageSubtitle="Daftar Informasi" />
    <x-datatable id="information-table" url="{{ config('app.backendUrl') }}/api/informations" page="informations" viewMode="table" add_type="page"
        idKey="information_id" :columns="[
            ['label' => 'Penulis', 'key' => 'writer'],
            ['label' => 'Judul', 'key' => 'title'],
            ['label' => 'Deskripsi', 'key' => 'description'],
            ['label' => 'Kategori', 'key' => 'information_type_name'],
            [
                'label' => 'Gambar',
                'key' => 'thumbnail',
                'type' => 'image',
                'altField' => 'title',
                'backendUrl' => config('app.backendUrl'),
            ],
            ['label' => 'Tanggal Dibuat', 'key' => 'created_at'],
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
