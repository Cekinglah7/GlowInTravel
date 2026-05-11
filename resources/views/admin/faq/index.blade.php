@php
    $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Search'],
        [
            'id' => 'province_name',
            'type' => 'select',
            'placeholder' => 'Pilih Kategori',
            'dynamicSource' => config('app.backendUrl') . '/api/faqs',
            'field' => 'faq_category_name',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'faq_question_asc', 'label' => 'Pertanyaan A-Z'],
                ['value' => 'faq_question_desc', 'label' => 'Pertanyaan Z-A'],
                ['value' => 'faq_answer_asc', 'label' => 'Jawaban A-Z'],
                ['value' => 'faq_answer_desc', 'label' => 'Jawaban Z-A'],
                ['value' => 'faq_category_name_asc', 'label' => 'Kategori A-Z'],
                ['value' => 'faq_category_name_desc', 'label' => 'Kategori Z-A'],
                ['value' => 'created_at_desc', 'label' => 'Terbaru'],
                ['value' => 'created_at_asc', 'label' => 'Terlama'],
            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="FAQ" pageSubtitle="Data FAQ" />
    <x-datatable id="faq-table" url="{{ config('app.backendUrl') }}/api/faqs" page="faqs" viewMode="table" add_type="page" idKey="faq_id" :columns="[
        ['label' => 'Pertanyaan', 'key' => 'faq_question'],
        ['label' => 'Jawaban', 'key' => 'faq_answer'],
        ['label' => 'Kategori', 'key' => 'faq_category_name'],
    ]" :actions="[
        'detail' => true,
        'edit' => true,
        'delete' => true,
        'add' => true,
        'export' => false,
        'detail_type' => 'modal',
    ]" :filters="$filters" pageLength="10" />

<script>
    window.filterConfig = @json($filters);
</script>
<script src="{{ asset('js/datatable.js') }}"></script>
@endsection