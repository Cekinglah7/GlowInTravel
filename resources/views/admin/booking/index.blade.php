@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Cari berdasarkan'],
        [
            'id' => 'seasonFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Season',
            'field' => 'seasons.season_name',
            'options' => [
                ['value' => 'Low Season', 'label' => 'Low Season'],
                ['value' => 'High Season', 'label' => 'High Season'],
            ],
        ],
        [
            'id' => 'bookingDateFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Tanggal',
            'dynamicSource' => config('app.backendUrl') . '/api/bookings',
            'field' => 'booking_date',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'packageCategoryFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Kategori',
            'dynamicSource' => config('app.backendUrl') . '/api/bookings',
            'field' => 'packages.package_category',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'statusFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Status',
            'dynamicSource' => config('app.backendUrl') . '/api/bookings',
            'field' => 'status',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'package_name_desc', 'label' => 'Nama Package A-Z'],
                ['value' => 'package_name_asc', 'label' => 'Nama Package Z-A'],
                ['value' => 'booking_date_desc', 'label' => 'Terbaru'],
                ['value' => 'booking_date_asc', 'label' => 'Terlama'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Bookings" pageSubtitle="Daftar Booking" />
    <x-datatable id="booking-table" url="{{ config('app.backendUrl') }}/api/bookings" page="bookings" viewMode="table" idKey="booking_id" :columns="[
        ['label' => 'Nama', 'key' => 'users.name'],
        ['label' => 'Package', 'key' => 'packages.package_name'],
        ['label' => 'Season', 'key' => 'seasons.season_name'],
        ['label' => 'Tanggal', 'key' => 'booking_date'],
        ['label' => 'Kategori', 'key' => 'packages.package_category'],
        ['label' => 'Status', 'key' => 'status'],
    ]" :actions="[
        'detail' => true,
        'edit' => true,
        'delete' => false,
        'add' => false,
        'export' => false,
        'detail_type' => 'page',
    ]" :filters="$filters" pageLength="10" />

<script>
    window.filterConfig = @json($filters);
</script>
<script src="{{ asset('js/datatable.js') }}"></script>
@endsection