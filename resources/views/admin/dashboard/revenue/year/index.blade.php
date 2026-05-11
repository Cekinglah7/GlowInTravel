@extends('admin.layouts.layouts')

@php
    $filters = [
        [
            'id' => 'yearFilter',
            'type' => 'select',
            'placeholder' => 'Pilih Tahun',
            'field' => 'year',
            'dynamicSource' => config('app.backendUrl') . '/api/reports/revenue/years',
        ],
    ];

    $columns = [
        ['label' => 'Bulan', 'key' => 'month'],
        ['label' => 'Total Open Trip', 'key' => 'open_trip_count'],
        ['label' => 'Pendapatan Open Trip', 'key' => 'open_trip_revenue'],
        ['label' => 'Total Private Trip', 'key' => 'private_trip_count'],
        ['label' => 'Pendapatan Private Trip', 'key' => 'private_trip_revenue'],
        ['label' => 'Total Solo Trip', 'key' => 'solo_trip_count'],
        ['label' => 'Pendapatan Solo Trip', 'key' => 'solo_trip_revenue'],
        ['label' => 'Booking', 'key' => 'total_booking'],
        ['label' => 'Total Pendapatan', 'key' => 'total_revenue'],
    ];
@endphp

@section('content')
    <x-breadcrumb pageTitle="Report" pageSubtitle="Detail Pendapatan Tahunan" />

    {{-- filterConfig untuk datatable.js --}}
    <script>
        window.filterConfig = @json($filters);
    </script>

    <style>
        td[data-key$="_count"] {
            text-align: center !important;
            font-weight: bold !important;
        }

        td[data-key$="_revenue"] {
            text-align: right !important;
            font-weight: bold !important;
        }

        td[data-key="open_trip_count"],
        td[data-key="open_trip_revenue"] {
            background-color: #dbffec;
            color: #20C997;
        }

        td[data-key="private_trip_count"],
        td[data-key="private_trip_revenue"] {
            background-color: #fff5e6;
            color: #FD7E14;
        }

        td[data-key="solo_trip_count"],
        td[data-key="solo_trip_revenue"] {
            background-color: #fee1e1;
            color: #EF3826;
        }
    </style>

    <x-datatable id="revenue-year" url="{{ config('app.backendUrl') }}/api/reports/revenue/detail-year" viewMode="table"
        page="revenue-year" :columns="$columns" :filters="$filters" :actions="[
            'detail' => false,
            'edit' => false,
            'delete' => false,
            'add' => false,
            'export' => true,
        ]">
        <x-slot name="header">
            <thead style="background-color:#E15932; border:#fff solid">
                <tr>
                    <th rowspan="2" style="color:#fff;text-align:center; border:#fff solid">No</th>
                    <th rowspan="2" style="color:#fff;text-align:center; border:#fff solid">Bulan</th>

                    <th colspan="2" style="color:#fff; text-align:center; border:#fff solid">Open Trip</th>
                    <th colspan="2" style="color:#fff; text-align:center; border:#fff solid">Private Trip</th>
                    <th colspan="2" style="color:#fff; text-align:center; border:#fff solid">Solo Trip</th>

                    <th rowspan="2" style="color:#fff;text-align:center">Booking</th>
                    <th rowspan="2" style="color:#fff;text-align:right;font-weight:bold; border:#fff solid">
                        Pendapatan (USD)
                    </th>
                </tr>
                <tr style="background-color:#E15932; border:#fff solid">
                    <th style="color:#fff; text-align:center; border:#fff solid">Jumlah</th>
                    <th style="color:#fff; text-align:center; border:#fff solid">Pendapatan</th>

                    <th style="color:#fff; text-align:center; border:#fff solid">Jumlah</th>
                    <th style="color:#fff; text-align:center; border:#fff solid">Pendapatan</th>

                    <th style="color:#fff; text-align:center; border:#fff solid">Jumlah</th>
                    <th style="color:#fff; text-align:center; border:#fff solid">Pendapatan</th>
                </tr>
            </thead>
        </x-slot>
    </x-datatable>
    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
