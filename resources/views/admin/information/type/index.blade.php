@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Cari berdasarkan'],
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
    <x-breadcrumb pageTitle="Tipe Informasi" pageSubtitle="Daftar Tipe Informasi" />
    <x-datatable id="information-type-table" url="{{ config('app.backendUrl') }}/api/information-types" page="information-types" viewMode="table" add_type="modal"
        idKey="information_type_id" :columns="[
            ['label' => 'Nama Tipe Informasi', 'key' => 'information_type_name'],
        ]" :actions="[
            'detail' => true,
            'edit' => true,
            'delete' => true,
            'add' => true,
            'export' => false,
            'detail_type' => 'modal',
            'edit_type' => 'modal',
        ]" :filters="$filters" pageLength="10"
    />


        <script>
            window.filterConfig = @json($filters);
        </script>
        <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
