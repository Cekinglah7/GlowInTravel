@php
    $filters = [
        [
            'id' => 'searchName',
            'type' => 'text',
            'placeholder' => 'Search',
        ],
        [
            'id' => 'nationality',
            'type' => 'select',
            'placeholder' => 'Pilih Negara',
            'dynamicSource' => config('app.backendUrl') . '/api/users',
            'field' => 'nationality',
            'options' => [
                ['value' => '', 'label' => 'Semua'],
            ],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'email_asc', 'label' => 'Email A-Z'],
                ['value' => 'email_desc', 'label' => 'Email Z-A'],
                ['value' => 'name_asc', 'label' => 'Nama A-Z'],
                ['value' => 'name_desc', 'label' => 'Nama Z-A'],
                ['value' => 'nationality_asc', 'label' => 'Negara A-Z'],
                ['value' => 'nationality_desc', 'label' => 'Negara Z-A'],
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
            ],
        ],
    ];
@endphp

@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Traveler" pageSubtitle="Data Traveler" />
    <x-datatable 
        id="users-table"
        page="travelers"
        add_type="page"
        slider="false"
        viewMode="table"
        idKey="user_id"
        url="{{ config('app.backendUrl') }}/api/users"
        :columns="[ 
            ['label' => 'Nama', 'key' => 'name'],
            ['label' => 'Email', 'key' => 'email'],
            ['label' => 'Negara', 'key' => 'nationality'],
        ]"
        :actions="[
            'detail' => true,
            'edit' => false,
            'delete' => true,
            'add' => false,
            'export' => false,
            'detail_type' => 'page',
        ]"
        :filters="$filters"
        pageLength="10"
    />
    <script>
        window.filterConfig = @json($filters);
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
