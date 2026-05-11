@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Best Package" pageSubtitle="Detail Best Package" />

    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body" style="padding: 12px;">
                    <div class="d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24">
                            <path fill="#e15923"
                                d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm-3.42
                                            14l-.95-4.08l3.16-2.73l-4.17-.36L12 6l-1.62 3.84l-4.17.36l3.16 2.73L8.42 17L12 14.84z" />
                        </svg>
                        <div class="mx-2">
                            <p class="card-text" style="font-size: 16px;">Rating Tertinggi.</p>
                            <p class="card-text" style="font-size: 16px;">Lorem Ipsum Dolor Sit Amet</p>
                            <p class="card-text" style="font-size: 12px;">4.5/5.0 (500 Review)</p>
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
                            <svg width="28" height="25" viewBox="0 0 28 25" stroke="#e15923" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M24.5178 7.99338C25.6755 8.36021 26.4822 9.45038 26.4822 10.702V16.2381C26.4822 17.7054 25.373 18.9506 23.8892 19.0707C23.444 19.1056 22.9987 19.1379 22.5534 19.1637V23.1563L18.6247 19.2813C16.8515 19.2813 15.0967 19.2102 13.3602 19.0707C12.9821 19.0406 12.6144 18.9342 12.2798 18.7581M24.5178 7.99338C24.3155 7.92914 24.1063 7.88797 23.8945 7.87067C20.3873 7.58351 16.8621 7.58351 13.3549 7.87067C11.8738 7.99209 10.7672 9.23596 10.7672 10.702V16.2381C10.7672 17.3192 11.3696 18.2789 12.2798 18.7581M24.5178 7.99338V5.57279C24.5178 3.479 23.0092 1.66421 20.9034 1.39425C18.1936 1.04782 15.464 0.874372 12.7316 0.875002C9.96179 0.875002 7.23393 1.05196 4.55976 1.39425C2.45395 1.66421 0.945312 3.479 0.945312 5.57279V13.6147C0.945312 15.7085 2.45395 17.5233 4.55976 17.7933C5.31539 17.8901 6.07495 17.9741 6.83844 18.0438V24.125L12.2798 18.7581"
                                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="mx-2">
                            <p class="card-text" style="font-size: 16px;">Rating Tertinggi.</p>
                            <p class="card-text" style="font-size: 16px;">Lorem Ipsum Dolor Sit Amet</p>
                            <p class="card-text" style="font-size: 12px;">4.5/5.0 (500 Review)</p>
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
                            <svg width="26" height="25" viewBox="0 0 26 25" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M5.84324 0.867188V3.77344M19.5939 0.867188V3.77344M0.929688 21.2109V6.67581C0.929688 5.90503 1.24013 5.16581 1.79272 4.62078C2.3453 4.07576 3.09477 3.76956 3.87625 3.76956H21.5556C22.3371 3.76956 23.0866 4.07576 23.6392 4.62078C24.1917 5.16581 24.5022 5.90503 24.5022 6.67581V21.2084M24.5022 21.2084C24.5022 21.9791 24.1917 22.7184 23.6392 23.2634C23.0866 23.8084 22.3371 24.1146 21.5556 24.1146H3.87625C3.09477 24.1146 2.3453 23.8084 1.79272 23.2634C1.24013 22.7184 0.929688 21.9791 0.929688 21.2084V11.5209C0.929688 10.7501 1.24013 10.0109 1.79272 9.46582C2.3453 8.9208 3.09477 8.6146 3.87625 8.6146H21.5556C22.3371 8.6146 23.0866 8.9208 23.6392 9.46582C24.1917 10.0109 24.5022 10.7501 24.5022 11.5209V21.2084ZM15.6625 13.4584H18.6091M6.82281 16.3646H12.7159M12.7186 13.4584H12.7251V13.4661H12.7186V13.4584ZM12.7172 19.2709H12.7251V19.2786H12.7172V19.2709ZM9.77068 19.2721H9.77723V19.2799H9.77199V19.2721H9.77068ZM6.82412 19.2721H6.83067V19.2786H6.82281V19.2721H6.82412ZM15.6638 16.3698H15.6704V16.3762H15.6638V16.3698ZM15.6638 19.2721H15.6717V19.2799H15.6638V19.2721ZM18.6104 16.3685H18.6182V16.3749H18.6117L18.6104 16.3685Z"
                                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="mx-2">
                            <p class="card-text" style="font-size: 16px;">Rating Tertinggi.</p>
                            <p class="card-text" style="font-size: 16px;">Lorem Ipsum Dolor Sit Amet</p>
                            <p class="card-text" style="font-size: 12px;">4.5/5.0 (500 Review)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <x-datatable id="package-table" url="{{ config('app.backendUrl') }}/api/packages" viewMode="page" slider="true" idKey="package_id"
        page="package" :columns="[
            [
                'label' => 'Gambar Package',
                'key' => 'images',
                'type' => 'image',
                'altField' => 'package_name',
                'backendUrl' => config('app.backendUrl'),
            ],
            ['label' => 'Nama Package', 'key' => 'package_name'],
            ['label' => 'Kategori', 'key' => 'package_category'],
            ['label' => 'Tipe', 'key' => 'package_type'],
            ['label' => 'Rating', 'key' => 'package_duration'],
            ['label' => 'Jumlah Review', 'key' => 'package_duration'],
            ['label' => 'Jumlah Booking', 'key' => 'package_duration'],
        ]" />

    <script src="{{ asset('js/datatable.js') }}"></script>
@endsection
