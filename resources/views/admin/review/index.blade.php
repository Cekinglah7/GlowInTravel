@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Search'],
        [
            'id' => 'RatingFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Rating',
            'field' => 'rating',
            'options' => [
                ['value' => '1 - 1.99', 'label' => '1.0 ⭐ - 1.9 ⭐'],
                ['value' => '2 - 2.99', 'label' => '2.0 ⭐ - 2.9 ⭐'],
                ['value' => '3 - 3.99', 'label' => '3.0 ⭐ - 3.9 ⭐'],
                ['value' => '4 - 4.99', 'label' => '4.0 ⭐ - 4.9 ⭐'],
                ['value' => '5', 'label' => '5.0 ⭐'],
            ],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'name_asc', 'label' => 'Nama A-Z'],
                ['value' => 'name_desc', 'label' => 'Nama Z-A'],
                ['value' => 'average_rating_asc', 'label' => 'Rating Rendah ke Tinggi'],
                ['value' => 'average_rating_desc', 'label' => 'Rating Tinggi ke Rendah'],
            ],
        ],
        [
            'id' => 'PackageTypeFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Tipe',
            'field' => 'review_type',
            'options' => [
                ['value' => 'Package', 'label' => 'Package'],
                ['value' => 'Destination', 'label' => 'Destination'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Review" pageSubtitle="Data Review" />
    <x-datatable id="review-table" url="{{ config('app.backendUrl') }}/api/reviews" viewMode="table" page="reviews" idKey="review_id"
        :columns="[
            ['label' => 'Nama Package', 'key' => 'packages.package_name', 'optionReview' => true],
            ['label' => 'Nama Destinasi', 'key' => 'destinations.destination_name', 'optionReview' => true],
            ['label' => 'Rating', 'key' => 'rating'],
        ]" :actions="[
            'detail' => true,
            'edit' => false,
            'delete' => false,
            'add' => false,
            'export' => false,
            'detail_type' => 'page',
        ]" :filters="$filters" pageLength="10" />

    <script>
        window.filterConfig = @json($filters);

        document.addEventListener("DOMContentLoaded", () => {
        const pkgOption = document
            .querySelector(`.option-select[data-select-id="PackageTypeFilter"] .dropdown-item[data-value="Package"]`);
        if (pkgOption) pkgOption.click();
    });
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
