@extends('layouts.account.index')
@section('account-content')
<div class="col-md-9">
    <div id="personal-info" class="p-4 bg-white rounded shadow-lg">
        <h3 class="mb-4">My Bookings</h3>
        <div class="border border-2 rounded">
            <nav class="nav nav-pills nav-fill">
            <a class="nav-link" href="#" id="upcoming-tab" onclick="showContent('upcoming')">Upcoming Bookings</a>
            <a class="nav-link" href="#" id="canceled-tab" onclick="showContent('canceled')">Canceled Bookings</a>
            <a class="nav-link" href="#" id="completed-tab" onclick="showContent('completed')">Completed Bookings</a>
            </nav>
        </div>
        <p class="pt-2" id="booking-title" style="color: black">Upcoming Bookings</p>
        <div id="booking-content">
            <!-- Content for the selected tab will go here -->
        </div>

        <div id="booking-cards" class="row mt-4">
            <!-- Example Booking Card -->
            <div class="border border-2 rounded mb-2">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="position-relative rounded-circle border border-primary p-1 shadow-lg me-3" style="width: 50px; height: 50px;">
                            <div class="position-relative rounded-circle" style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; background-color: rgba(255, 165, 0, 0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="#E15923" class="size-6" style="width: 100%; height: 100%; opacity: 1;">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 0 1-1.161.886l-.143.048a1.107 1.107 0 0 0-.57 1.664c.369.555.169 1.307-.427 1.605L9 13.125l.423 1.059a.956.956 0 0 1-1.652.928l-.679-.906a1.125 1.125 0 0 0-1.906.172L4.5 15.75l-.612.153M12.75 3.031a9 9 0 0 0-8.862 12.872M12.75 3.031a9 9 0 0 1 6.69 14.036m0 0-.177-.529A2.25 2.25 0 0 0 17.128 15H16.5l-.324-.324a1.453 1.453 0 0 0-2.328.377l-.036.073a1.586 1.586 0 0 1-.982.816l-.99.282c-.55.157-.894.702-.8 1.267l.073.438c.08.474.49.821.97.821.846 0 1.598.542 1.865 1.345l.215.643m5.276-3.67a9.012 9.012 0 0 1-5.276 3.67m0 0a9 9 0 0 1-10.275-4.835M15.75 9c0 .896-.393 1.7-1.016 2.25" />
                                </svg>
                            </div>
                        </div>
                        
                        <div>
                            <p style="color: black">Mount Bromo & Ijen & Madakaripura Waterfall Tour (4D/3N) – VIP Package</p>
                            <p class="card-text" style="color: black;">23 - 26 Desember 2025.</p>    
                        </div>
                        <div class="ms-auto">
                            <a href="#" class="btn btn-primary" style="background-color: white; color: #E15923; border-color: #E15923;">View Details</a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <p style="color: black; opacity: 0.7;">Pickup address</p>
                            <p style="color: black">3890 Poplar Dr.</p>
                        </div>
                        <div class="col-md-4">
                            <p style="color: black; opacity: 0.7;">Drop address</p>
                            <p style="color: black">3605 Parker Rd.</p>
                        </div>
                        <div class="col-md-4">
                            <p style="color: black; opacity: 0.7;">Total Price</p>
                            <p style="color: black">$5000</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border border-2 rounded mb-2">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="position-relative rounded-circle border border-primary p-1 shadow-lg me-3" style="width: 50px; height: 50px;">
                            <div class="position-relative rounded-circle" style="width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; background-color: rgba(255, 165, 0, 0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="#E15923" class="size-6" style="width: 100%; height: 100%; opacity: 1;">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 0 1-1.161.886l-.143.048a1.107 1.107 0 0 0-.57 1.664c.369.555.169 1.307-.427 1.605L9 13.125l.423 1.059a.956.956 0 0 1-1.652.928l-.679-.906a1.125 1.125 0 0 0-1.906.172L4.5 15.75l-.612.153M12.75 3.031a9 9 0 0 0-8.862 12.872M12.75 3.031a9 9 0 0 1 6.69 14.036m0 0-.177-.529A2.25 2.25 0 0 0 17.128 15H16.5l-.324-.324a1.453 1.453 0 0 0-2.328.377l-.036.073a1.586 1.586 0 0 1-.982.816l-.99.282c-.55.157-.894.702-.8 1.267l.073.438c.08.474.49.821.97.821.846 0 1.598.542 1.865 1.345l.215.643m5.276-3.67a9.012 9.012 0 0 1-5.276 3.67m0 0a9 9 0 0 1-10.275-4.835M15.75 9c0 .896-.393 1.7-1.016 2.25" />
                                </svg>
                            </div>
                        </div>
                        
                        <div>
                            <p style="color: black">Mount Bromo & Ijen & Madakaripura Waterfall Tour (4D/3N) – VIP Package</p>
                            <p class="card-text" style="color: black;">23 - 26 Desember 2025.</p>    
                        </div>
                        <div class="ms-auto">
                            <a href="#" class="btn btn-primary" style="background-color: white; color: #E15923; border-color: #E15923;">View Details</a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <p style="color: black; opacity: 0.7;">Pickup address</p>
                            <p style="color: black">3890 Poplar Dr.</p>
                        </div>
                        <div class="col-md-4">
                            <p style="color: black; opacity: 0.7;">Drop address</p>
                            <p style="color: black">3605 Parker Rd.</p>
                        </div>
                        <div class="col-md-4">
                            <p style="color: black; opacity: 0.7;">Total Price</p>
                            <p style="color: black">$5000</p>
                        </div>
                    </div>
                </div>
            </div>

            
            <!-- Add more booking cards as needed -->
        </div>

        <script>
            function showContent(type) {
            const titleMap = {
                'upcoming': 'Upcoming Bookings',
                'canceled': 'Canceled Bookings',
                'completed': 'Completed Bookings'
            };
            document.getElementById('booking-title').innerText = titleMap[type];
            // You can add more logic here to update the content based on the selected tab
            }

            // Set default tab to 'upcoming'
            document.addEventListener('DOMContentLoaded', function() {
            showContent('upcoming');
            });
        </script>
    </div>
</div>
@endsection

