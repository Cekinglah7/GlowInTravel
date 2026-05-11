@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Search'],
        [
            'id' => 'coupon_status',
            'type' => 'select',
            'placeholder' => 'Pilih Status Kupon',
            'dynamicSource' => config('app.backendUrl') . '/api/coupons',
            'field' => 'coupon_status',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'coupon_type',
            'type' => 'select',
            'placeholder' => 'Pilih Tipe Kupon',
            'dynamicSource' => config('app.backendUrl') . '/api/coupons',
            'field' => 'coupon_type',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'coupon_name_asc', 'label' => 'Nama A-Z'],
                ['value' => 'coupon_name_desc', 'label' => 'Nama Z-A'],
                ['value' => 'coupon_code_asc', 'label' => 'Kode A-Z'],
                ['value' => 'coupon_code_desc', 'label' => 'Kode Z-A'],
                ['value' => 'coupon_valid_from_desc', 'label' => 'Masa Berlaku Terbaru'],
                ['value' => 'coupon_valid_from_asc', 'label' => 'Masa Berlaku Terlama'],
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Kupon" pageSubtitle="Daftar Kupon" />
    <x-datatable id="coupon-table" url="{{ config('app.backendUrl') }}/api/coupons" page="coupons" viewMode="table" add_type="page" slider="false" idKey="coupon_id" :columns="[
        ['label' => 'Nama Kupon', 'key' => 'coupon_name'],
        ['label' => 'Kode Kupon', 'key' => 'coupon_code'],
        ['label' => 'Diskon', 'key' => 'coupon_value'],
        ['label' => 'Kuota', 'key' => 'coupon_quota'],
        ['label' => 'Masa Berlaku', 'key' => 'coupon_valid_from'],
        ['label' => 'Status', 'key' => 'coupon_status'],
    ]" :actions="[
        'detail' => true,
        'detail_type' => 'modal',
        'edit' => true,
        'delete' => true,
        'add' => true,
        'export' => false,
    ]" :filters="$filters" pageLength="10" />

    <script>
        window.filterConfig = @json($filters);
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection