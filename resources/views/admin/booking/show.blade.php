@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Bookings" pageSubtitle="Detail Booking" />
    <div class="row" style="font-size: 1.2rem">
        <!-- Left Column (col-8) -->
        <div class="col-8">
            <div class="card position-relative">
                <div class="card-header d-flex justify-content-between align-items-center text-white bg-theme1">
                    <h4 class="mb-0" style="font-weight: bold;" id="detail-booking-code"></h4>
                </div>
                  
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-4">
                            <div class="info-item">
                                <span class="text-muted">Package yang di booking :</span>
                            </div>
                        </div>
                        <div class="col-8">
                            <span id="package-name" class="col-12"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-4">
                            <div class="info-item">
                                <span class="text-muted">Durasi Trip :</span>
                            </div>
                        </div>
                        <div class="col-8">
                            <span id="booking-duration">Loading...</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-4">
                            <div class="info-item">
                                <span class="text-muted">Tanggal Trip :</span>
                            </div>
                        </div>
                        <div class="col-8">
                            <span class="date-badge status-date" id="booking-date">Loading...</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-4">
                            <div class="info-item">
                                <span class="text-muted">Tipe Package :</span>
                            </div>
                        </div>
                        <div class="col-8">
                            <span id="package-type">Loading...</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-4">
                            <div class="info-item">
                                <span class="text-muted">Kategori Package :</span>
                            </div>
                        </div>
                        <div class="col-8">
                            <span class="trip-badge open-trip ms-0 me-auto" id="package-category">Loading...</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-4">
                            <div class="info-item">
                                <span class="text-muted">Opsi Itinerary :</span>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div id="travel-plan"></div>
                    </div>

                    <!-- Detail Traveller Table -->
                    <div class="row mb-2">
                        <div class="col-4">
                            <div class="info-item">
                                <strong style="color: green">Detail Traveller :</strong>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nama Item</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Total Harga</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Traveller ( Adult )</td>
                                            <td id="adult-price">Loading...</td>
                                            <td id="adult-qty">Loading...</td>
                                            <td id="adult-total">Loading...</td>
                                        </tr>
                                        <tr>
                                            <td>Traveller ( Child )</td>
                                            <td id="child-price">Loading...</td>
                                            <td id="child-qty">Loading...</td>
                                            <td id="child-total">Loading...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Additional Table -->
                    <div class="row mb-2">
                        <div class="col-4">
                            <div class="info-item">
                                <strong style="color: green">Detail Additional :</strong>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="additional-data">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Item</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Total Harga</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>-</td>
                                            <td>Loading...</td>
                                            <td>Loading...</td>
                                            <td>Loading...</td>
                                            <td>Loading...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4 mb-4">
                        <div class="col-12">
                            <div class="card border-success"
                                style="border-width: 3px; border-radius: 10px; overflow: hidden;">
                                <!-- Initial Total -->
                                <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                                    <div class="info-item">
                                        <span class="mb-0 font-weight-bold">Total Keseluruhan :</span>
                                    </div>
                                    <div class="text-right">
                                        <h4 class="mb-0 font-weight-bold text-primary" id="total-price">Loading...</h4>
                                    </div>
                                </div>

                                <!-- Discount Code -->
                                <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                                    <div>
                                        <span class="mb-0 font-weight-bold">Kode Diskon :</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="mb-0 font-weight-bold" id="discount-code">Loading...</span>
                                    </div>
                                </div>

                                <!-- Discount Amount -->
                                <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                                    <div>
                                        <span class="mb-0 font-weight-bold">Potongan Harga :</span>
                                    </div>
                                    <div class="text-right">
                                        <h4 class="mb-0 font-weight-bold text-danger" id="discount-price">Loading...</h4>
                                    </div>
                                </div>

                                <!-- Final Total (highly highlighted) -->
                                <div class="d-flex justify-content-between align-items-center p-4"
                                    st yle="background-color: #f0fff0;">
                                    <div>
                                        <h4 class="mb-0 font-weight-bold">Total Keseluruhan :</h4>
                                    </div>
                                    <div class="text-right">
                                        <h2 class="mb-0 font-weight-bold text-success" style="font-size: 2.5rem;"
                                            id="final-price">Loading...
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column (col-4) -->
        <div class="col-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded bg-light d-flex align-items-center justify-content-center me-3"
                            style="width: 60px; height: 60px;">
                            <img src="{{ url('images/reviewer/1.jpg') }}" alt="Profile"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div>
                            <h2 class="mb-0" style="font-weight: 800;" id="name">Loading...</h2>
                            <small class="text-muted">No. Telp :</small> <span id="phone">Loading...</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <p class="mb-1 text-muted">Email :</p>
                            <p class="mb-2" id="email">Loading...</p>
                        </div>
                        <div class="col-6">
                            <p class="mb-1 text-muted">Passport :</p>
                            <p class="mb-2" id="passport">Loading...</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <p class="mb-1 text-muted">Drop Off :</p>
                            <p class="mb-0" id="drop-off">Loading...</p>
                        </div>
                        <div class="col-6">
                            <p class="mb-1 text-muted">Pick-Up :</p>
                            <p class="mb-0" id="pick-up">Loading...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Member Data Card -->
            <div class="card mt-4">
                <div class="card-body">
                    <h2 class="mb-4" style="font-weight: 800;">Data Member</h2>
                    <div id="member-data-container">
                        <p class="text-muted text-center">Loading member data...</p>
                    </div>
                </div>
            </div>

            <!-- Status Summary Card - NEW -->
            <div class="card mb-4 mt-4">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <span class="mb-0 fw-bold">Status Booking</span>
                        </div>
                        <div class="col-6 text-end">
                            <span id="status-booking">Loading...</span>
                        </div>
                    </div>
                    <hr>
                    <div class="row align-items-center">
                        <div class="col-6">
                            <span class="mb-0 fw-bold">Status Pembayaran</span>
                        </div>
                        <div class="col-6 text-end">
                            <span class="status-badge" id="payment-status">Loading...</span>
                        </div>
                    </div>
                    <hr>
                    <div class="row align-items-center">
                        <div class="col-6">
                            <span class="mb-0 fw-bold">Total Travelers</span>
                        </div>
                        <div class="col-6 text-end">
                            <span class="status-badge status-approve fw-bold" id="total-travelers">Loading</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <h2 class="mb-4" style="font-weight: 800;">Metode Pembayaran</h2>
                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-6">
                            <div class="mb-2">
                                <span class="text-muted">Total Bayar :</span>
                                <br><strong class="" id="total-payment-side">Loading...</strong>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted">Sisa Tagihan :</span>
                                <br><strong class="" id="bill">Loading</strong>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted">Metode Pembayaran :</span>
                                <div id="payment-method">Tripay (Virtual Account / QRIS / E-Wallet)</div>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-6">
                            <div class="mb-2">
                                <span class="text-muted">DP yang Dibayar :</span>
                                <br><strong class="" id="dp">Loading...</strong>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted">Tanggal Bayar :</span>
                                <div id="payment-date">Loading...</div>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted">Status Pembayaran :</span>
                                <div class="status-column">
                                    <span class="status-badge status-proses" style="margin: 0px;"
                                        id="payment-status-2">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <a href="#" class="fw-semibold text-decoration-none" style="color: #003DA6;"
                            data-bs-toggle="modal" data-bs-target="#modalDetailPembayaran">Lihat Detail</a>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalDetailPembayaran" tabindex="-1"
                aria-labelledby="modalDetailPembayaranLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header justify-content-between" style="background-color: #e6f2ff;">
                            <h2 class="modal-title mx-auto fw-bold text-center w-100">Detail Metode Pembayaran</h2>
                        </div>

                        <div class="modal-body">
                            <div class="row mb-2">
                                <div class="col-5">
                                    <span class="text-muted">Total Bayar :</span>
                                </div>
                                <div class="col-7">
                                    <span id="total-payment-detail">Loading...</span>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-5">
                                    <span class="text-muted">Tanggal Pembayaran :</span>
                                </div>
                                <div class="col-7">
                                    <span id="payment-date-detail">Loading...</span>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-5">
                                    <span class="text-muted">Metode Pembayaran :</span>
                                </div>
                                <div class="col-7">
                                    <span class="fw-semibold">Tripay (Virtual Account / QRIS / E-Wallet)</span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-5">
                                    <span class="text-muted">Status :</span>
                                </div>
                                <div class="col-7">
                                    <div class="status-column">
                                        <span class="status-badge status-selesai" style="margin: 0px;"
                                            id="payment-status-detail">Loading</span>
                                    </div>
                                </div>
                            </div>

                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th colspan="2" class="text-secondary fs-4">Rincian Pembayaran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Total Harga</td>
                                        <td id="total-payment-detail-inside">Loading...</td>
                                    </tr>
                                    <tr style="color: red">
                                        <td id="discount-code-detail">Diskon (Kode: Loading...)</td>
                                        <td id="discount-price-detail">Loading...</td>
                                    </tr>
                                    <tr class="fw-bold text-success">
                                        <td>Total Keseluruhan</td>
                                        <td id="final-total-payment-detail">Loading...</td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="text-center mt-3">
                                <button type="button" class="btn btn-secondary w-100"
                                    data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Back Button -->
        <div class="text-end">
            <button id="kembali" type="button" class="btn btn-secondary">
                <span><strong>Kembali</strong></span>
            </button>
        </div>
    </div>

    <script>
        // Add click functionality to the upload area
        document.addEventListener('DOMContentLoaded', function() {
            // Back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            window.backendUrl = "{{ config('app.backendUrl') }}";
            const bookingId = window.location.pathname.split("/").pop();

            function getStatusText(status) {
                const s = (status || "").toLowerCase();
                let classBadge;
                switch (s) {
                    case "active":
                    case "completed":
                        classBadge = "status-badge status-selesai";
                        break;
                    case "inactive":
                    case "on proccess":
                        classBadge = "status-badge status-proses";
                        break;
                    case "expired":
                    case "cancelled":
                        classBadge = "status-badge status-dibatalkan";
                        break;
                    case "on going":
                        classBadge = "status-badge status-ongoing";
                        break;
                    case "full paid":
                        classBadge = "status-badge status-fullpaid";
                        break;
                    case "half paid":
                        classBadge = "status-badge status-halfpaid";
                        break;
                    case "up coming":
                        classBadge = "status-badge status-upcoming";
                        break;
                    default:
                        classBadge = "status-badge status-unknown";
                }
                const span = document.createElement("span");
                span.className = classBadge;
                span.textContent = status;
                return span.outerHTML;
            }

            function formatDateToYMD(dateString) {
                const date = new Date(dateString);
                const offsetDate = new Date(date.getTime() - date.getTimezoneOffset() * 60000);
                return offsetDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
            }

            fetch(`${window.backendUrl}/api/bookings/${bookingId}`, {
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error: ${response.status}`);
                    }
                    return response.json();
                })
                .then(result => {
                    if (result.success) {
                        const bookingData = result.data;

                        document.querySelector('#detail-booking-code').textContent = 'Kode Booking: ' +
                            bookingData.booking_code;
                        document.querySelector('#package-name').textContent = bookingData.packages.package_name;
                        // document.querySelector('#booking-code').textContent = bookingData.booking_code;
                        document.querySelector('#booking-duration').textContent = bookingData.packages
                            .trip_duration;
                        document.querySelector('#booking-date').textContent = formatDateToYMD(bookingData.booking_date);
                        document.querySelector('#package-type').textContent = bookingData.packages.package_type;

                        const categorySpan = document.querySelector('#package-category');
                        const packageCategory = bookingData.packages.package_category;

                        // Update category span
                        categorySpan.textContent = packageCategory;

                        categorySpan.classList.remove('open-trip', 'private-trip');

                        if (packageCategory === 'Open Trip') {
                            categorySpan.classList.add('open-trip');
                        } else if (packageCategory === 'Private Trip') {
                            categorySpan.classList.add('private-trip');
                        }

                        // Itinerary
                        const travelPlanContainer = document.getElementById('travel-plan');
                        if (bookingData.packages.itineraries && bookingData.packages.itineraries.length > 0) {
                            travelPlanContainer.innerHTML = ''; // Clear existing content

                            const accordion = document.createElement('div');
                            accordion.classList.add('accordion');
                            accordion.id = 'itineraryAccordion';

                            bookingData.packages.itineraries.forEach((itinerary, index) => {
                                const accordionItem = document.createElement('div');
                                accordionItem.classList.add('accordion-item');

                                const headingId = `heading${index}`;
                                const collapseId = `hari${index}`;

                                // Accordion Header
                                const header = document.createElement('h2');
                                header.classList.add('accordion-header');
                                header.id = headingId;

                                const button = document.createElement('button');
                                button.classList.add('accordion-button', 'justify-content-center');
                                button.type = 'button';
                                button.setAttribute('data-bs-toggle', 'collapse');
                                button.setAttribute('data-bs-target', `#${collapseId}`);
                                button.setAttribute('aria-expanded', 'true'); // Set to true to keep it open
                                button.setAttribute('aria-controls', collapseId);

                                const titleText = document.createElement('p');
                                titleText.classList.add('text-center', 'w-100', 'm-0');
                                titleText.innerHTML =
                                    `${itinerary.itinerary_name}: ${itinerary.itinerary_description}`;
                                button.appendChild(titleText);
                                header.appendChild(button);

                                // Accordion Body
                                const collapse = document.createElement('div');
                                collapse.classList.add('accordion-collapse', 'collapse', 'show'); // Add 'show' class to keep it open
                                collapse.id = collapseId;
                                collapse.setAttribute('aria-labelledby', headingId);

                                const body = document.createElement('div');
                                body.classList.add('accordion-body');

                                const sortedDetail = [...itinerary.itinerary_details].sort((a, b) => {
                                    return a.itinerary_detail_days - b.itinerary_detail_days;
                                });

                                sortedDetail.forEach(detail => {
                                    // Blue box
                                    const blueBox = document.createElement('div');
                                    blueBox.style.backgroundColor = '#003DA6';
                                    blueBox.style.color = 'white';
                                    blueBox.style.padding = '15px';
                                    blueBox.style.borderRadius = '5px';
                                    blueBox.style.marginBottom = '10px';
                                    blueBox.style.maxHeight = '200px';
                                    blueBox.style.overflowY = 'auto';

                                    const dayDetails = document.createElement('div');
                                    dayDetails.classList.add('day-details');

                                    const dFlex = document.createElement('div');
                                    dFlex.classList.add('d-flex');

                                    const dayLabel = document.createElement('p');
                                    dayLabel.id = 'itinerary-detail-day';
                                    dayLabel.innerHTML =
                                        `<strong>Day ${detail.itinerary_detail_days}</strong>`;

                                    const destinationLabel = document.createElement('p');
                                    destinationLabel.id = 'itinerary-detail-destination';
                                    destinationLabel.classList.add('ms-2');
                                    destinationLabel.innerHTML =
                                        `<strong>- ${detail.destination.destination_name}</strong>`;

                                    dFlex.appendChild(dayLabel);
                                    dFlex.appendChild(destinationLabel);
                                    dayDetails.appendChild(dFlex);
                                    blueBox.appendChild(dayDetails);

                                    // Description
                                    const descriptionContainer = document.createElement('div');
                                    descriptionContainer.id = 'itinerary-detail-description';
                                    descriptionContainer.classList.add('ps-3', 'pt-2');

                                    if (detail.itinerary_detail_description) {
                                        const tempDiv = document.createElement('div');
                                        tempDiv.innerHTML = detail.itinerary_detail_description;
                                        descriptionContainer.appendChild(tempDiv);
                                    }

                                    body.appendChild(blueBox);
                                    body.appendChild(descriptionContainer);
                                });

                                collapse.appendChild(body);
                                accordionItem.appendChild(header);
                                accordionItem.appendChild(collapse);
                                accordion.appendChild(accordionItem);
                            });

                            travelPlanContainer.appendChild(accordion);
                        }

                        // Detail Traveller
                        const adultTotalPrice = bookingData.booking_adult_price;
                        const adultQty = bookingData.total_adults;
                        const adultPrice = adultQty > 0 ? (adultTotalPrice / adultQty) : 0;

                        const childTotalPrice = bookingData.booking_child_price;
                        const childQty = bookingData.total_children;
                        const childPrice = childQty > 0 ? (childTotalPrice / childQty) : 0;

                        document.querySelector('#adult-price').textContent = formatToUsd(adultPrice);
                        document.querySelector('#adult-qty').textContent = adultQty;
                        document.querySelector('#adult-total').textContent = formatToUsd(adultTotalPrice);

                        document.querySelector('#child-price').textContent = formatToUsd(childPrice);
                        document.querySelector('#child-qty').textContent = childQty;
                        document.querySelector('#child-total').textContent = formatToUsd(childTotalPrice);

                        let totalAdditionalPrice = 0;
                        // Detail Additional
                        const additionalTable = document.getElementById('additional-data').querySelector(
                            'tbody'
                        );
                        if (bookingData.additionals && bookingData.additionals.length > 0) {

                            additionalTable.innerHTML = '';

                            bookingData.additionals.forEach((additional, index) => {
                                const row = document.createElement('tr');

                                const number = document.createElement('td');
                                number.textContent = index + 1;
                                row.appendChild(number);

                                const nameCell = document.createElement('td');
                                nameCell.textContent = additional.additional_name;


                                const priceCell = document.createElement('td');
                                priceCell.textContent = formatToUsd(additional.additional_price);

                                const qtyCell = document.createElement('td');
                                qtyCell.textContent = additional.pivot.quantity;

                                const totalCell = document.createElement('td');
                                const total = additional.additional_price * additional.pivot.quantity;
                                totalAdditionalPrice += total;

                                totalCell.textContent = formatToUsd(total);

                                row.appendChild(nameCell);
                                row.appendChild(priceCell);
                                row.appendChild(qtyCell);
                                row.appendChild(totalCell);
                                additionalTable.appendChild(row);
                            });
                        } else {
                            additionalTable.innerHTML = '';

                            const row = document.createElement('tr');
                            const cell = document.createElement('td');
                            cell.setAttribute('colspan', '5');
                            cell.classList.add('text-center');
                            cell.textContent = 'Tidak ada layanan tambahan';

                            row.appendChild(cell);
                            additionalTable.appendChild(row);
                        }

                        // Total Price
                        const rawTotalPrice = Number(adultTotalPrice) + Number(childTotalPrice) + Number(
                            totalAdditionalPrice);
                        const totalPrice = bookingData.total_price;
                        document.querySelector('#total-price').textContent = formatToUsd(rawTotalPrice);

                        // Coupon
                        const coupon = bookingData.coupons;
                        const couponCode = coupon?.coupon_code ?? 'Tidak ada';
                        const couponType = coupon?.coupon_type ?? 'Tidak ada';
                        const couponValue = coupon?.coupon_value ?? 'Tidak ada';

                        document.querySelector('#discount-code').textContent = couponCode;

                        if (coupon) {
                            if (couponType === "Percentage") {
                                document.querySelector('#discount-price').textContent = couponValue + '%';
                            } else {
                                document.querySelector('#discount-price').textContent = '-' + formatToUsd(
                                    couponValue);
                            }
                        } else {
                            document.querySelector('#discount-price').textContent = 'Tidak ada diskon';
                        }

                        document.querySelector('#final-price').textContent = formatToUsd(totalPrice);

                        // Name
                        document.querySelector('#name').textContent = bookingData.users.name;

                        // Phone Number
                        document.querySelector('#phone').textContent = bookingData.users.phone_number;

                        // Email
                        document.querySelector('#email').textContent = bookingData.users.email;

                        // Passport
                        document.querySelector('#passport').textContent = bookingData.users.passport;

                        // Drop-off
                        document.querySelector('#drop-off').textContent = bookingData.drop_location;

                        // Pick-up
                        document.querySelector('#pick-up').textContent = bookingData.pickup_location;

                        // Status Booking
                        const statusBookingSpan = document.querySelector('#status-booking');
                        statusBookingSpan.innerHTML = getStatusText(bookingData.status);

                        // Status Payment
                        const paymentStatusSpan = document.querySelector('#payment-status');
                        const paymentStatus = bookingData.payment_type;

                        paymentStatusSpan.textContent = paymentStatus;

                        paymentStatusSpan.classList.remove('status-proses', 'status-selesai');

                        if (paymentStatus === 'Half Paid') {
                            paymentStatusSpan.classList.add('status-proses');
                        } else if (paymentStatus === 'Full Paid') {
                            paymentStatusSpan.classList.add('status-selesai');
                        }

                        // Total Travelers
                        const totalTravelers = adultQty + childQty;
                        document.querySelector('#total-travelers').textContent = totalTravelers + " Orang";

                        // Total Payment Side
                        document.querySelector('#total-payment-side').textContent = formatToUsd(totalPrice);

                        // Bill
                        document.querySelector('#bill').textContent = formatToUsd(bookingData.unpaid_amount);

                        // Payment Method
                        // Coming soon chat

                        // DP
                        document.querySelector('#dp').textContent = formatToUsd(bookingData.unpaid_amount) +
                            " ( 50% )";

                        // Payment Date
                        const paymentDate = bookingData.booking_date;
                        document.querySelector('#payment-date').textContent = formatDateToYMD(paymentDate);

                        // Payment Status
                        const paymentStatus2Span = document.querySelector('#payment-status-2');
                        const paymentStatus2 = bookingData.payment_type;

                        paymentStatus2Span.textContent = paymentStatus2;

                        paymentStatus2Span.classList.remove('status-selesai', 'status-proses',);

                        if (paymentStatus2 === 'Half Paid') {
                            paymentStatus2Span.classList.add('status-proses');
                        } else if (paymentStatus2 === 'Full Paid') {
                            paymentStatus2Span.classList.add('status-selesai');
                        }

                        // Total Payment Detail
                        document.querySelector('#total-payment-detail').textContent = formatToUsd(totalPrice);

                        // Payment Date Detail
                        document.querySelector('#payment-date-detail').textContent = formatDateToYMD(paymentDate);

                        // Payment Status Detail
                        const paymentStatusDetailSpan = document.querySelector('#payment-status-detail');
                        const paymentStatusDetail = bookingData.payment_type;

                        paymentStatusDetailSpan.textContent = paymentStatusDetail;

                        paymentStatusDetailSpan.classList.remove('status-selesai', 'status-proses',);

                        if (paymentStatusDetail === 'Half Paid') {
                            paymentStatusDetailSpan.classList.add('status-proses');
                        } else if (paymentStatusDetail === 'Full Paid') {
                            paymentStatusDetailSpan.classList.add('status-selesai');
                        }


                        // Total Payment Detail Inside
                        document.querySelector('#total-payment-detail-inside').textContent = formatToUsd(
                            rawTotalPrice);

                        // Coupon Code Detail

                        if (coupon) {
                            document.querySelector('#discount-code-detail').textContent = "Diskon (Kode: " +
                                couponCode + ")";

                            if (bookingData.coupons.coupon_type == "Percentage") {
                                document.querySelector('#discount-price-detail').textContent = couponValue +
                                    "%";
                            } else {
                                document.querySelector('#discount-price-detail').textContent = "-" +
                                    formatToUsd(couponValue);
                            }
                        } else {
                            document.querySelector('#discount-code-detail').textContent =
                                "Diskon (Kode: Tidak ada)";
                            document.querySelector('#discount-price-detail').textContent = "Tidak ada diskon";
                        }

                        // Final Total Payment Detail
                        document.querySelector('#final-total-payment-detail').textContent = formatToUsd(
                            totalPrice);

                        // Populate member data
                        const memberDataContainer = document.getElementById('member-data-container');
                        if (bookingData.member_data && bookingData.member_data.length > 0) {
                            memberDataContainer.innerHTML = ''; // Clear existing content
                            bookingData.member_data.forEach((member, index) => {
                                const memberRow = document.createElement('div');
                                memberRow.classList.add('d-flex', 'justify-content-between', 'align-items-center', 'mb-2');
                                memberRow.innerHTML = `
                                    <div>
                                        ${index + 1}. ${member.name}
                                    </div>
                                    <div>
                                        <span class="badge bg-primary">${member.nationality}</span>
                                    </div>
                                `;
                                memberDataContainer.appendChild(memberRow);
                            });
                        } else {
                            memberDataContainer.innerHTML = '<p class="text-muted text-center">No member data available.</p>';
                        }

                    } else {
                        console.error('Failed fetching package data:', result.message);
                    }
                })
                .catch(error => {
                    console.error('Error fetching booking detail:', error);
                });
        });

        function formatToUsd(price) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD'
            }).format(price);
        }

        function applyStatusClass(element, status, statusMap, allClasses) {
            element.classList.remove(...allClasses);

            const statusClass = statusMap[status];
            if (statusClass) {
                element.classList.add(statusClass);
            }

            element.textContent = status;
        }
    </script>
@endsection
