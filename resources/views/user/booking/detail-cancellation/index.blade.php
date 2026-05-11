{{-- resources/views/cancellation-policy.blade.php --}}
@extends('layouts.landing') {{-- Ganti sesuai layout-mu --}}

@section('title', 'Cancellation Policy')

@section('content')
<section class="breadcrumb-main pb-20 pt-20" style="background-image: url(assets/images/bungalow.jpg);">
    <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(images/shape8.png);">
    </div>
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center">
                <h1 class="mb-3">Cancellation Policy</h1>
                <nav aria-label="breadcrumb" class="d-block">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Our Cancellation Policy</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="dot-overlay"></div>
</section>
<div class="container py-5">
    <div class="bg-warning-subtle p-4 rounded shadow-lg mb-3">
        <div class="d-flex align-items-center mb-3">
            <i class="fas fa-exclamation-triangle text-warning fs-3 me-2"></i>
            <h2 class="fw-bold mb-0">Cancellation Policy</h2>
        </div>

        <p class="mb-3">
            Our cancellation policy ensures transparency and protects both travelers and service providers. Please read carefully:
        </p>

        <ul class="ps-3">
            <li class="mb-2">
                Free cancellation is available up to <strong>7 days</strong> before the trip start date. A full refund will be issued for cancellations made within this period, with no additional fees or penalties. However, please note that the refund process may take up to 14 business days, depending on your payment method and bank policy.
            </li>
            <li class="mb-2">
                If you cancel less than <strong>7 days</strong> before the trip, the total amount paid will be considered non-refundable, and no reimbursement will be issued. This policy applies regardless of the reason for cancellation, including personal emergencies, changes in personal schedules, or inability to travel.
            </li>
            <li class="mb-2">
                In the event of <strong>Force Majeure</strong> (including but not limited to natural disasters, extreme weather conditions, government restrictions, terrorist attacks, pandemics, or other events beyond our reasonable control), the trip itinerary, accommodation, or services may be modified, postponed, or canceled at short notice. These changes may be made without prior notice for the safety and well-being of all participants.
            </li>
            <li class="mb-2">
                Should the itinerary change due to unforeseen circumstances, we will make every reasonable effort to arrange comparable alternative services or accommodations. However, participants acknowledge and agree that any additional expenses arising from such changes, including transportation, accommodation upgrades, or other incidental costs, will be the sole responsibility of the participant.
            </li>
            <li class="mb-2">
                We strongly advise all participants to purchase comprehensive travel insurance prior to the trip. The insurance should cover medical emergencies, trip cancellations, delays, loss of luggage, and any other unexpected incidents that may occur before or during the trip. By proceeding with the booking, participants acknowledge that the organizer will not be held liable for any personal losses or damages not covered by such insurance.
            </li>
            <li class="mb-2">
                By confirming your booking, you acknowledge that you have read, understood, and agreed to all terms and conditions stated above, and that you accept full responsibility for complying with them throughout the duration of the trip.
            </li>
        </ul>
        
        <p class="mt-4">
            For further clarification or special concerns, feel free to <a href="#footer">Contact Us</a>.
        </p>
        <div class="col-lg-12">
            <div class="text-center">
                <a href="/booking" class="nir-btn"><i class="fa fa-long-arrow-alt-left"></i>  GO BACK TO BOOKING</a>
            </div>
        </div>
    </div>
</div>
@endsection
