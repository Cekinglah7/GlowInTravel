@php
    $filters = [
        [
            'id' => 'monthFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Bulan',
            'field' => 'month',
            'dynamicSource' => config('app.backendUrl') . '/api/reports/revenue/months',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'yearFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Tahun',
            'field' => 'year',
            'dynamicSource' => config('app.backendUrl') . '/api/reports/revenue/years',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Package" pageSubtitle="Detail Pendapatan" />
    <x-datatable id="revenue-month" url="{{ config('app.backendUrl') }}/api/reports/revenue/detail-month" slider="true"
        viewMode="table" idKey="revenue-month" page="revenue-month" :columns="[
            ['label' => 'Nama Package', 'key' => 'package_name'],
            ['label' => 'Kategori Package', 'key' => 'category'],
            ['label' => 'Total Booking', 'key' => 'total_booking'],
            ['label' => 'Jumlah Pendapatan', 'key' => 'total_revenue'],
        ]" :actions="['detail' => false, 'edit' => false, 'delete' => false, 'add' => false, 'export' => true]" :filters="$filters"
        pageLength="10" />
    <script>
        window.filterConfig = @json($filters);
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
