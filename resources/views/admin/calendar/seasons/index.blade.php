@php
    $filters = [['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Search']];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Seasons" pageSubtitle="Data Seasons" />
    <x-datatable id="season-table" url="{{ config('app.backendUrl') }}/api/seasons" page="seasons" viewMode="table"
        add_type="page" idKey="season_id" add_type="modal" :columns="[
            ['label' => 'Nama', 'key' => 'season_description'],
            ['label' => 'Tanggal', 'key' => 'season_date_start'],
        ]" :actions="[
            'detail' => true,
            'detail_type' => 'modal',
            'edit' => true,
            'delete' => true,
            'add' => true,
            'export' => false,
            'edit_type' => 'modal',
        ]" :filters="$filters"
        pageLength="10" />

    <script>
        window.filterConfig = @json($filters);
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
