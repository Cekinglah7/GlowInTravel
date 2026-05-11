@extends('admin.layouts.layouts')
@section('content')
    <x-breadcrumb pageTitle="Overview" pageSubtitle="Detail Data Traveler" />

    <div class="row mb-2" style="font-size: 1.2rem">

        <!-- Profile Picture -->
        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="row mb-2">
                        <!-- Traveler Photo -->
                        <div class="col-4 d-flex justify-content-center align-items-center">
                            <div class="rounded-circle overflow-hidden" style="width: 130px; height: 115px; max-width: 100%;">
                                <img id="traveler-photo" class="img-fluid" 
                                     style="width: 100%; height: 100%; object-fit: cover;" alt="Traveler Photo">
                            </div>
                        </div>
                        <!-- Traveler Name and Phone -->
                        <div class="col-8 d-flex flex-column justify-content-center">
                            <h2 class="mb-2 theme1"><strong id="traveler-name">Loading...</strong></h2>
                            <h4 id="traveler-phone">Loading...</h4>
                        </div>
                    </div>
                    <div class="row">
                        <!-- Left Column: Traveler Details -->
                        <div class="col-md-12 mt-1">
                            <div class="row mb-1">
                                <div class="col-6 col-md-4">
                                    <div class="info-item">
                                        <span class="text-muted">Email:</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-8">
                                    <span id="traveler-email">Loading...</span>
                                </div>
                            </div>

                            <div class="row mb-1">
                                <div class="col-6 col-md-4">
                                    <div class="info-item">
                                        <span class="text-muted">Alamat:</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-8">
                                    <span id="traveler-address">Loading...</span>
                                </div>
                            </div>

                            <div class="row mb-1">
                                <div class="col-6 col-md-4">
                                    <div class="info-item">
                                        <span class="text-muted">Passport:</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-8">
                                    <span id="traveler-passport">Loading...</span>
                                </div>
                            </div>

                            <div class="row mb-1">
                                <div class="col-6 col-md-4">
                                    <div class="info-item">
                                        <span class="text-muted">Pekerjaan:</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-8">
                                    <span id="traveler-job">Loading...</span>
                                </div>
                            </div>

                            <div class="row mb-1">
                                <div class="col-6 col-md-4">
                                    <div class="info-item">
                                        <span class="text-muted">Negara:</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-8">
                                    <span id="traveler-nationality">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Current Booking Details -->
        <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <h2><strong>Pemesanan Saat Ini</strong></h2>
                        <div class="d-flex align-items-center gap-2 mt-2 me-4 ms-auto">
                            <span class="text-muted">Status:</span>
                            <span id="current-booking-status" class="status-badge">Loading...</span>
                        </div>
                    </div>

                    <!-- Grid Layout for Large Screens, Horizontal Scroll for Small Screens -->
                    <div id="current-booking-images" class="d-flex flex-nowrap overflow-auto pb-2 align-items-center"
                        style="gap: 15px; max-width: 100%;">
                        <!-- Loading spinner -->
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <div class="mt-4 mb-4">
                        <p><strong>Additional:</strong> <span id="current-booking-additional">Loading...</span></p>
                    </div>

                    <!-- Package Details -->
                    <div class="d-flex flex-wrap align-items-center mt-2 gap-4">
                        <div class="position-relative rounded-circle border border-primary p-1 shadow-lg"
                            style="width: 50px; height: 50px;">
                            <div class="position-relative rounded-circle d-flex justify-content-center align-items-center"
                                style="width: 40px; height: 40px; background-color: rgba(255, 165, 0, 0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="#E15923" class="size-6"
                                    style="width: 100%; height: 100%; opacity: 1;">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex-grow-1">
                            <p class="mb-0 fw-bold">Nama Package</p>
                            <p id="current-booking-package" class="text-muted">Loading...</p>
                        </div>

                        <div class="flex-grow-1">
                            <p class="mb-0 fw-bold">Tanggal Trip</p>
                            <p id="current-booking-date" class="text-muted">Loading...</p>
                        </div>

                        <div class="flex-grow-1">
                            <p class="mb-0 fw-bold">Harga Package</p>
                            <p id="current-booking-price" class="text-muted">Loading...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Pemesanan -->
    <div class="row mb-2" style="font-size: 1.2rem">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="mb-2">
                        <h2 class="mb-4"><strong>History Pemesanan</strong></h2>
                        <div id="booking-history-container">
                            <!-- Booking history items will be loaded here dynamically -->
                            <div class="d-flex justify-content-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript to fetch traveler data from API -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.backendUrl = "{{ config('app.backendUrl') }}";
            const travelerId = getTravelerIdFromUrl();

            // Fetch traveler data
            fetchTravelerData(travelerId);

            // Fetch traveler's bookings
            fetchTravelerBookings(travelerId);
        });

        function getTravelerIdFromUrl() {
            // Extract traveler ID from URL (assuming the format is '/admin/traveler/{id}')
            const urlParts = window.location.pathname.split('/');
            return urlParts[urlParts.length - 1];
        }

        function fetchTravelerData(travelerId) {
            fetch(window.backendUrl + '/api/users/' + travelerId, {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const traveler = data.data;
                        console.log("Traveler data loaded:", traveler);

                        // Update profile information
                        document.getElementById('traveler-name').textContent = traveler.name || 'N/A';
                        document.getElementById('traveler-phone').textContent = traveler.phone_number || 'N/A';
                        document.getElementById('traveler-email').textContent = traveler.email || 'N/A';
                        document.getElementById('traveler-address').textContent = traveler.address || 'N/A';
                        document.getElementById('traveler-passport').textContent = traveler.passport || 'N/A';
                        document.getElementById('traveler-job').textContent = traveler.job || 'N/A';
                        document.getElementById('traveler-nationality').textContent = traveler.nationality || 'N/A';

                        // Update profile photo if available
                        const photo = traveler.photo_profile;
                        document.getElementById('traveler-photo').src = photo ?
                            (photo.startsWith('http') ?
                                photo :
                                `${window.backendUrl}/storage/${photo}`) :
                            "{{ asset('assets/images/user-default.png') }}";
                    } else {
                        console.error("Failed to fetch traveler data:", data.message);
                        Swal.fire({
                            title: "Error!",
                            text: "Gagal mengambil data traveler. " + data.message,
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                })
                .catch(error => {
                    console.error('Error fetching traveler data:', error);
                    Swal.fire({
                        title: "Error!",
                        text: "Terjadi kesalahan. Silakan coba lagi nanti.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                });
        }

        function fetchTravelerBookings(travelerId) {
            // First, fetch all bookings
            fetch(window.backendUrl + '/api/bookings', {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        console.log("All bookings data loaded:", data.data);

                        // Filter bookings by user_id to get this traveler's bookings
                        const travelerBookings = data.data.filter(booking => booking.user_id === travelerId);
                        console.log("Traveler's bookings:", travelerBookings);

                        if (travelerBookings.length > 0) {
                            // Define active statuses that should be considered current bookings
                            const activeStatuses = ['pending', 'process', 'confirmed', 'on proccess', 'on going',
                                'half paid', 'full paid', 'up coming', 'active'
                            ];

                            // Find current booking (any active status)
                            const currentBooking = travelerBookings.find(booking =>
                                booking.status && activeStatuses.includes(booking.status.toLowerCase())
                            );

                            if (currentBooking) {
                                updateCurrentBookingData(currentBooking);
                            } else {
                                clearCurrentBookingData();
                            }

                            // Filter history bookings (completed or cancelled only)
                            const historyBookings = travelerBookings.filter(booking =>
                                booking.status && ['completed', 'cancelled', 'dibatalkan', 'expired', 'inactive']
                                .includes(booking.status.toLowerCase())
                            );

                            updateBookingHistory(historyBookings);
                        } else {
                            clearCurrentBookingData();
                            updateBookingHistory([]);
                        }
                    } else {
                        console.error("Failed to fetch bookings:", data.message);
                        clearCurrentBookingData();
                        updateBookingHistory([]);
                    }
                })
                .catch(error => {
                    console.error('Error fetching bookings:', error);
                    clearCurrentBookingData();
                    updateBookingHistory([]);
                });
        }

        function updateCurrentBookingData(booking) {
            // Update booking status
            const statusElement = document.getElementById('current-booking-status');
            statusElement.innerHTML = getStatusText(booking.status);
            // statusElement.className = 'status-badge status-' + booking.status.toLowerCase();

            // Update booking images
            const imagesContainer = document.getElementById('current-booking-images');
            imagesContainer.innerHTML = '';

            if (booking.packages && booking.packages.images && booking.packages.images.length > 0) {
                booking.packages.images.forEach(image => {
                    const imageDiv = document.createElement('div');
                    imageDiv.className = 'rounded flex-shrink-0';
                    imageDiv.style = 'width: 285px; height: 50%; overflow: hidden;';

                    const imgElement = document.createElement('img');
                    imgElement.src = window.backendUrl + '/storage/' + image.image_path;
                    imgElement.alt = booking.packages.package_name || 'Package Image';
                    imgElement.className = 'img-fluid';
                    imgElement.style = 'width: 100%; height: 100%; object-fit: cover; border-radius: 5px;';

                    imageDiv.appendChild(imgElement);
                    imagesContainer.appendChild(imageDiv);
                });
            } else {
                // Add placeholder image
                const placeholderDiv = document.createElement('div');
                placeholderDiv.className = 'rounded flex-shrink-0';
                placeholderDiv.style = 'width: 285px; height: 50%; overflow: hidden;';

                const placeholderImg = document.createElement('img');
                placeholderImg.src = "{{ url('assets/images/bungalow.jpg') }}";
                placeholderImg.alt = 'No images available';
                placeholderImg.className = 'img-fluid';
                placeholderImg.style = 'width: 100%; height: 100%; object-fit: cover; border-radius: 5px;';

                placeholderDiv.appendChild(placeholderImg);
                imagesContainer.appendChild(placeholderDiv);
            }

            // Update additional services
            if (booking.additionals && booking.additionals.length > 0) {
                const additionalNames = booking.additionals.map(item => item.additional_name).join(', ');
                document.getElementById('current-booking-additional').textContent = additionalNames;
            } else {
                document.getElementById('current-booking-additional').textContent = 'Tidak ada';
            }

            // Update package details
            if (booking.packages) {
                document.getElementById('current-booking-package').textContent = booking.packages.package_name || 'N/A';
            } else {
                document.getElementById('current-booking-package').textContent = 'N/A';
            }

            // Update trip dates
            if (booking.booking_date) {
                // Use the booking_date field directly
                const tripDate = new Date(booking.booking_date);

                // Format the date
                const day = tripDate.getDate();
                const month = tripDate.toLocaleString('id-ID', {
                    month: 'long'
                });
                const year = tripDate.getFullYear();

                document.getElementById('current-booking-date').textContent = `${day} ${month} ${year}`;
            } else if (booking.seasons && booking.seasons.start_date && booking.seasons.end_date) {
                // Fallback to seasons if booking_date is not available
                const startDate = new Date(booking.seasons.start_date);
                const endDate = new Date(booking.seasons.end_date);

                const formattedStartDate = startDate.getDate();
                const formattedEndDate = endDate.getDate();
                const month = endDate.toLocaleString('id-ID', {
                    month: 'long'
                });
                const year = endDate.getFullYear();

                document.getElementById('current-booking-date').textContent =
                    `${formattedStartDate} - ${formattedEndDate} ${month} ${year}`;
            } else {
                document.getElementById('current-booking-date').textContent = 'N/A';
            }

            // Update package price
            if (booking.packages && booking.packages.price_adult_low_season) {
                document.getElementById('current-booking-price').textContent =
                    `$${booking.packages.price_adult_low_season}/pax`;
            } else {
                document.getElementById('current-booking-price').textContent = 'N/A';
            }
        }

        function clearCurrentBookingData() {
            // Replace the entire content of the current booking card with the notravel image
            const currentBookingCard = document.querySelector('.col-xl-8 .card-body');
            if (currentBookingCard) {
                currentBookingCard.innerHTML = `
                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <h2><strong>Pemesanan Saat Ini</strong></h2>
                    </div>
                    <div class="d-flex flex-column align-items-center justify-content-center py-4">
                        <img src="{{ asset('assets/images/nodata.png') }}" alt="No Travel" class="img-fluid mb-3" style="max-width: 300px;">
                        <h3 class="text-center">Tidak Ada Pemesanan Aktif</h3>
                    </div>
                `;
            }
        }

        function updateBookingHistory(bookings) {
            const historyContainer = document.getElementById('booking-history-container');
            historyContainer.innerHTML = '';

            if (bookings.length === 0) {
                historyContainer.innerHTML = `
            <div class="text-center py-4">
                <p>Tidak ada riwayat pemesanan</p>
            </div>
        `;
                return;
            }

            bookings.forEach((booking, index) => {
                const bookingItem = document.createElement('div');
                bookingItem.className = index > 0 ? 'mt-4' : '';

                let packageImageUrl = "{{ url('assets/images/bungalow.jpg') }}";
                if (booking.packages && booking.packages.images && booking.packages.images.length > 0) {
                    packageImageUrl = window.backendUrl + '/storage/' + booking.packages.images[0].image_path;
                }

                // Format dates
                let tripDateText = 'N/A';
                if (booking.booking_date) {
                    // Use the booking_date field directly
                    const tripDate = new Date(booking.booking_date);

                    // Format the date
                    const day = tripDate.getDate();
                    const month = tripDate.toLocaleString('id-ID', {
                        month: 'long'
                    });
                    const year = tripDate.getFullYear();

                    tripDateText = `${day} ${month} ${year}`;
                } else if (booking.seasons && booking.seasons.start_date && booking.seasons.end_date) {
                    // Fallback to seasons if booking_date is not available
                    const startDate = new Date(booking.seasons.start_date);
                    const endDate = new Date(booking.seasons.end_date);

                    const formattedStartDate = startDate.getDate();
                    const formattedEndDate = endDate.getDate();
                    const month = endDate.toLocaleString('id-ID', {
                        month: 'long'
                    });
                    const year = endDate.getFullYear();

                    tripDateText = `${formattedStartDate} - ${formattedEndDate} ${month} ${year}`;
                }

                bookingItem.innerHTML = `
            <div class="d-md-flex flex-wrap align-items-center gap-3">
                <!-- Gambar -->
                <div class="col-12 col-md-12" style="max-width: 350px;">
                    <img src="${packageImageUrl}" alt="" class="img-fluid rounded"
                        style="width: 100%; height: 150px; object-fit: cover;">
                </div>

                <!-- Detail Paket -->
                <div class="col-12 col-md-auto flex-grow-1">
                    <p class="mb-0 fw-bold">Nama Package</p>
                    <p class="text-muted">${booking.packages ? booking.packages.package_name : 'N/A'}</p>
                </div>

                <div class="col-12 col-md-auto flex-grow-1">
                    <p class="mb-0 fw-bold">Tanggal Trip</p>
                    <p class="text-muted">${tripDateText}</p>
                </div>

                <div class="col-12 col-md-auto flex-grow-1">
                    <p class="mb-0 fw-bold">Harga Package</p>
                    <p class="text-muted">${booking.packages ? '$' + booking.packages.price_adult_low_season + '/pax' : 'N/A'}</p>
                </div>

                <div class="col-12 col-md-auto flex-grow-1">
                    <p class="mb-0 fw-bold">Status</p>
                    <p class="text-muted">${getStatusText(booking.status)}</p>
                </div>

                <!-- Ikon Mata dipindahkan ke kanan -->
                <div class="ms-auto">
                    <a href="{{ url('admin/bookings/detail') }}/${booking.booking_id}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="#003DA6" class="size-6"
                            style="width: 48px; height: 48px;">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 0s-3 6-9 6-9-6-9-6 3-6 9-6 9 6 9 6Z" />
                        </svg>
                    </a>
                </div>
            </div>
        `;

                historyContainer.appendChild(bookingItem);

                // Add separator if not the last item
                if (index < bookings.length - 1) {
                    const separator = document.createElement('hr');
                    separator.className = 'my-3';
                    historyContainer.appendChild(separator);
                }
            });
        }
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
                    bgClass = "bg-secondary";
                    textColor = "#343a40";
            }
            const span = document.createElement("span");
            span.className = classBadge;
            span.textContent = status;
            return span.outerHTML;
        }
    </script>
@endsection
