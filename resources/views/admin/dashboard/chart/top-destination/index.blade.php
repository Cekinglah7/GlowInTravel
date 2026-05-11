@php
      $filters = [
        ['id' => 'searchName', 'type' => 'text', 'placeholder' => 'Cari berdasarkan'],
        [
            'id' => 'cityFilter',
            'type' => 'select',
            'placeholder' => 'City',
            'dynamicSource' => config('app.backendUrl') . '/api/destinations',
            'field' => 'city.city_name',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'provinceFilter',
            'type' => 'select',
            'placeholder' => 'Provinsi',
            'dynamicSource' => config('app.backendUrl') . '/api/destinations',
            'field' => 'city.province.province_name',
            'options' => [['value' => '', 'label' => 'Semua']],
        ],
        [
            'id' => 'sortFilter',
            'type' => 'select',
            'placeholder' => 'Urutkan',
            'options' => [
                ['value' => 'ordered_this_month_desc', 'label' => 'Dipesan Bulan Ini'],
                ['value' => 'booking_count_desc', 'label' => 'Total Terbanyak']

            ],
        ],
    ];
@endphp
@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Top Destinasi" pageSubtitle="Detail Top Destinasi" />

    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body" style="padding: 12px;">
                    <div class="d-flex align-items-center">
                        <div class="position-relative border border-primary p-1 shadow-lg me-3 d-flex justify-content-center align-items-center"
                            style="width: 45px; height: 45px; border-radius: 12%; background-color: #e15923;">
                            <svg width="32" height="31" viewBox="0 0 32 31" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M19.6467 13.5625C19.6467 14.5902 19.2328 15.5758 18.496 16.3025C17.7592 17.0292 16.7599 17.4375 15.7179 17.4375C14.6759 17.4375 13.6766 17.0292 12.9398 16.3025C12.203 15.5758 11.7891 14.5902 11.7891 13.5625C11.7891 12.5348 12.203 11.5492 12.9398 10.8225C13.6766 10.0958 14.6759 9.6875 15.7179 9.6875C16.7599 9.6875 17.7592 10.0958 18.496 10.8225C19.2328 11.5492 19.6467 12.5348 19.6467 13.5625Z"
                                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M25.5347 13.5625C25.5347 22.7876 15.7127 28.0937 15.7127 28.0937C15.7127 28.0937 5.89062 22.7876 5.89062 13.5625C5.89062 10.9932 6.92544 8.52916 8.76744 6.7124C10.6094 4.89564 13.1077 3.875 15.7127 3.875C18.3176 3.875 20.8159 4.89564 22.6579 6.7124C24.4999 8.52916 25.5347 10.9932 25.5347 13.5625Z"
                                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                        </div>
                        <div class="mx-2">
                            <p class="card-text" style="font-size: 16px;">Package Paling Populer</p>
                            <p class="card-text" style="font-size: 16px;">Lorem Ipsum Dolor Sit Amet</p>
                            <p class="card-text" style="font-size: 12px;">1.500 Booking</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body" style="padding: 12px;">
                    <div class="d-flex align-items-center">
                        <div class="position-relative border border-primary p-1 shadow-lg me-3 d-flex justify-content-center align-items-center"
                            style="width: 45px; height: 45px; border-radius: 12%; background-color: #e15923;">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M3.92969 19.6437V22.0009C3.92969 23.4677 3.92969 24.201 4.21518 24.7615C4.46628 25.2543 4.86695 25.655 5.35975 25.9061C5.91894 26.1916 6.65231 26.1916 8.11643 26.1916H27.5022M3.92969 19.6437V6.54785M3.92969 19.6437L8.97551 15.4399L8.98075 15.436C9.89353 14.6751 10.3506 14.294 10.8469 14.1395C11.4325 13.9564 12.0637 13.9847 12.6306 14.2194C13.1112 14.4198 13.5316 14.8401 14.3749 15.6835L14.3828 15.6914C15.2392 16.5478 15.6675 16.9774 16.156 17.1751C16.7341 17.4107 17.3773 17.4321 17.9697 17.2354C18.4713 17.0677 18.9297 16.667 19.8464 15.8655L27.5022 9.16702"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                        </div>
                        <div class="mx-2">
                            <p class="card-text" style="font-size: 16px;">Kenaikan Booking Tertinggi</p>
                            <p class="card-text" style="font-size: 16px;">Lorem Ipsum Dolor Sit Amet</p>
                            <p class="card-text" style="font-size: 12px;">35%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="card">
                <div class="card-body" style="padding: 12px;">
                    <div class="d-flex align-items-center">
                        <div class="position-relative border border-primary p-1 shadow-lg me-3 d-flex justify-content-center align-items-center"
                            style="width: 45px; height: 45px; border-radius: 12%; background-color: #e15923;">
                            <svg width="31" height="31" viewBox="0 0 31 31" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M10.3307 25.8335H20.6641V21.9585C20.6641 20.5377 20.1582 19.3213 19.1464 18.3095C18.1345 17.2977 16.9182 16.7918 15.4974 16.7918C14.0766 16.7918 12.8602 17.2977 11.8484 18.3095C10.8366 19.3213 10.3307 20.5377 10.3307 21.9585V25.8335ZM15.4974 14.2085C16.9182 14.2085 18.1345 13.7026 19.1464 12.6908C20.1582 11.679 20.6641 10.4627 20.6641 9.04183V5.16683H10.3307V9.04183C10.3307 10.4627 10.8366 11.679 11.8484 12.6908C12.8602 13.7026 14.0766 14.2085 15.4974 14.2085ZM5.16406 28.4168V25.8335H7.7474V21.9585C7.7474 20.6453 8.05438 19.4126 8.66835 18.2605C9.28233 17.1083 10.1378 16.1882 11.2349 15.5002C10.137 14.8113 9.28147 13.8912 8.66835 12.7399C8.05524 11.5886 7.74826 10.3559 7.7474 9.04183V5.16683H5.16406V2.5835H25.8307V5.16683H23.2474V9.04183C23.2474 10.355 22.9408 11.5877 22.3277 12.7399C21.7146 13.892 20.8587 14.8121 19.7599 15.5002C20.8578 16.1891 21.7138 17.1096 22.3277 18.2617C22.9417 19.4139 23.2483 20.6462 23.2474 21.9585V25.8335H25.8307V28.4168H5.16406Z"
                                    fill="white" />
                            </svg>

                        </div>
                        <div class="mx-2">
                            <p class="card-text" style="font-size: 16px;">Packet Terbatas</p>
                            <p class="card-text" style="font-size: 16px;">Lorem Ipsum Dolor Sit Amet</p>
                            <p class="card-text" style="font-size: 12px;">Agustus - September</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <x-datatable id="top-destination" url="{{ config('app.backendUrl') }}/api/bookings/top-destination" viewMode="table"
        idKey="id" page="top-destination" :columns="[
            [
                'label' => 'Gambar Destinasi',
                'key' => 'image',
                'type' => 'image',
                'altField' => 'destination_name',
                'relation' => 'destinations',
                'relationField' => 'thumbnail',
                'backendUrl' => config('app.backendUrl'),
            ],
            ['label' => 'Destinasi', 'key' => 'name'],
            ['label' => 'Kota', 'key' => 'city'],
            ['label' => 'Province', 'key' => 'province'],
            ['label' => 'Jumlah Booking', 'key' => 'booking_count'],
            ['label' => 'Total Traveler', 'key' => 'total_participants'],
            ['label' => 'Presentase', 'key' => 'percentage'],
            ['label' => 'Dipesan', 'key' => 'ordered_this_month'],
        ]" :actions="['detail' => false, 'edit' => false, 'delete' => false, 'add' => false, 'export' => false]" :filters="$filters" pageLength="10" />
    <script>
        window.filterConfig = @json($filters);
    </script>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
