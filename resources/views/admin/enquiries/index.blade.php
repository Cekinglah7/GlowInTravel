@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Cari berdasarkan email'],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb 
        pageTitle="Enquiries" 
        pageSubtitle="Daftar Enquiries"
    />
    <x-datatable 
        id="enquiries-table" 
        url="{{ config('app.backendUrl') }}/api/enquiries"
        page="enquiries"
        viewMode="table"
        add_type="page"
        idKey="enquiry_id"
        :columns="[
            ['label' => 'Email', 'key' => 'from'], // Match 'from' for email
            ['label' => 'Pesan Enquiry', 'key' => 'body'], // Match 'body' for enquiry message
        ]"
        :actions="['detail' => true, 'edit' => false, 'delete' => false, 'add' => false, 'export' => false, 'detail_type' => 'page']"
        pageLength="10"
        :filters="$filters"
    />

    <script>
        window.filterConfig = @json($filters);
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
