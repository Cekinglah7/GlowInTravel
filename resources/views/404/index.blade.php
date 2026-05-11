@extends('layouts.landing')
@section('content')
<!-- error section starts -->
<section class="error overflow-hidden pb-10">
    <div class="container">

        <div class="error-content text-center">
            <h2 class="mb-2">Oops! Page not found</h2>
            <img src="images/404-1.svg" alt="" class="mb-4 w-75 mx-auto">
            <h3 class="m-0">we are sorry, but the page you requested was not found</h3>
            <div class="error-btn mt-4">
                <a href="/" class="nir-btn me-2">GO TO HOMEPAGE</a>
                <a href="#footer" class="nir-btn">GO TO CONTACT PAGE</a>
            </div>
        </div>
    </div>
</section>
<!-- error section Ends -->
@endsection