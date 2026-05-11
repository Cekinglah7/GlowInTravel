@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Bookings" pageSubtitle="Edit Booking" />

    <div class="card p-4">

        <form>
            <div class="row mx-1" style="font-size: 1.15rem">
                <!-- Customer Info Section -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 80px; height: 80px; overflow: hidden;">
                                        <img src="{{ url('images/reviewer/1.jpg') }}" alt="Profile"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div class="flex-grow-1">
                                        <h3 class="mb-0" id="name"><strong>Loading...</strong></h3>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-4">
                                        <div class="d-flex">
                                            <p class="text-muted me-2">No. Telp :</p>
                                            <p id="phone">Loading...</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex">
                                            <div class="text-muted me-2">Email :</div>
                                            <div class="fw-medium" id="email">Loading...</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex">
                                            <div class="text-muted me-2">Passport :</div>
                                            <div class="fw-medium" id="passport">Loading...</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <div class="d-flex">
                                            <div class="text-muted me-2" style="min-width: 85px;">Drop Off :</div>
                                            <div class="fw-medium" id="drop-off">Loading...</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex">
                                            <div class="text-muted me-2" style="min-width: 80px;">Pick-Up :</div>
                                            <div class="fw-medium" id="pick-up">Loading...</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex">
                                            <div class="text-muted me-2">Kode Booking :</div>
                                            <div class="fw-medium" id="booking-code">Loading...</div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package Details Section -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label class="form-label"><strong>Nama Package</strong></label>
                        <input type="text" class="form-control border-2" name="package_name" value="Tropical Sunshine" disabled>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><strong>Opsi Itinerary</strong></label>
                        <input type="text" class="form-control border-2" name="package_name" value="Opsi A">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><strong>Tipe Package</strong></label>
                        <input type="text" class="form-control border-2" name="package_name" value="Limited Trip" disabled>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><strong>Kategori Package</strong></label>
                        <input type="text" class="form-control border-2" name="package_name" value="Open Trip" disabled>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-lg-6">
                        <label for="daterange" class="form-label"><strong>Tanggal Trip</strong></label>
                        <div class="input-group">
                            <input type="text" class="form-control border-2 bg-white" name="daterange" id="daterange"
                                placeholder="Pilih rentang tanggal">
                            <span class="input-group-text input-group-addon"><i data-feather="calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-3">
                        <label class="form-label"><strong>Durasi Trip</strong></label>
                        <input type="text" class="form-control" name="trip_duration" value="4 Days 3 Nights" disabled>
                    </div>
                    <div class="col-3">
                        <label class="form-label"><strong>Total Traveller</strong></label>
                        <input type="number" class="form-control" name="total_travellers" value="7" disabled>
                    </div>
                </div>

                {{-- Detial Traveller Section --}}
                <div class="row mb-4">
                    <label class="form-label" style="color: green"><strong>Detail Traveller</strong></label>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="travellerTable">
                            <thead>
                                <tr>
                                    <th>Nama Traveler</th>
                                    <th>Kewarganegaraan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input type="text" class="form-control" name="traveler_name[]" value="Nakamoto Yuta"></td>
                                    <td><input type="text" class="form-control" name="traveler_nationality[]" value="Jepang"></td>
                                    <td><button type="button" class="btn btn-danger btn-md removeTraveller">Hapus</button></td>
                                </tr>
                                <tr>
                                    <td><input type="text" class="form-control" name="traveler_name[]" value="Ruby Chan"></td>
                                    <td><input type="text" class="form-control" name="traveler_nationality[]" value="Jepang"></td>
                                    <td><button type="button" class="btn btn-danger btn-md removeTraveller">Hapus</button></td>
                                </tr>
                                <tr>
                                    <td><input type="text" class="form-control" name="traveler_name[]" value="Minatozaki Sana"></td>
                                    <td><input type="text" class="form-control" name="traveler_nationality[]" value="Jepang"></td>
                                    <td><button type="button" class="btn btn-danger btn-md removeTraveller">Hapus</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Detail Harga Traveller Section --}}
                <div class="row mb-4">
                    <label class="form-label" style="color: green"><strong>Detail Harga Traveller</strong></label>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="travellerTable">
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
                                    <td><input type="text" class="form-control" name="adult_price" value="$100" disabled>
                                    </td>
                                    <td><input type="number" class="form-control" name="adult_count"
                                            value="2" min="0"></td>
                                    <td><input type="text" class="form-control" name="adult_total" value="$300"
                                            disabled></td>
                                </tr>
                                <tr>
                                    <td>Traveller ( Child )</td>
                                    <td><input type="text" class="form-control" name="child_price" value="$50" disabled>
                                    </td>
                                    <td><input type="number" class="form-control" name="child_count"
                                            value="1" min="0"></td>
                                    <td><input type="text" class="form-control" name="child_total" value="$100"
                                            disabled></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Additional Items Section -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="form-label"><strong>Nama Additional</strong></label>
                        <div class="dropdown custom-dropdown custom">
                            <button class="dropdown-toggle" type="button" id="additionalDropdown" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <span class="placeholder" style="color: #adb5bd">Pilih Additional...</span>
                            </button>
                            <ul class="dropdown-menu w-100" aria-labelledby="additionalDropdown">
                                <li><a class="dropdown-item additional-item" data-value="1">Hotel Sri</a></li>
                                <li><a class="dropdown-item additional-item" data-value="2">Mobil Avanza</a></li>
                                <li><a class="dropdown-item additional-item" data-value="3">Kacamata Berenang</a></li>
                            </ul>
                            <input type="hidden" name="additional_id" id="additional_id">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><strong>Jumlah</strong></label>
                        <input type="number" class="form-control" id="additionalQty" value="1" min="1">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><strong>Harga</strong></label>
                        <input type="text" class="form-control" id="additionalPrice" value="$500" disabled>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-success w-100" id="tambahAdditional">Tambah ke daftar Additional</button>
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="form-label" style="color: green"><strong>Detail Additional</strong></label>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="additionalTable">
                            <thead>
                                <tr>
                                    <th>Nama Item</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Total Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Hotel Sri</td>
                                    <td><input type="text" class="form-control" name="additional_price[]"
                                            value="$650" disabled></td>
                                    <td><input type="number" class="form-control" name="additional_qty[]"
                                            value="1" min="1"></td>
                                    <td><input type="text" class="form-control" name="additional_total[]"
                                            value="$650" disabled></td>
                                    <td><button type="button"
                                            class="btn btn-danger btn-md removeAdditional">Hapus</button></td>
                                </tr>
                                <tr>
                                    <td>Mobil Avanza</td>
                                    <td><input type="text" class="form-control" name="additional_price[]"
                                            value="$300" disabled></td>
                                    <td><input type="number" class="form-control" name="additional_qty[]"
                                            value="1" min="1"></td>
                                    <td><input type="text" class="form-control" name="additional_total[]"
                                            value="$300" disabled></td>
                                    <td><button type="button"
                                            class="btn btn-danger btn-md removeAdditional">Hapus</button></td>
                                </tr>
                                <tr>
                                    <td>Kacamata Berenang</td>
                                    <td><input type="text" class="form-control" name="additional_price[]"
                                            value="$20" disabled></td>
                                    <td><input type="number" class="form-control" name="additional_qty[]"
                                            value="3" min="1"></td>
                                    <td><input type="text" class="form-control" name="additional_total[]"
                                            value="$60" disabled></td>
                                    <td><button type="button"
                                            class="btn btn-danger btn-md removeAdditional">Hapus</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>


                <!-- Pricing Summary Section -->
                <div class="row mb-4">
                    <label class="form-label" style="color: green"><strong>Detail Harga Booking</strong></label>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">Deskripsi Biaya</th>
                                    <th class="text-center">Nama Item</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Harga</th>
                                    <th class="text-center theme1">Sub Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Traveller Rows -->
                                <tr>
                                    <td class="text-center align-middle" rowspan="2"><strong>Traveller</strong></td>
                                    <td>Adult</td>
                                    <td class="text-center">4</td>
                                    <td class="text-center">USD 100</td>
                                    <td class="text-center text-primary">USD 400</td>
                                </tr>
                                <tr>
                                    <td>Child</td>
                                    <td class="text-center">3</td>
                                    <td class="text-center">USD 50</td>
                                    <td class="text-center text-primary">USD 150</td>
                                </tr>

                                <!-- Additional Rows -->
                                <tr>
                                    <td class="text-center align-middle" rowspan="3"><strong>Additional</strong></td>
                                    <td>Hotel Singhasari</td>
                                    <td class="text-center">1</td>
                                    <td class="text-center">USD 650</td>
                                    <td class="text-center text-primary">USD 650</td>
                                </tr>
                                <tr>
                                    <td>Mobil Avanza</td>
                                    <td class="text-center">1</td>
                                    <td class="text-center">USD 200</td>
                                    <td class="text-center text-primary">USD 200</td>
                                </tr>
                                <tr>
                                    <td>Kacamata Berenang</td>
                                    <td class="text-center">3</td>
                                    <td class="text-center">USD 20</td>
                                    <td class="text-center text-primary">USD 60</td>
                                </tr>

                                <!-- Total Harga Awal -->
                                <tr>
                                    <td colspan="4" class="text-center"><strong>Total Harga Awal</strong></td>
                                    <td class="text-center text-primary"><strong>USD 1460</strong></td>
                                </tr>

                                <!-- Diskon -->
                                <tr>
                                    <td colspan="3" class="text-danger text-center"><strong>Diskon</strong></td>
                                    <td class="text-center text-danger">(Kode: P4R4D1SE)</td>
                                    <td class="text-center text-danger">- USD 100</td>
                                </tr>

                                <!-- Total Keseluruhan -->
                                <tr>
                                    <td colspan="4" class="text-center text-success"><strong>Total Keseluruhan</strong></td>
                                    <td class="text-center text-success"><strong>USD 1360</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Status Booking Section -->
                <div class="mb-4 justify-content-center">
                    <label class="form-label"><strong>Status Booking</strong></label>
                    <div class="p-3 border rounded">
                        <div class="d-flex flex-wrap justify-content-between">
                            <span class="status-badge status-halfpaid" data-status="Half Paid">Half Paid</span>
                            <span class="status-badge status-fullpaid" data-status="Full Paid">Full Paid</span>
                            <span class="status-badge status-proses" data-status="Proses">Proses</span>
                            <span class="status-badge status-upcoming" data-status="Upcoming">Upcoming</span>
                            <span class="status-badge status-ongoing" data-status="Ongoing">Ongoing</span>
                            <span class="status-badge status-selesai" data-status="Complete">Complete</span>
                            <span class="status-badge status-dibatalkan" data-status="Cancel">Cancel</span>
                        </div>
                    </div>
                </div>

                <style>
                    .status-badge {
                        display: inline-block;
                        font-size: 0.9rem;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        height: 35px;
                    }

                    .status-badge:hover {
                        opacity: 0.8;
                    }

                    .status-badge.active {
                        border: 0.5px solid blue;
                        transform: scale(1.1);
                    }
                </style>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const statusBadges = document.querySelectorAll('.status-badge');

                        statusBadges.forEach(badge => {
                            badge.addEventListener('click', function () {
                                // Remove active class from all badges
                                statusBadges.forEach(b => b.classList.remove('active'));

                                // Add active class to the clicked badge
                                this.classList.add('active');

                                // Get the selected status
                                const selectedStatus = this.getAttribute('data-status');

                                // Update the booking status (example: send to backend)
                                console.log('Selected Status:', selectedStatus);

                                // Example: Update status in the backend
                                fetch(`${window.backendUrl}/api/bookings/update-status`, {
                                    method: 'POST',
                                    headers: {
                                        'Authorization': 'Bearer ' + localStorage.getItem('token'),
                                        'Content-Type': 'application/json',
                                    },
                                    body: JSON.stringify({ status: selectedStatus }),
                                })
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error(`HTTP error: ${response.status}`);
                                    }
                                    return response.json();
                                })
                                .then(result => {
                                    if (result.success) {
                                        alert('Status updated successfully!');
                                    } else {
                                        console.error('Failed to update status:', result.message);
                                    }
                                })
                                .catch(error => {
                                    console.error('Error updating status:', error);
                                });
                            });
                        });
                    });
                </script>

                <!-- Payment Details Section -->

                <div class="mb-4">
                    <label class="form-label"><strong>Metode Pembayaran</strong></label>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Total Bayar :</label>
                            <div class="form-control border">$ 1.000,00</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">DP yang Dibayar :</label>
                            <div class="form-control border">$ 500,00 ( 50% )</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Sisa Tagihan :</label>
                            <div class="form-control border">$ 500,00</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Tanggal Bayar :</label>
                            <div class="form-control border">20 - 01 - 2025</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Batas Tanggal Pelunasan :</label>
                            <div class="form-control border">29 - 02 - 2025</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Metode Pembayaran :</label>
                            <div class="form-control border">Tripay (Virtual Account / QRIS / E-Wallet)</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Status Pembayaran :</label>
                            <div class="form-control bg-warning text-white border-0">DP ( 50 % )</div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end mt-3 mb-4">
                    <button type="button" class="btn btn-secondary me-2" id="kembali">Kembali</button>
                    <button type="button" class="btn btn-primary" style="background-color: #dbffec;color: #0eb369; border-color: #dbffec" id="simpan"><strong>Simpan</strong></button>
                </div>
            </div>
        </form>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Back button functionality
            document.getElementById('kembali').addEventListener('click', function() {
                window.history.back();
            });

            // Calculate total travellers automatically
            const adultCount = document.querySelector('input[name="adult_count"]');
            const childCount = document.querySelector('input[name="child_count"]');
            const totalTravellers = document.querySelector('input[name="total_travellers"]');

            function updateTotalTravellers() {
                totalTravellers.value = parseInt(adultCount.value || 0) + parseInt(childCount.value || 0);
            }

            adultCount.addEventListener('change', updateTotalTravellers);
            childCount.addEventListener('change', updateTotalTravellers);

            // Add Additional Item functionality
            document.getElementById('tambahAdditional').addEventListener('click', function() {
                const itemName = document.getElementById('additionalItem').value;
                const itemQty = document.getElementById('additionalQty').value;
                const itemPrice = document.getElementById('additionalPrice').value;

                if (itemName && itemQty && itemPrice) {
                    const totalPrice = '$' + (parseFloat(itemPrice.replace('$', '')) * parseInt(itemQty))
                        .toFixed(2);

                    const tableBody = document.querySelector('#additionalTable tbody');
                    const newRow = document.createElement('tr');
                    newRow.innerHTML = `
                        <td>${itemName}</td>
                        <td><input type="text" class="form-control" name="additional_price[]" value="${itemPrice}"></td>
                        <td><input type="number" class="form-control" name="additional_qty[]" value="${itemQty}" min="1"></td>
                        <td><input type="text" class="form-control" name="additional_total[]" value="${totalPrice}" readonly></td>
                        <td><button type="button" class="btn btn-danger btn-sm removeAdditional">Hapus</button></td>
                    `;
                    tableBody.appendChild(newRow);

                    // Clear input fields
                    document.getElementById('additionalItem').value = '';
                    document.getElementById('additionalQty').value = '';
                    document.getElementById('additionalPrice').value = '';

                    // Add event listener to new remove button
                    newRow.querySelector('.removeAdditional').addEventListener('click', function() {
                        newRow.remove();
                        updateTotals();
                    });

                    // Update totals
                    updateTotals();
                }
            });

            // Remove Additional Item functionality
            document.querySelectorAll('.removeAdditional').forEach(button => {
                button.addEventListener('click', function() {
                    this.closest('tr').remove();
                    updateTotals();
                });
            });

            // Update totals when input values change
            document.querySelectorAll(
                'input[name="adult_count"], input[name="child_count"], input[name="adult_price"], input[name="child_price"], input[name="additional_qty[]"], input[name="additional_price[]"]'
            ).forEach(input => {
                input.addEventListener('change', function() {
                    updateRowTotal(this);
                    updateTotals();
                });
            });

            function updateRowTotal(input) {
                const row = input.closest('tr');
                const priceInput = row.querySelector(
                    'input[name="adult_price"], input[name="child_price"], input[name*="additional_price"]');
                const qtyInput = row.querySelector(
                    'input[name="adult_count"], input[name="child_count"], input[name*="additional_qty"]'
                );
                const totalInput = row.querySelector(
                    'input[name="adult_total"], input[name="child_total"], input[name*="additional_total"]');

                if (priceInput && qtyInput && totalInput) {
                    const price = parseFloat(priceInput.value.replace('$', '')) || 0;
                    const qty = parseInt(qtyInput.value) || 0;
                    totalInput.value = '$' + (price * qty).toFixed(0);
                }
            }

            function updateTotals() {
                // Calculate traveller totals
                let travellerTotal = 0;
                document.querySelectorAll('input[name="adult_total"], input[name="child_total"]').forEach(input => {
                    travellerTotal += parseFloat(input.value.replace('$', '')) || 0;
                });

                // Calculate additional totals
                let additionalTotal = 0;
                document.querySelectorAll('input[name="additional_total[]"]').forEach(input => {
                    additionalTotal += parseFloat(input.value.replace('$', '')) || 0;
                });

                // Update total price
                const totalPrice = travellerTotal + additionalTotal;
                document.querySelector('input[name="total_price"]').value = '$ ' + totalPrice.toFixed(2);

                // Get discount
                const discount = parseFloat(document.querySelector('input[name="discount"]').value.replace('-$',
                    '')) || 0;

                // Update grand total
                const grandTotal = totalPrice - discount;
                document.querySelector('input[name="grand_total"]').value = '$' + grandTotal.toFixed(2);
                document.querySelector('input[name="payment_total"]').value = '$ ' + grandTotal.toFixed(2);

                // Update remaining amount
                const dpAmount = parseFloat(document.querySelector('input[name="dp_amount"]').value.replace('$ ',
                    '')) || 0;
                const remainingAmount = grandTotal - dpAmount;
                document.querySelector('input[name="remaining_amount"]').value = '$ ' + remainingAmount.toFixed(2);
            }

            // Simpan button functionality (just show an alert for demo purposes)
            document.getElementById('simpan').addEventListener('click', function() {
                alert('Data telah disimpan!');
            });

            // Initialize calculations
            updateTotalTravellers();
            updateTotals();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.backendUrl = "{{ config('app.backendUrl') }}";
            const bookingId = window.location.pathname.split("/").pop();

            fetch(`${window.backendUrl}/api/bookings/${bookingId}`, {
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('token'),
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

                        document.querySelector('#name').textContent = bookingData.users.name;
                        document.querySelector('#phone').textContent = bookingData.users.phone_number;
                        document.querySelector('#email').textContent = bookingData.users.email;
                        document.querySelector('#passport').textContent = bookingData.users.passport;
                        document.querySelector('#drop-off').textContent = bookingData.drop_location;
                        document.querySelector('#pick-up').textContent = bookingData.pickup_location;
                        document.querySelector('#booking-code').textContent = bookingData.booking_code;

                    } else {
                        console.error('Failed fetching package data:', result);
                    }
                })
                .catch(error => {
                    console.error('Error fetching package detail:', error);
                })
        })
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add functionality to remove traveler rows
            document.querySelectorAll('.removeTraveller').forEach(button => {
                button.addEventListener('click', function() {
                    this.closest('tr').remove();
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const adultCountInput = document.querySelector('input[name="adult_count"]');
            const childCountInput = document.querySelector('input[name="child_count"]');
            const totalTravellersInput = document.querySelector('input[name="total_travellers"]');
            const travellerTableBody = document.querySelector('#travellerTable tbody');

            function updateTotalTravellers() {
                const total = parseInt(adultCountInput.value || 0) + parseInt(childCountInput.value || 0);
                totalTravellersInput.value = total;
                updateTravellerRows(total);
            }

            function updateTravellerRows(total) {
                const currentRows = travellerTableBody.querySelectorAll('tr').length;

                if (total > currentRows) {
                    // Add rows if total is greater than current rows
                    for (let i = currentRows + 1; i <= total; i++) {
                        const newRow = document.createElement('tr');
                        newRow.innerHTML = `
                            <td><input type="text" class="form-control" name="traveler_name[]" value="Traveler ${i}"></td>
                            <td><input type="text" class="form-control" name="traveler_nationality[]" value="N/A"></td>
                            <td><button type="button" class="btn btn-danger btn-md removeTraveller">Hapus</button></td>
                        `;
                        travellerTableBody.appendChild(newRow);

                        // Add event listener to the remove button
                        newRow.querySelector('.removeTraveller').addEventListener('click', function() {
                            newRow.remove();
                            updateTotalTravellers();
                        });
                    }
                } else if (total < currentRows) {
                    // Remove rows if total is less than current rows
                    for (let i = currentRows; i > total; i--) {
                        travellerTableBody.lastChild.remove();
                    }
                }
            }

            // Add event listeners to adult and child count inputs
            adultCountInput.addEventListener('change', updateTotalTravellers);
            childCountInput.addEventListener('change', updateTotalTravellers);

            // Initialize rows based on the initial total travelers
            updateTotalTravellers();
        });
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const additionalDropdown = document.getElementById('additionalDropdown');
        const additionalDropdownItems = document.querySelectorAll('.additional-item');
        const additionalInput = document.getElementById('additional_id');
        const additionalPriceInput = document.getElementById('additionalPrice');

        additionalDropdownItems.forEach(item => {
            item.addEventListener('click', function (event) {
                event.preventDefault();
                const selectedValue = this.getAttribute('data-value');
                const selectedText = this.textContent;

                additionalDropdown.querySelector('.placeholder').textContent = selectedText;
                additionalDropdown.querySelector('.placeholder').style.color = "#212529";
                additionalInput.value = selectedValue;

                // Example: Update price based on selected additional (static for now)
                if (selectedValue === "1") {
                    additionalPriceInput.value = "$650";
                } else if (selectedValue === "2") {
                    additionalPriceInput.value = "$300";
                } else if (selectedValue === "3") {
                    additionalPriceInput.value = "$20";
                }
            });
        });
    });
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const statusButtons = document.querySelectorAll('.status-badge');

        statusButtons.forEach(button => {
            button.addEventListener('click', function () {
                // Remove active class from all buttons
                statusButtons.forEach(btn => btn.classList.remove('active'));

                // Add active class to the clicked button
                this.classList.add('active');

                // Get the selected status
                const selectedStatus = this.getAttribute('data-status');

                // Update the booking status (example: send to backend)
                console.log('Selected Status:', selectedStatus);

                // Example: Update status in the backend
                fetch(`${window.backendUrl}/api/bookings/update-status`, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('token'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ status: selectedStatus }),
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error: ${response.status}`);
                    }
                    return response.json();
                })
                .then(result => {
                    if (result.success) {
                        alert('Status updated successfully!');
                    } else {
                        console.error('Failed to update status:', result.message);
                    }
                })
                .catch(error => {
                    console.error('Error updating status:', error);
                });
            });
        });
    });
    </script>
@endsection