@extends('layouts.landing')
@section('content')
<!-- BreadCrumb Starts -->  
<section class="breadcrumb-main pb-20 pt-14" style="background-image: url({{ asset('assets/images/bungalow.jpg') }});">
    <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url({{ asset('images/shape8.png') }});"></div>
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content">
                @if(Request::is('account'))
                    <h1 class="mb-3">Personal Info</h1>
                @elseif(Request::is('security'))
                    <h1 class="mb-3">User Security</h1>
                @elseif(Request::is('mybookings'))
                    <h1 class="mb-3">User Booking</h1>
                @elseif(Request::is('payments'))
                    <h1 class="mb-3">User Payment</h1>
                @endif
                <nav aria-label="breadcrumb" class="d-block">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Account</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Personal Info</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="dot-overlay"></div>
</section>
<!-- BreadCrumb Ends --> 

<section>
    <div class="container align-items-center position-relative" style="margin-top: -190px;" > 
        <div class="row">
            <!-- Sidebar Menu -->
            <div class="col-md-3">
                <div class="sidebar p-3 bg-white rounded shadow-lg">
                    <div class="text-center mb-4">
                        <div style="background-color: white; padding: 1px; border-radius: 50%; width: 110px; height: 110px; display: flex; align-items: center; justify-content: center; margin: 0 auto;" class="border shadow-lg">
                            <img src="{{ asset('assets/images/bungalow.jpg') }}" alt="User Avatar" class="rounded-circle" width="100" height="100">
                        </div>
                        <h5 class="mt-2" id="name">Loading...</h5>
                        <p class="text-muted" id="email">Loading...</p>
                    </div>
                    <div class="mb-5">
                        <span style="font-size: 0.75rem;">Account</span>
                        <ul class="nav flex-column">
                            <li class="nav-item {{ Request::is('account') ? 'active' : '' }}">
                                <a class="nav-link align-middle" href="{{url('/account')}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5" stroke="currentColor" class="size-6 align-middle" width="25" height="25">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    Personal Info
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{url('/security')}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6" width="25" height="25">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                      </svg>
                                      
                                    Security
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <ul class="nav flex-column">
                            <span style="font-size: 0.75rem;">Account</span>
                            <li class="nav-item">
                                <a class="nav-link" href="{{url('/mybookings')}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6" width="25" height="25">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                                      </svg>
                                    My Bookings
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#payments">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6" width="25" height="25">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                                      </svg>
                                    Payments
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
           @yield('account-content') 
        </div>
    </div>
</section>

<script>
   document.addEventListener('DOMContentLoaded', function() {
       window.backendUrl = "{{ config('app.backendUrl') }}";
       const userId = sessionStorage.getItem('user_id');

       fetch(`${window.backendUrl}/api/users/${userId}`, {
           method: 'GET',
           headers: {
               'Authorization': 'Bearer ' + sessionStorage.getItem('token'),
               'Accept': 'application/json',
           }
       })
       .then(response => {
           if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
           }
           return response.json();
       })
       .then(result => {
        if (result.success) {
            const userData = result.data;

            document.querySelector('#name').textContent = userData.name;
            document.querySelector('#email').textContent = userData.email;
        }
       })
   }) 
</script>
@endsection
