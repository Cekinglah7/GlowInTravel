@extends('admin.layouts.layouts')

@section('content')
    <x-breadcrumb pageTitle="Kalender" pageSubtitle="Kalender Pemesanan" />
    <!-- Page Content Starts -->
    <div class="row" style="font-size: medium">
        <!-- Main Content Container -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Calendar Area - Take 9 columns on large screens -->
                        <div class="col-lg-8">
                            <div id="calendar"></div>
                        </div>

                        <!-- Package Detail Sidebar - Take 3 columns on large screens -->
                        <div class="col-lg-4" id="packageDetailSidebar">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-end align-items-center mb-4">
                                        <button type="button" class="btn-close" id="closeSidebar"></button>
                                    </div>

                                    <div id="packageDetails">
                                        <div class="mb-3">
                                            <h3 style="font-weight: 800;" class="mb-2">Detail Traveler</h3>
                                        </div>
                                        <div class="card p-3 mb-3">
                                            <div class="d-flex align-items-center">
                                                <!-- Traveler Photo -->
                                                <div class="rounded-circle overflow-hidden me-3"
                                                    style="width: 50px; height: 50px;">
                                                    <img id="traveler-photo"
                                                        style="width: 100%; height: 100%; object-fit: cover;"
                                                        alt="Traveler Photo">
                                                </div>
                                                <!-- Traveler Name -->
                                                <div>
                                                    <h2 class="mb-1" id="traveler-name" style="font-weight: 800;"></h2>
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <p class="mb-1"><strong class="text-muted">Email:</strong> <span
                                                        id="traveler-email"></span></p>
                                                <p class="mb-1"><strong class="text-muted">Passport:</strong> <span
                                                        id="traveler-passport"></span></p>
                                                <p class="mb-1"><strong class="text-muted">No. Telp:</strong> <span
                                                        id="traveler-phone"></span></p>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <h3 style="font-weight: 800;" class="mb-2">Detail Pemesanan</h3>
                                        </div>
                                        <div class="card p-3 mb-3">
                                            <h4 style="font-weight: 800" class="mb-2 text-primary" id="packageTitle"></h4>

                                            <div>
                                                <p class="mb-1"><strong class="text-muted">Rute:</strong> <span
                                                        id="packageRoute"></span></p>
                                                <p class="mb-1"><strong class="text-muted">Durasi Trip:</strong> <span
                                                        id="packageDuration"></span></p>
                                                <p class="mb-1"><strong class="text-muted">Tanggal Trip:</strong> <span
                                                        id="packageDate"></span></p>
                                                <p class="mb-1"><strong class="text-muted">Total Traveller:</strong> <span
                                                        id="packageTravelers"></span></p>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 mt-2 me-4 ms-auto">
                                                <strong class="text-muted">Status:</strong>
                                                <span id="current-booking-status" class="status-badge">Loading...</span>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <h3 style="font-weight: 800" class="mb-2">Titik Kumpul</h3>
                                            <div class="card p-3 mb-3">
                                                <div class="mb-2 pickup-container">
                                                    <p class="text-muted mb-1">Lokasi Penjemputan</p>
                                                </div>
                                                <div class="drop-container">
                                                    <p class="text-muted mb-1">Lokasi Pengantaran</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Empty state when no event is selected -->
                                    <div id="emptyState" class="text-center py-5">
                                        <div class="mb-3">
                                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none"
                                                stroke="#aaa" stroke-width="2">
                                                <rect x="3" y="4" width="18" height="18" rx="2"
                                                    ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6">
                                                </line>
                                                <line x1="8" y1="2" x2="8" y2="6">
                                                </line>
                                                <line x1="3" y1="10" x2="21" y2="10">
                                                </line>
                                            </svg>
                                        </div>
                                        <h4 class="text-muted" style="font-weight: 800">Tidak ada Jadwal yang dipilih</h4>
                                        <p class="text-muted">Silahkan klik event pada tanggal untuk melihat detail</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Content Ends -->

    <style>
        /* Avatar Circle for Participants */
        .avatar-circle {
            width: 36px;
            height: 36px;
            background-color: #E15923;
            color: white;
            text-align: center;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .initials {
            font-size: 14px;
            font-weight: bold;
        }

        /* FullCalendar Customization */
        .fc-toolbar-title {
            font-size: 1.5rem !important;
            font-weight: bold;
        }

        .fc-button-primary {
            background-color: #fff !important;
            color: #E15923 !important;
            border-color: #E15923 !important;
        }

        .fc-button-primary:hover {
            background-color: #E15923 !important;
            color: #fff !important;
        }

        .fc-button-primary.fc-button-active {
            background-color: #E15923 !important;
            color: #fff !important;
        }

        .fc-daygrid-day-number {
            font-weight: bold;
        }

        .fc-daygrid-day-frame {
            border: 0px solid black;
            /* Add thicker border */
        }

        .fc-col-header-cell {
            background-color: #E15923 !important;
            color: white !important;
        }

        /* Removed default event color styling to allow for custom colors */
        .fc-event {
            cursor: pointer;
            border-radius: 14px !important;
            /* Make event bars rounded */
        }

        .fc-h-event .fc-event-title {
            font-weight: normal;
            padding: 2px;
        }

        /* Highlight today */
        .fc-day-today {
            background-color: rgba(225, 89, 35, 0.1) !important;
        }

        .fc .fc-col-header-cell-cushion {
            color: white !important;
        }

        /* Event dot coloring for different package types in month view */
        .fc-daygrid-event-dot {
            border-color: inherit;
        }

        /* Make the calendar responsive */
        @media (max-width: 768px) {
            .fc-toolbar.fc-header-toolbar {
                flex-direction: column;
            }

            .fc-toolbar-chunk {
                margin-bottom: 10px;
            }
        }

        .fc-button.fc-today-button {
            text-transform: capitalize !important;
            /* jadi "Today" bukan "today" */
            font-size: 1rem !important;
            /* sesuaikan agar seukuran prev/next */
            padding: 0.31rem 0.75rem !important;
            /* biar nggak keliatan kecil */
        }
    </style>

    <!-- Add FullCalendar CSS and JS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

    <!-- Calendar JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const packageDetails = document.getElementById('packageDetails');
            const emptyState = document.getElementById('emptyState');
            const closeSidebar = document.getElementById('closeSidebar');

            // Define event colors
            const eventColors = [
                '#E15923', // Oranye primer
                '#003DA6', // Biru sekunder
                '#FFA666', // Oranye muda
                '#507BC9', // Biru muda
                '#B33D0E', // Oranye tua
                '#002670', // Biru tua
                '#FFD1AD', // Oranye sangat muda
                '#A7BCEB', // Biru sangat muda
                '#792908', // Coklat kemerahan
                '#001A4D' // Biru sangat tua
            ];

            // Initialize FullCalendar
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 'auto',
                initialDate: new Date(),
                headerToolbar: {
                    left: 'prev',
                    center: 'title',
                    right: 'next today'
                },
                locale: 'id',
                weekNumbers: false,
                dayMaxEventRows: 10, // Limit to 10 events per date
                eventClick: function(info) {
                    fetchTravelerData(info.event.extendedProps.travelerId);
                    showEventDetails(info.event);
                },
                eventContent: function(arg) {
                    // Replace default time with traveler name
                    const travelerName = arg.event.extendedProps.travelerName || 'Loading...';
                    return {
                        html: `<b>${travelerName}</b> - ${arg.event.title}`
                    };
                },
                firstDay: 0,
                nowIndicator: true,
            });

            // Fetch data from API
            async function fetchData() {
                try {
                    const response = await fetch("{{ config('app.backendUrl') }}/api/bookings", {
                        method: 'GET',
                        headers: {
                            'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                            'Accept': 'application/json',
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }


                    const result = await response.json();
                    const bookings = result.data;

                    // Update booking status for the first booking (or adjust logic as needed)
                    if (bookings.length > 0) {
                        const statusElement = document.getElementById('current-booking-status');
                        statusElement.innerHTML = getStatusText(bookings[0].status || 'N/A'); // Correctly access the first booking's status
                    }

                    // Fetch traveler data for each booking
                    const events = await Promise.all(bookings.map(async (booking, index) => {
                        const startDate = new Date(booking.booking_date);

                        // Extract the number of days from trip_duration
                        let tripDurationDays = 0;
                        if (booking.packages?.trip_duration) {
                            const match = booking.packages.trip_duration.match(
                            /^\d+/); // Match the first number
                            if (match) {
                                tripDurationDays = parseInt(match[0], 10); // Convert to integer
                            }
                        }

                        // Calculate the end date by adding tripDurationDays to the start date
                        const endDate = new Date(startDate);
                        endDate.setDate(startDate.getDate() + tripDurationDays);

                        // Fetch traveler data
                        let travelerName = 'Tidak ada nama';
                        try {
                            const travelerResponse = await fetch(
                                "{{ config('app.backendUrl') }}/api/users/" + booking
                                .user_id, {
                                    method: 'GET',
                                    headers: {
                                        'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                                        'Accept': 'application/json',
                                    }
                                });

                            if (travelerResponse.ok) {
                                const travelerData = await travelerResponse.json();
                                if (travelerData.success) {
                                    travelerName = travelerData.data.name || 'Tidak ada nama';
                                }
                            }
                        } catch (error) {
                            console.error('Error fetching traveler data:', error);
                        }

                        return {
                            id: booking.booking_id,
                            title: booking.packages.package_name || 'Tidak ada nama paket',
                            start: startDate,
                            end: endDate,
                            backgroundColor: eventColors[index % eventColors.length],
                            borderColor: eventColors[index % eventColors.length],
                            textColor: '#FFFFFF',
                            extendedProps: {
                                travelerId: booking.user_id,
                                travelerName: travelerName,
                                route: booking.packages?.itineraries?.[0]
                                    ? `${booking.packages.itineraries[0].itinerary_name || 'Tidak ada nama'} - ${booking.packages.itineraries[0].itinerary_description || 'Tidak ada deskripsi'}`
                                    : 'Tidak ada rute', // Use only the first itinerary
                                duration: booking.packages?.trip_duration || 'Durasi tidak tersedia',
                                travelers: booking.total_adults + booking.total_children,
                                maxTravelers: booking.packages?.packageprices?.[0]?.max_pax || 'Tidak ada data',
                                itineraries: booking.packages?.itineraries || [], // Pass itineraries to extendedProps
                                status: booking.status || 'N/A'
                            }
                        };
                    }));

                    // Add events to calendar
                    calendar.addEventSource(events);
                } catch (error) {
                    console.error('Error fetching data:', error);
                }
            }

            // Fetch traveler data
            function fetchTravelerData(travelerId) {
                window.backendUrl = "{{ config('app.backendUrl') }}";
                fetch(window.backendUrl + '/api/users/' + travelerId, {
                        method: 'GET',
                        headers: {
                            'Authorization': `Bearer ${sessionStorage.getItem('token')}`,
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const traveler = data.data;

                            // Update traveler details in the sidebar
                            document.getElementById('traveler-name').textContent = traveler.name || 'N/A';
                            document.getElementById('traveler-phone').textContent = traveler.phone_number ||
                                'N/A';
                            document.getElementById('traveler-email').textContent = traveler.email || 'N/A';
                            document.getElementById('traveler-passport').textContent = traveler.passport || '-';

                            const photo = traveler.photo_profile;
                            document.getElementById('traveler-photo').src = photo ?
                                (photo.startsWith('http') ? photo : `${window.backendUrl}/storage/${photo}`) :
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

            // Function to show event details in the sidebar
            function showEventDetails(event) {
                const eventData = event.extendedProps;

                // Update Traveler Details
                document.getElementById('traveler-name').innerText = eventData.travelerName || 'N/A';
                document.getElementById('traveler-email').innerText = eventData.travelerEmail || 'N/A';
                document.getElementById('traveler-passport').innerText = eventData.travelerPassport || 'N/A';
                document.getElementById('traveler-phone').innerText = eventData.travelerPhone || 'N/A';
                document.getElementById('traveler-photo').src = eventData.travelerPhoto ||
                    "{{ asset('assets/images/user-default.png') }}";

                // Update Package Details
                document.getElementById('packageTitle').innerText = event.title;
                document.getElementById('packageRoute').innerText = eventData.route || 'Tidak ada rute'; // Update route display
                document.getElementById('packageDuration').innerText = eventData.duration || '';
                document.getElementById('packageDate').innerText =
                    `${event.start.toLocaleDateString()} - ${event.end.toLocaleDateString()}`;
                document.getElementById('packageTravelers').innerText = `${eventData.travelers || 0}`;
                document.getElementById('current-booking-status').innerHTML = getStatusText(eventData.status || 'N/A');

                // Display pickup and drop locations for the first itinerary
                const pickupContainer = document.querySelector('#packageDetails .pickup-container');
                const dropContainer = document.querySelector('#packageDetails .drop-container');

                // Clear existing content but keep headers
                pickupContainer.innerHTML = '<p class="text-muted mb-1">Lokasi Penjemputan</p>';
                dropContainer.innerHTML = '<p class="text-muted mb-1">Lokasi Pengantaran</p>';

                if (eventData.itineraries && eventData.itineraries.length > 0) {
                    const firstItinerary = eventData.itineraries[0];

                    // Add pickup location
                    const pickupElement = document.createElement('p');
                    pickupElement.className = 'mb-0';
                    pickupElement.textContent = firstItinerary.pickup_location || 'Tidak ada lokasi penjemputan';
                    pickupElement.setAttribute('data-id', firstItinerary.id || 'N/A');
                    pickupContainer.appendChild(pickupElement);

                    // Add drop location
                    const dropElement = document.createElement('p');
                    dropElement.className = 'mb-0';
                    dropElement.textContent = firstItinerary.drop_location || 'Tidak ada lokasi pengantaran';
                    dropElement.setAttribute('data-id', firstItinerary.id || 'N/A');
                    dropContainer.appendChild(dropElement);
                } else {
                    // Default message if no itineraries are available
                    const noPickupElement = document.createElement('p');
                    noPickupElement.className = 'mb-0';
                    noPickupElement.textContent = 'Tidak ada lokasi penjemputan';
                    pickupContainer.appendChild(noPickupElement);

                    const noDropElement = document.createElement('p');
                    noDropElement.className = 'mb-0';
                    noDropElement.textContent = 'Tidak ada lokasi pengantaran';
                    dropContainer.appendChild(noDropElement);
                }

                packageDetails.style.display = 'block';
                emptyState.style.display = 'none';
            }

            // Function to hide event details
            function hideEventDetails() {
                packageDetails.style.display = 'none';
                emptyState.style.display = 'block';
            }

            // Close sidebar button
            closeSidebar.addEventListener('click', hideEventDetails);

            // Initialize sidebar state
            hideEventDetails();

            // Call fetchData and render calendar
            fetchData();
            calendar.render();
        });
    </script>
@endsection
