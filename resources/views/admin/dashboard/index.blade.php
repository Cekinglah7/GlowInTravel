@extends('admin.layouts.layouts')
@section('content')
    <div class="page-content">
        <div class="row">
            <div class="col-xl-8 col-lg-8 col-md-12">
                <div class="row grid-margin" style="margin-bottom: 10px;">
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-4">
                        <div class="card"
                            style="background-color: #ffece6; border-radius: 10px; padding: 12px; position: relative;">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    style="padding: 4px; width: 40px; height: 40px; background-color: white; border-radius: 5px;"
                                    fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="#E15923"
                                    className="size-6">
                                    <path strokeLinecap="round" strokeLinejoin="round"
                                        d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                </svg>
                                <div class="ms-2">
                                    <h5 class="text-muted" style="font-weight: 400;">Total Booking</h5>
                                    <h4 id="totalBooking" style="font-weight: bold">-</h4> <!-- Add id here -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-4">
                        <div class="card"
                            style="background-color: #ffece6; border-radius: 10px; padding: 12px; position: relative;">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    style="padding: 4px; width: 40px; height: 40px; background-color: white; border-radius: 5px;"
                                    fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="#E15923"
                                    className="size-6">
                                    <path strokeLinecap="round" strokeLinejoin="round"
                                        d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                                <div class="ms-2">
                                    <h5 class="text-muted" style="font-weight: 400;">Total Pelanggan</h5>
                                    <h4 id="totalTraveler" style="font-weight: bold">-</h4> <!-- Add id here -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 mb-4">
                        <div class="card"
                            style="background-color: #ffece6; border-radius: 10px; padding: 12px; position: relative;">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    style="padding: 4px; width: 40px; height: 40px; background-color: white; border-radius: 5px;"
                                    fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="#E15923"
                                    className="size-6">
                                    <path strokeLinecap="round" strokeLinejoin="round"
                                        d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>

                                <div class="ms-2">
                                    <h5 class="text-muted" style="font-weight: 400;">Total Pendapatan</h5>
                                    <h4 id="totalRevenue" style="font-weight: bold">-</h4> <!-- Add id here -->
                                </div>
                            </div>
                            <span
                                style="background-color: #eaf8e5; color: #3a9d5d; padding: 3px 6px; border-radius: 5px; font-size: 12px; position: absolute; bottom: 10px; right: 10px;">+0.00%</span>
                        </div>
                    </div>
                </div>

                <!-- Revenue Chart -->
                <div class="row mb-4">
                    <div class="col-xl-8 col-lg-12 col-md-12">
                        <div class="card h-100 overflow-hidden">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2 mb-md-3">
                                    <!-- Title (left-aligned) -->
                                    <h6 class="card-title mb-0">Pendapatan</h6>

                                    <!-- Right side elements in a flex container -->
                                    <div class="d-flex align-items-center">
                                        <!-- Bulan/Tahun toggle buttons -->
                                        <div class="border rounded p-1 me-2 pendapatan-toggle"
                                            style="display: inline-block; border-color:#003DA6 !important;">
                                            <nav class="nav nav-fill gap-1">
                                                <button class="btn btn-sm btn-outline-primary active" type="button"
                                                    id="pendapatanBulanan"
                                                    style="padding: 0.25rem 0.8rem; border-color: white; color: black; transition: 0.3s; background-color: #003DA6; color: white; border-radius: 7px; font-size: 14px;"
                                                    onclick="toggleActive(this)"
                                                    onmouseover="if (!this.classList.contains('active')) { this.style.backgroundColor='#003DA6'; this.style.color='White'; }"
                                                    onmouseout="if (!this.classList.contains('active')) { this.style.backgroundColor='transparent'; this.style.color='black'; }">
                                                    Bulan
                                                </button>
                                                <button class="btn btn-sm btn-outline-primary d-inline-block" type="button"
                                                    id="pendapatanTahunan"
                                                    style="padding: 0.25rem 0.8rem; border-color: white; color: black; transition: 0.3s; background-color: transparent;border-radius: 7px; font-size: 14px;"
                                                    onclick="toggleActive(this)"
                                                    onmouseover="if (!this.classList.contains('active')) { this.style.backgroundColor='#003DA6'; this.style.color='White'; }"
                                                    onmouseout="if (!this.classList.contains('active')) { this.style.backgroundColor='transparent'; this.style.color='black'; }">
                                                    Tahun
                                                </button>
                                            </nav>
                                        </div>

                                        <!-- Three-dot dropdown menu -->
                                        <div class="dropdown">
                                            <button class="btn p-0" type="button" id="dropdownMenuButton4"
                                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton4">
                                                <a href="{{ url('admin/dashboard/revenue-detail') }}"
                                                    class="dropdown-item d-flex align-items-center" id="revenueViewBtn">
                                                    <i data-feather="eye" class="icon-sm me-2"></i> <span
                                                        class="">View</span>
                                                </a>
                                                <a class="dropdown-item d-flex align-items-center"><i data-feather="printer"
                                                        class="icon-sm me-2"></i> <span class="">Print</span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        // Revenue View Button dynamic link

                                        const bulanBtn = document.getElementById('pendapatanBulanan');
                                        const tahunBtn = document.getElementById('pendapatanTahunan');
                                        const viewBtn = document.getElementById('revenueViewBtn');

                                        function setViewUrl(type) {
                                            if (type === 'year') {
                                                viewBtn.setAttribute('href', "{{ url('admin/dashboard/revenue-detail/year') }}");
                                            } else {
                                                viewBtn.setAttribute('href', "{{ url('admin/dashboard/revenue-detail') }}");
                                            }
                                        }

                                        bulanBtn.addEventListener('click', function() {
                                            setViewUrl('month');
                                        });
                                        tahunBtn.addEventListener('click', function() {
                                            setViewUrl('year');
                                        });
                                        // Set default
                                        setViewUrl('month');
                                    </script>
                                </div>
                                <div id="pendapatanChart"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline mb-2 flex-wrap">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" style="color: #003DA6; border-color:#003DA6"
                                            onmouseover="this.style.backgroundColor='#003DA6'; this.style.color='White';"
                                            onmouseout="this.style.backgroundColor='transparent'; this.style.color='#003DA6';"
                                            style="font-size: 14px;" id="dropdownMenuButton">
                                            Top Package
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" data-type="top-package">Top Package</a>
                                            <a class="dropdown-item" href="#" data-type="top-destination">Top Destinasi</a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn p-0" type="button" id="dropdownMenuButton4"
                                            data-bs-toggle="dropdown">
                                            <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item d-flex align-items-center" id="viewButton"
                                                href="{{ url('admin/dashboard/chart/top-package') }}"><i
                                                    data-feather="eye" class="icon-sm me-2"></i> <span
                                                    class="">View</span></a>
                                            <a class="dropdown-item d-flex align-items-center"><i data-feather="edit-2"
                                                    class="icon-sm me-2"></i> <span class="">Edit</span></a>
                                            <a class="dropdown-item d-flex align-items-center"><i data-feather="trash"
                                                    class="icon-sm me-2"></i> <span class="">Delete</span></a>
                                            <a class="dropdown-item d-flex align-items-center"><i data-feather="printer"
                                                    class="icon-sm me-2"></i> <span class="">Print</span></a>
                                            <a class="dropdown-item d-flex align-items-center"><i data-feather="download"
                                                    class="icon-sm me-2"></i> <span class="">Download</span></a>
                                        </div>
                                    </div>
                                </div>
                                <script>
                                    // Update viewButton href according to dropdown selection
                                    document.querySelectorAll('.dropdown-item[data-type]').forEach(el => {
                                        el.addEventListener('click', function (e) {
                                            e.preventDefault();
                                            const type = this.getAttribute('data-type');
                                            let url = '';
                                            if (type === 'top-package') {
                                                url = "{{ url('admin/dashboard/chart/top-package') }}";
                                            } else if (type === 'top-destination') {
                                                url = "{{ url('admin/dashboard/chart/top-destination') }}";
                                            }
                                            document.getElementById('viewButton').setAttribute('href', url);
                                        });
                                    });
                                </script>
                                <div id="destinasiChart" style="height: 250px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Top Destinasi Chart -->


                <!-- Travel Packages -->
                <div class="row mb-4">
                    <div class="col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center ">
                                    <div class="d-flex align-items-center mb-3 ">
                                        <div class="position-relative border border-primary rounded shadow-lg me-3"
                                            style="width: 50px; height: 50px; display: flex; justify-content: center; align-items: center; background-color: #E15923;">
                                            {{-- <div class="position-relative" style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; background-color: #E15923;"> --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                                viewBox="0 0 24 24">
                                                <path fill="none" stroke="white" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M17.8 19.2L16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8L4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1l3 2l2 3l1-1v-3l3-2l3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2" />
                                            </svg>
                                            {{-- </div> --}}
                                        </div>
                                        <div>
                                            <h5 class="card-title mb-1 ml-5">Total Trips</h5>
                                            <h4>-</h4>
                                        </div>
                                    </div>
                                    <div id="liner-bar" style="width: 80%; height: 70%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Monthly Sales -->
                <div class="row">
                    <div class="col-lg-12 col-xl-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <h6 id="titleSales" class="card-title">Pemesanan Bulanan</h6>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="border rounded p-1 pemesanan-toggle"
                                            style="display: inline-block; border-color:#003DA6 !important;">
                                            <nav class="nav nav-pills nav-fill gap-1">
                                                <button class="btn btn-sm btn-outline-primary d-inline-block active"
                                                    type="button" id="pemesananBulanan"
                                                    style="padding: 0.25rem 0.8rem; border-color: white; color: black; transition: 0.3s; background-color: #003DA6; color: white; border-radius: 7px; font-size: 14px;"
                                                    onclick="toggleActive(this)"
                                                    onmouseover="if (!this.classList.contains('active')) { this.style.backgroundColor='#003DA6'; this.style.color='White'; }"
                                                    onmouseout="if (!this.classList.contains('active')) { this.style.backgroundColor='transparent'; this.style.color='black'; }">
                                                    Bulan
                                                </button>
                                                <button class="btn btn-sm btn-outline-primary d-inline-block"
                                                    type="button" id="pemesananTahunan"
                                                    style="padding: 0.25rem 0.8rem; border-color: white; color: black; transition: 0.3s; background-color: transparent;border-radius: 7px; font-size: 14px;"
                                                    onclick="toggleActive(this)"
                                                    onmouseover="if (!this.classList.contains('active')) { this.style.backgroundColor='#003DA6'; this.style.color='White'; }"
                                                    onmouseout="if (!this.classList.contains('active')) { this.style.backgroundColor='transparent'; this.style.color='black'; }">
                                                    Tahun
                                                </button>
                                            </nav>
                                        </div>
                                        <div class="dropdown mb-2">
                                            <button class="btn p-0" type="button" id="dropdownMenuButton4"
                                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton4">
                                                <a class="dropdown-item d-flex align-items-center"><i data-feather="eye"
                                                        class="icon-sm me-2"></i> <span class="">View</span></a>
                                                <a class="dropdown-item d-flex align-items-center"><i
                                                        data-feather="edit-2" class="icon-sm me-2"></i> <span
                                                        class="">Edit</span></a>
                                                <a class="dropdown-item d-flex align-items-center"><i data-feather="trash"
                                                        class="icon-sm me-2"></i> <span class="">Delete</span></a>
                                                <a class="dropdown-item d-flex align-items-center"><i
                                                        data-feather="printer" class="icon-sm me-2"></i> <span
                                                        class="">Print</span></a>
                                                <a class="dropdown-item d-flex align-items-center"><i
                                                        data-feather="download" class="icon-sm me-2"></i> <span
                                                        class="">Download</span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p id="salesDescription" class="text-muted">-</p>
                                <div id="monthlySalesChart"></div>
                            </div>
                        </div>
                    </div>
                </div> <!-- row -->

                <!-- Latest Orders Table -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-3 d-flex align-items-center">
                                        <h6 class="card-title mb-0">Pemesanan Terbaru</h6>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Package</th>
                                                <th>Durasi</th>
                                                <th>Tanggal</th>
                                                <th>Harga</th>
                                                <th class="status-column">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SCRIPT PEMESANAN TERBARU -->
            <script>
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
                        case "solo trip":
                            classBadge = "trip-badge solo-trip";
                            break;
                        case "open trip":
                            classBadge = "trip-badge open-trip";
                            break;
                        case "private trip":
                            classBadge = "trip-badge private-trip";
                            break;
                        default:
                            bgClass = "bg-secondary";
                            textColor = "#343a40";
                    }
                    const span = document.createElement("span");
                    span.className = classBadge;
                    span.textContent = status;
                    return span.outerHTML;
                }

                async function fetchLatestBookings() {
                    try {
                        const tableBody = document.querySelector('.table tbody');
                        tableBody.innerHTML = '<tr><td colspan="6" class="text-center">Loading...</td></tr>'; // Add loader

                        const response = await fetch(
                            "{{ config('app.backendUrl') }}/api/bookings", { // Fetch latest bookings
                                method: 'GET',
                                headers: {
                                    'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                                    'Accept': 'application/json',
                                }
                            });

                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }

                        const data = await response.json();
                        const bookings = data.data.slice(0, 5) || []; // Use data array for latest 5 bookings

                        tableBody.innerHTML = ''; // Clear loader

                        bookings.forEach(booking => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${booking.users.name || '-'}</td>
                                <td>${booking.package_name || '-'}</td>
                                <td>${booking.packages.trip_duration || '-'}</td>
                                <td>${new Date(booking.booking_date).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' }) || '-'}</td>
                                <td>${booking.booking_adult_price ? `$${booking.booking_adult_price.toLocaleString('id-ID')}` : '-'}</td>
                                <td class="status-column">
                                    ${getStatusText(booking.status)}
                                </td>
                            `;
                            tableBody.appendChild(row);
                        });
                    } catch (error) {
                        console.error('Error fetching latest bookings:', error);
                        const tableBody = document.querySelector('.table tbody');
                        tableBody.innerHTML =
                            '<tr><td colspan="6" class="text-center">Error loading data</td></tr>'; // Show error message
                    }
                }

                fetchLatestBookings(); // Call the function to fetch and display latest bookings
            </script>
            <!-- Right Column - Calendar and Upcoming Trips -->
            <div class="col-xl-4 col-lg-4 col-md-12">
                <div class="card mb-4">
                    <div class="calendar-container">
                        <header class="calendar-header">
                            <div class="d-flex align-items-center">
                                <p class="calendar-current-date mb-0"></p>
                                <p class="dropdown-month mb-0 ms-2">
                                    <i class="link-icon" data-feather="chevron-down" style="color: #003DA6;"></i>
                                </p>
                            </div>
                            <div class="calendar-navigation">
                                <span id="calendar-prev"
                                    class="material-symbols-rounded d-flex align-items-center justify-content-center">
                                    <i class="link-icon" data-feather="chevron-left" style="color: #003DA6;"></i>
                                </span>
                                <span id="calendar-next"
                                    class="material-symbols-rounded d-flex align-items-center justify-content-center">
                                    <i class="link-icon" data-feather="chevron-right" style="color: #003DA6;"></i>
                                </span>
                            </div>
                        </header>

                        <div class="calendar-body">
                            <ul class="calendar-weekdays">
                                <li>Sun</li>
                                <li>Mon</li>
                                <li>Tue</li>
                                <li>Wed</li>
                                <li>Thu</li>
                                <li>Fri</li>
                                <li>Sat</li>
                            </ul>
                            <ul class="calendar-dates"></ul>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Trips Card -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="card-title mb-0">Trip Mendatang</h6>
                        </div>

                        <div id="upcomingTripsContainer">
                            <p class="text-muted text-center">Loading upcoming trips...</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Page Content End -->

            <script>
                window.backendUrl = "{{ config('app.backendUrl') }}";
            </script>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.35.3/apexcharts.min.js"></script>
            <script src="/dashboard/assets/js/liner-bar.js"></script>

            {{-- Skrip terpadu untuk semua fetch & render --}}
            <script>
                function getStatusText(status) {
                    const s = (status || '').toLowerCase();
                    let classBadge;
                    switch (s) {
                        case 'active':
                        case 'completed':
                            classBadge = 'status-badge status-selesai';
                            break;
                        case 'inactive':
                        case 'on proccess':
                            classBadge = 'status-badge status-proses';
                            break;
                        case 'expired':
                        case 'cancelled':
                            classBadge = 'status-badge status-dibatalkan';
                            break;
                        case 'on going':
                            classBadge = 'status-badge status-ongoing';
                            break;
                        case 'full paid':
                            classBadge = 'status-badge status-fullpaid';
                            break;
                        case 'half paid':
                            classBadge = 'status-badge status-halfpaid';
                            break;
                        case 'up coming':
                            classBadge = 'status-badge status-upcoming';
                            break;
                        case 'solo trip':
                            classBadge = 'trip-badge solo-trip';
                            break;
                        case 'open trip':
                            classBadge = 'trip-badge open-trip';
                            break;
                        case 'private trip':
                            classBadge = 'trip-badge private-trip';
                            break;
                        default:
                            classBadge = 'status-badge status-default';
                    }
                    const span = document.createElement('span');
                    span.className = classBadge;
                    span.textContent = status;
                    return span.outerHTML;
                }

                // —————— 1) Global config & URLs ——————
                const backend = window.backendUrl;
                const token = sessionStorage.getItem('token');
                const headers = {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                };
                const year = new Date().getFullYear();
                const last5Y = Array.from({
                    length: 5
                }, (_, i) => year - 4 + i).join(',');

                const coreUrls = {
                    summary: `${backend}/api/bookings/dashboard-summary`,
                    revenueMon: `${backend}/api/bookings/revenue?type=monthly&year=${year}`,
                    revenueYear: `${backend}/api/bookings/revenue?type=annual&years=${last5Y}`,
                    latest: `${backend}/api/bookings/latest?limit=5`,
                    upcoming: `${backend}/api/bookings/upcoming?limit=10`,
                    countsMon: `${backend}/api/bookings/counts?type=monthly&year=${year}`,
                    countsYear: `${backend}/api/bookings/counts?type=yearly&years=${last5Y}`,
                    countComp: `${backend}/api/bookings?filters[status]=Completed&perPage=1`,
                    countCancel: `${backend}/api/bookings?filters[status]=Cancelled&perPage=1`
                };

                const donutUrls = {
                    'top-package': `${backend}/api/bookings/top-package?limit=5`,
                    'best-package': `${backend}/api/bookings/best-package?limit=5`,
                    'top-destination': `${backend}/api/bookings/top-destination?limit=5`
                };

                // —————— 2) loadCore(): summary, area chart, latest table, upcoming, bar chart ——————
                async function loadCore() {
                    const [rSum, rRevMon, rLat, rUpc, rComp, rCancel] = await Promise.all([
                        fetch(coreUrls.summary, {
                            headers
                        }),
                        fetch(coreUrls.revenueMon, {
                            headers
                        }),
                        fetch(coreUrls.latest, {
                            headers
                        }),
                        fetch(coreUrls.upcoming, {
                            headers
                        }),
                        fetch(coreUrls.countComp, {
                            headers
                        }),
                        fetch(coreUrls.countCancel, {
                            headers
                        }),
                    ]);
                    [rSum, rRevMon, rLat, rUpc, rComp, rCancel].forEach(r => {
                        if (!r.ok) throw new Error(`Core fetch gagal: ${r.url}`);
                    });
                    const [jsSum, jsRevMon, jsLat, jsUpc, jsComp, jsCancel] = await Promise.all([
                        rSum.json(), rRevMon.json(), rLat.json(), rUpc.json(), rComp.json(), rCancel.json()
                    ]);

                    // — Render liner Bar —
                    const compCount = jsComp.meta.total;
                    const cancelCount = jsCancel.meta.total;
                    const inProg = jsSum.data.totalBooking - compCount;
                    const allCount = compCount + inProg + cancelCount;

                    document.querySelector('.card-title.mb-1 + h4')
                        .textContent = allCount.toLocaleString();

                    // render liner bar
                    new LinerBar('#liner-bar', {
                        items: [{
                                name: 'Selesai',
                                value: compCount,
                                color: '#FF9D77'
                            },
                            {
                                name: 'Dipesan',
                                value: inProg,
                                color: '#E15923'
                            },
                            {
                                name: 'Dibatalkan',
                                value: cancelCount,
                                color: '#E12923'
                            }
                        ]
                    }).render();

                    document.getElementById('totalBooking').textContent = jsSum.data.totalBooking;
                    document.getElementById('totalTraveler').textContent = jsSum.data.totalTraveler;
                    const revEl = document.getElementById('totalRevenue');
                    revEl.textContent = new Intl.NumberFormat('en-US', {
                        style: 'currency',
                        currency: 'USD'
                    }).format(jsSum.data.revenueCurrent);
                    (cur => {
                        const prev = jsSum.data.revenuePrevious;
                        const pct = prev === 0 ? 100 : (cur - prev) / prev * 100;
                        const span = document.createElement('span');
                        span.textContent = `${pct>=0?'+':''}${pct.toFixed(1)}%`;
                        Object.assign(span.style, {
                            position: 'absolute',
                            bottom: '10px',
                            right: '10px',
                            padding: '3px 6px',
                            borderRadius: '5px',
                            fontSize: '12px',
                            backgroundColor: pct >= 0 ? '#eaf8e5' : '#f8e5e5',
                            color: pct >= 0 ? '#3a9d5d' : '#d85c3a'
                        });
                        revEl.closest('.card').appendChild(span);
                    })(jsSum.data.revenueCurrent);

                    // — Render Area Chart —
                    let areaChart;
                    async function renderArea(type) {
                        const js = (type === 'month') ?
                            jsRevMon :
                            await (await fetch(coreUrls.revenueYear, {
                                headers
                            })).json();
                        const cats = type === 'month' ? js.months : js.years;
                        const data = js.series;
                        const opts = {
                            chart: {
                                type: 'area',
                                height: 300,
                                toolbar: {
                                    show: false
                                }
                            },
                            series: [{
                                name: 'Revenue',
                                data
                            }],
                            colors: ['#E15923'],
                            xaxis: {
                                categories: cats
                            },
                            stroke: {
                                curve: 'smooth',
                                width: 2
                            },
                            fill: {
                                type: 'gradient',
                                gradient: {
                                    shadeIntensity: 1,
                                    opacityFrom: 0.7,
                                    opacityTo: 0.3
                                }
                            },
                            dataLabels: {
                                enabled: false
                            },
                            tooltip: {
                                y: {
                                    formatter: v => '$ ' + v.toLocaleString()
                                }
                            }
                        };
                        if (areaChart) areaChart.destroy();
                        areaChart = new ApexCharts(
                            document.querySelector('#pendapatanChart'), opts
                        );
                        areaChart.render();
                    }
                    document.getElementById('pendapatanBulanan')
                        .onclick = () => renderArea('month');
                    document.getElementById('pendapatanTahunan')
                        .onclick = () => renderArea('year');
                    await renderArea('month');

                    // — Render Latest Orders Table —
                    document.querySelector('.table tbody').innerHTML =
                        jsLat.data.map(b => `
        <tr>
          <td>${b.users.name||'-'}</td>
          <td>${b.package_name||'-'}</td>
          <td>${b.packages.trip_duration||'-'}</td>
          <td>${new Date(b.booking_date).toLocaleDateString('id-ID',{year:'numeric',month:'long',day:'numeric'})}</td>
          <td>${b.booking_adult_price? '$'+b.booking_adult_price.toLocaleString() : '-'}</td>
          <td class="status-column">${getStatusText(b.status)}</td>
        </tr>
      `).join('');

                    // — Render Upcoming Trips —
                    const upc = document.getElementById('upcomingTripsContainer');
                    upc.innerHTML = jsUpc.data.length ?
                        jsUpc.data.map(t => `
          <div class="card mb-3"><div class="card-body p-3 d-flex">
            <img src="${t.packages.thumbnail && !t.packages.thumbnail.startsWith('http') ? `${backend}/storage/${t.packages.thumbnail}` : '/assets/images/nodatalaptop.jpg'}"
                 class="rounded" style="width:70px;height:70px;object-fit:cover;" alt="">
            <div class="ms-3 w-100 position-relative">
              ${getStatusText(t.packages.package_category||'')}
              <div class="mt-1"><strong>${t.packages.package_name}</strong></div>
              <small>${t.option||''}</small>
              <div class="text-end position-absolute" style="bottom:0px;right:10px;">
                <i data-feather="calendar" class="text-muted"></i>
                <small>${new Date(t.booking_date).toLocaleDateString('id-ID')}</small>
              </div>
            </div>
          </div></div>
        `).join('') :
                        '<p class="text-muted text-center">No upcoming trips found.</p>';

                    // — Render Sales Bar Chart —
                    let salesChart;
                    async function renderSales(type) {
                        const res = await fetch(
                            type === 'month' ? coreUrls.countsMon : coreUrls.countsYear, {
                                headers
                            }
                        );
                        const js = await res.json();
                        const series = js.data.series;
                        const cats = type === 'month' ? js.data.months : js.data.years;
                        document.getElementById('titleSales').textContent =
                            type === 'month' ? 'Pemesanan Bulanan' : 'Pemesanan Tahunan';
                        document.getElementById('salesDescription').textContent =
                            type === 'month' ?
                            'Pemesanan bulanan menunjukkan jumlah package yang dipesan dalam satu bulan.' :
                            'Pemesanan tahunan menunjukkan jumlah package yang dipesan dalam satu tahun.';
                        const opts = {
                            chart: {
                                type: 'bar',
                                height: 318,
                                toolbar: {
                                    show: false
                                }
                            },
                            series,
                            colors: ['#FF9D77', '#E15923', '#E12923'],
                            xaxis: {
                                categories: cats,
                                type: 'category'
                            },
                            plotOptions: {
                                bar: {
                                    columnWidth: '50%',
                                    borderRadius: 4
                                }
                            },
                            dataLabels: {
                                enabled: false
                            },
                            grid: {
                                padding: {
                                    bottom: -4
                                },
                                xaxis: {
                                    lines: {
                                        show: true
                                    }
                                },
                                borderColor: '#e0e0e0'
                            },
                            yaxis: {
                                title: {
                                    text: 'Number of Bookings',
                                    style: {
                                        fontSize: '9px',
                                        color: '#888'
                                    }
                                }
                            },
                            legend: {
                                position: 'bottom',
                                horizontalAlign: 'center',
                                itemMargin: {
                                    horizontal: 8,
                                    vertical: 10
                                }
                            },
                            stroke: {
                                width: 0
                            },
                            tooltip: {
                                theme: 'light'
                            }
                        };
                        if (salesChart) salesChart.destroy();
                        salesChart = new ApexCharts(
                            document.querySelector('#monthlySalesChart'), opts
                        );
                        salesChart.render();
                    }
                    document.getElementById('pemesananBulanan')
                        .onclick = () => renderSales('month');
                    document.getElementById('pemesananTahunan')
                        .onclick = () => renderSales('year');
                    await renderSales('month');
                }

                // —————— 3) loadDonuts(): donut charts independent ——————
                async function loadDonuts() {
                    try {
                        const js = await (await fetch(donutUrls['top-package'], {
                            headers
                        })).json();
                        renderDonut(js.data);
                    } catch (e) {
                        console.warn('top-package failed', e);
                    }
                    // Set label default
                    document.getElementById('dropdownMenuButton').textContent = 'Top Package';
                    document.getElementById('dropdownMenuButton').textContent = 'Top Package';
                    document.querySelectorAll('.dropdown-item[data-type]').forEach(el => {
                        el.onclick = async e => {
                            e.preventDefault();
                            const mode = el.dataset.type;
                            try {
                                const js = await (await fetch(donutUrls[mode], {
                                    headers
                                })).json();
                                renderDonut(js.data);
                                document.getElementById('dropdownMenuButton').textContent = el.textContent;
                            } catch {}
                        };
                    });
                }

                // renderDonut reused for all modes
                let donutChart;

                function renderDonut(arr) {
                    const total = arr.reduce((s, d) => s + d.count, 0);
                    const opts = {
                        series: arr.map(d => d.count),
                        chart: {
                            type: 'donut',
                            height: 300,
                            toolbar: {
                                show: false
                            }
                        },
                        colors: ['#E15923', '#f58559', '#f7a385', '#f9c1af', '#fcdfd5'],
                        labels: arr.map(d => d.name),
                        plotOptions: {
                            pie: {
                                donut: {
                                    size: '65%'
                                }
                            }
                        },
                        dataLabels: {
                            enabled: false
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'left',
                            formatter: (name, opts) =>
                                `${name}: ${((opts.w.globals.series[opts.seriesIndex]/total*100).toFixed(1))}%`
                        }
                    };
                    if (donutChart) donutChart.destroy();
                    donutChart = new ApexCharts(
                        document.querySelector('#destinasiChart'), opts
                    );
                    donutChart.render();
                }

                // ——— Calendar with dropdown month ———
                const months = [
                    'January', 'February', 'March', 'April', 'May', 'June',
                    'July', 'August', 'September', 'October', 'November', 'December'
                ];
                let today = new Date();
                let currentMonth = today.getMonth();
                let currentYear = today.getFullYear();

                // Build month-selector dropdown
                (function initMonthDropdown() {
                    const dropdown = document.querySelector('.dropdown-month');
                    const list = document.createElement('ul');
                    list.className = 'month-selector list-unstyled bg-white border rounded shadow-sm';
                    Object.assign(list.style, {
                        position: 'absolute',
                        top: '100%',
                        left: '0',
                        display: 'none',
                        zIndex: 10,
                        margin: 0,
                        padding: '0.5em'
                    });
                    months.forEach((m, idx) => {
                        const li = document.createElement('li');
                        li.textContent = m;
                        Object.assign(li.style, {
                            padding: '0.25em 0.5em',
                            cursor: 'pointer'
                        });
                        li.addEventListener('mouseover', () => li.style.backgroundColor = '#f0f0f0');
                        li.addEventListener('mouseout', () => li.style.backgroundColor = 'transparent');
                        li.addEventListener('click', () => {
                            currentMonth = idx;
                            updateCalendar();
                            list.style.display = 'none';
                        });
                        list.appendChild(li);
                    });
                    dropdown.style.position = 'relative';
                    dropdown.appendChild(list);

                    // toggle on click
                    dropdown.addEventListener('click', e => {
                        e.stopPropagation();
                        list.style.display = list.style.display === 'block' ? 'none' : 'block';
                    });
                    // click outside closes
                    document.addEventListener('click', () => list.style.display = 'none');
                })();

                // Generate the date boxes
                function generateCalendar(month, year) {
                    const datesEl = document.querySelector('.calendar-dates');
                    datesEl.innerHTML = '';
                    const daysInMonth = new Date(year, month + 1, 0).getDate();
                    const firstDay = new Date(year, month, 1).getDay();
                    // Fill 42 slots (6 weeks)
                    for (let i = 0; i < 42; i++) {
                        const li = document.createElement('li');
                        let dateNum = i - firstDay + 1;
                        if (i < firstDay || dateNum > daysInMonth) {
                            li.textContent = '';
                        } else {
                            li.textContent = dateNum;
                            if (
                                dateNum === today.getDate() &&
                                month === today.getMonth() &&
                                year === today.getFullYear()
                            ) {
                                li.classList.add('active'); // highlight today
                            }
                        }
                        datesEl.appendChild(li);
                    }
                }

                // Update header & regenerate
                function updateCalendar() {
                    document.querySelector('.calendar-current-date')
                        .textContent = `${months[currentMonth]} ${currentYear}`;
                    generateCalendar(currentMonth, currentYear);
                }

                // Prev/Next buttons
                document.getElementById('calendar-prev')
                    .addEventListener('click', () => {
                        currentMonth--;
                        if (currentMonth < 0) {
                            currentMonth = 11;
                            currentYear--;
                        }
                        updateCalendar();
                    });
                document.getElementById('calendar-next')
                    .addEventListener('click', () => {
                        currentMonth++;
                        if (currentMonth > 11) {
                            currentMonth = 0;
                            currentYear++;
                        }
                        updateCalendar();
                    });

                function activateToggle(groupSelector, clickedButton) {
                    const btns = document.querySelectorAll(groupSelector + ' button');
                    btns.forEach(b => {
                        b.classList.remove('active');
                        b.style.backgroundColor = 'transparent';
                        b.style.color = 'black';
                    });
                    clickedButton.classList.add('active');
                    clickedButton.style.backgroundColor = '#003DA6';
                    clickedButton.style.color = 'white';
                }

                // Pendapatan
                // ...existing code...
                document.getElementById('pendapatanBulanan').addEventListener('click', e => {
                    activateToggle('.pendapatan-toggle nav', e.currentTarget);
                    renderArea('month');
                });
                document.getElementById('pendapatanTahunan').addEventListener('click', e => {
                    activateToggle('.pendapatan-toggle nav', e.currentTarget);
                    renderArea('year');
                });

                document.getElementById('pemesananBulanan').addEventListener('click', e => {
                    activateToggle('.pemesanan-toggle nav', e.currentTarget);
                    renderSales('month');
                });
                document.getElementById('pemesananTahunan').addEventListener('click', e => {
                    activateToggle('.pemesanan-toggle nav', e.currentTarget);
                    renderSales('year');
                });
                // ...existing code...



                // —————— 5) Init ——————
                document.addEventListener('DOMContentLoaded', async () => {
                    try {
                        await loadCore();
                    } catch (e) {
                        console.error('Core load failed', e);
                    } finally {
                        if (window.hidePreloader) window.hidePreloader();
                    }
                    loadDonuts();
                    updateCalendar();

                    activateToggle('.nav-pills', document.getElementById('pemesananBulanan'));
                    F
                });
            </script>
        @endsection
