@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Preview Destinasi" pageSubtitle="Daftar Preview Destinasi" />
    <x-datatable id="preview-destination-table" url="{{ config('app.backendUrl') }}/api/preview-destinations"
        page="preview-destinations" viewMode="table" add_type="modal" idKey="preview_destination_id" slider="false"
        :columns="[
            [
                'label' => 'Gambar',
                'key' => 'destinations.thumbnail',
                'type' => 'image',
                'altField' => 'destinations.destination_name',
                'relation' => 'destinations',
                'relationField' => 'thumbnail',
                'backendUrl' => config('app.backendUrl'),
            ],
            [
                'label' => 'Nama Destinasi',
                'key' => 'destinations.destination_name',
            ],
            [
                'label' => 'Kota',
                'key' => 'destinations.city_name',
            ],
            [
                'label' => 'Provinsi',
                'key' => 'destinations.province_name',
            ],
            [
                'label' => 'Kategori',
                'key' => 'preview_destination_category',
            ],
        ]" :actions="[
            'detail' => false,
            'detail_type' => 'page',
            'edit' => true,
            'delete' => true,
            'add' => true,
            'export' => false,
            'edit_type' => 'modal',
        ]"/>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
