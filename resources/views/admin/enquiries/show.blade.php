@extends('admin.layouts.layouts')

@section('content')
    {{-- Breadcrumb with dynamic subtitle --}}
    <x-breadcrumb pageTitle="Enquiries" pageSubtitle="Detail Enquiries" />

    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card border-2 rounded">
                <div class="card-body p-0">
                    <div class="enquiry-detail-container">
                        {{-- Enquiry header with user info --}}
                        <div class="enquiry-header p-4" style="border-bottom: 1px solid #e0e0e0;">
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-3">
                                    <div class="rounded-circle overflow-hidden d-flex align-items-center justify-content-center border border-secondary"
                                        style="width: 60px; height: 60px;">
                                        <img id="userImage" src="{{ asset('assets/images/user-default.png') }}"
                                            alt="User Image" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                </div>
                                <div class="user-info">
                                    <h4 style="font-weight: bold" id="sender_name" class="mb-1">Loading...</h4>
                                    <p id="enquiry_date" class="text-muted mb-0">Loading...</p>
                                </div>
                            </div>
                        </div>

                        {{-- Enquiry content --}}
                        <div class="enquiry-content p-4">
                            <div class="mb-4">
                                <h3 id="enquiry_subject" class="theme1 mb-2">Loading...</h3>
                                <div class="d-flex justify-content-between">
                                    <div class="mb-3">
                                        <strong>From:</strong> <span id="enquiry_from">Loading...</span>
                                    </div>
                                    <div class="text-muted" id="enquiry_time">Loading...</div>
                                </div>
                            </div>
                            <hr>
                            <div class="mt-3 mb-3">
                                <div id="enquiry_body" class="enquiry-body">
                                    Loading...
                                </div>
                            </div>
                            <div class="text-end mt-2">
                                <button type="button" class="btn btn-success me-2" id="viewEmailButton">
                                    <strong>Balas</strong>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end">
        <button type="button" class="btn btn-secondary" id="backButton">
            <strong>Kembali</strong>
        </button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const segments = window.location.pathname.split('/').filter(s => s);
            const enquiryId = segments.pop();

            // Set up the backend URL - adjust as needed
            const backendUrl = "{{ config('app.backendUrl') }}" || "";

            // Fetch enquiry details
            fetch(`${backendUrl}/api/enquiries/${enquiryId}`, {
                    headers: {
                        'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.ok ? res.json() : Promise.reject(res))
                .then(resp => {
                    if (resp.success && resp.data) {
                        const enquiry = resp.data;

                        // Parse the email to extract name if possible
                        let senderName = enquiry.from;
                        if (enquiry.from && enquiry.from.includes('@')) {
                            senderName = enquiry.from.split('@')[0];
                            // Capitalize and format name
                            senderName = senderName
                                .split(/[._-]/)
                                .map(part => part.charAt(0).toUpperCase() + part.slice(1))
                                .join(' ');
                        }

                        // Update user image
                        const userImage = document.getElementById('userImage');
                        const photo = enquiry.user?.photo_profile;
                        userImage.src = photo ?
                            (photo.startsWith('http') ? photo : `${backendUrl}/storage/${photo}`) :
                            "{{ asset('assets/images/user-default.png') }}";

                        // Format date for display
                        const receivedDate = new Date(enquiry.received_at);
                        const formattedDate = receivedDate.toLocaleDateString('id-ID', {
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        });

                        // Format time
                        const formattedTime = receivedDate.toLocaleTimeString('id-ID', {
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: false
                        }) + ' WIB';

                        // Set content to elements
                        document.getElementById('sender_name').textContent = senderName;
                        // document.getElementById('sender_name_bottom').textContent = senderName;
                        document.getElementById('enquiry_date').textContent = formattedDate;
                        document.getElementById('enquiry_subject').textContent = enquiry.subject ||
                            '[No Subject]';
                        document.getElementById('enquiry_from').textContent = enquiry.from || '-';
                        document.getElementById('enquiry_time').textContent = formattedTime;
                        document.getElementById('enquiry_body').textContent = enquiry.body;

                        // Add functionality to the view email button
                        const viewEmailButton = document.getElementById('viewEmailButton');
                        viewEmailButton.addEventListener('click', () => {
                            const gmailSearchUrl =
                                `https://mail.google.com/mail/u/0/#search/from:${encodeURIComponent(enquiry.from)}`;
                            window.open(gmailSearchUrl, '_blank');
                        });
                    }
                })
                .catch(err => {
                    console.error('Error loading enquiry:', err);
                    Swal.fire({
                        title: 'Error',
                        text: 'Failed to load enquiry data.',
                        icon: 'error'
                    });
                });

            // Function to format message body with proper line breaks
            function formatMessageBody(body) {
                if (!body) return '[No content]';

                // Replace newlines with <br> tags for HTML display
                return body.replace(/\n/g, '<br>');
            }

            // Back button functionality
            document.getElementById('backButton').addEventListener('click', () => {
                window.history.back();
            });
        });
    </script>

    <style>
        .enquiry-body {
            font-size: 1rem;
            line-height: 1.6;
        }
    </style>
@endsection
