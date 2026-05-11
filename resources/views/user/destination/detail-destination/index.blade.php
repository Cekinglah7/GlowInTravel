@extends('layouts.landing')

@section('content')
    <!-- BreadCrumb Starts -->
    <section class="breadcrumb-main pb-20 pt-20" style="background-image: url(assets/images/bungalow.jpg);">
        <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(images/shape8.png);">
        </div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Bromo</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Destination Detail</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="dot-overlay"></div>
    </section>
    <!-- BreadCrumb Ends -->

    <!-- top Destination starts -->
    <section class="trending pt-6 pb-10 bg-lgrey">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="single-content">
                        <div id="highlight" class="mb-4">
                            <div class="single-full-title border-b mb-2 pb-2">
                                <div class="single-title">
                                    <h2 class="mb-1">Bromo</h2>
                                    <div class="rating-main d-flex align-items-center">
                                        <p class="mb-0 me-2"><i class="icon-location-pin"></i> Malang, Jawa Timur</p>
                                        <div class="rating me-2">
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                        </div>
                                        <span>(1,186 Reviews)</span>
                                    </div>
                                </div>
                            </div>

                            <div class="description-images mb-4 overflow-hidden d-flex justify-content-center">
                                <div class="thumbnail-images col-8 position-relative">
                                    <div class="slider-store rounded overflow-hidden d-flex">
                                        <!-- Tambahkan flex untuk layout lebih baik -->
                                        <div><img src="assets/images/mountbromo.jpg" alt="1"></div>
                                        <div><img src="assets/images/bungalow.jpg" alt="1"></div>
                                        <div><img src="assets/images/balibeach.png" alt="1"></div>
                                        <div><img src="assets/images/tumpaksewu.jpg" alt="1"></div>
                                        <div><img src="assets/images/bungalow.jpg" alt="1"></div>
                                        <div><img src="assets/images/bungalow.jpg" alt="1"></div>
                                    </div>
                                    <div class="slider-thumbs d-flex mt-2"> <!-- Tambahkan margin-top -->
                                        <div><img src="assets/images/mountbromo.jpg" alt="1"></div>
                                        <div><img src="assets/images/bungalow.jpg" alt="1"></div>
                                        <div><img src="assets/images/balibeach.png" alt="1"></div>
                                        <div><img src="assets/images/tumpaksewu.jpg" alt="1"></div>
                                        <div><img src="assets/images/bungalow.jpg" alt="1"></div>
                                        <div><img src="assets/images/bungalow.jpg" alt="1"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="description mb-2">
                                <h4>Description</h4>
                                <p>Lorem ipsum, or lipsum as it is sometimes known, is dummy text used in laying out print,
                                    graphic or web designs. The passage is attributed to an unknown typesetter in the 15th
                                    century who is thought to have scrambled parts of Cicero's De Finibus Bonorum et Malorum
                                    for use in a type specimen book.Lorem ipsum, or lipsum as it is sometimes known, is
                                    dummy text used in laying out print, graphic or web designs.</p>
                                <p class="mb-0">The passage is attributed to an unknown typesetter in the 15th century who
                                    is thought to have scrambled parts of Cicero's De Finibus Bonorum et Malorum for use in
                                    a type specimen book.</p>
                            </div>
                        </div>


                        <div id="single-map" class="single-map mb-4">
                            <h4>Map</h4>
                            <div class="map rounded overflow-hidden">
                                <div style="width: 100%">
                                    <iframe class=" rounded overflow-hidden" height="400"
                                        src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=+(mangal%20bazar)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
                                </div>
                            </div>
                        </div>
                        <div class="description mb-2">
                            <h4 class="mb-2">Packages</h4>
                            <div class="row">
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <a href="{{ url('/package-detail') }}">
                                        <div class="trend-item rounded box-shadow">
                                            <div class="trend-image position-relative">
                                                <img src="images/trending/trending2.jpg" alt="image" class="">
                                                <div class="color-overlay"></div>
                                            </div>
                                            <div class="trend-content p-4 pt-5 position-relative">
                                                <div class="trend-meta bg-theme white px-3 py-2 rounded">
                                                    <div class="entry-author">
                                                        <i class="icon-calendar"></i>
                                                        <span class="fw-bold"> 9 Days Tours</span>
                                                    </div>
                                                </div>
                                                <h5 class="theme mb-1"><i class="flaticon-location-pin"></i> Croatia</h5>
                                                <h3 class="mb-1"><a href="{{ url('/package-detail') }}">Piazza
                                                        Castello</a></h3>
                                                <div class="rating-main d-flex align-items-center pb-2">
                                                    <div class="rating">
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                    </div>
                                                    <span class="ms-2">(12)</span>
                                                </div>
                                                <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in
                                                    voluptate velit
                                                    esse cillum</p>
                                                <div class="entry-meta">
                                                    <div class="entry-author d-flex align-items-center">
                                                        <p class="mb-0"><span class="theme fw-bold fs-5"> $170.00</span>
                                                            | Per person</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-lg-4 col-md-6 mb-4">
                                    <a href="{{ url('/package-detail') }}">
                                        <div class="trend-item box-shadow rounded">
                                            <div class="trend-image position-relative">
                                                <img src="images/trending/trending3.jpg" alt="image">
                                                <div class="color-overlay"></div>
                                            </div>
                                            <div class="trend-content p-4 pt-5 position-relative">
                                                <div class="trend-meta bg-theme white px-3 py-2 rounded">
                                                    <div class="entry-author">
                                                        <i class="icon-calendar"></i>
                                                        <span class="fw-bold"> 9 Days Tours</span>
                                                    </div>
                                                </div>
                                                <h5 class="theme mb-1"><i class="flaticon-location-pin"></i> Greece</h5>
                                                <h3 class="mb-1"><a href="{{ url('/package-detail') }}">Santorini,
                                                        Oia</a></h3>
                                                <div class="rating-main d-flex align-items-center pb-2">
                                                    <div class="rating">
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                    </div>
                                                    <span class="ms-2">(38)</span>
                                                </div>
                                                <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in
                                                    voluptate velit
                                                    esse cillum</p>
                                                <div class="entry-meta">
                                                    <div class="entry-author d-flex align-items-center">
                                                        <p class="mb-0"><span class="theme fw-bold fs-5"> $180.00</span>
                                                            | Per person</p>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-lg-4 col-md-6 mb-4">
                                    <a href="{{ url('/package-detail') }}">
                                        <div class="trend-item box-shadow rounded">
                                            <div class="trend-image position-relative">
                                                <img src="images/trending/trending4.jpg" alt="image">
                                                <div class="color-overlay"></div>
                                            </div>
                                            <div class="trend-content p-4 pt-5 position-relative">
                                                <div class="trend-meta bg-theme white px-3 py-2 rounded">
                                                    <div class="entry-author">
                                                        <i class="icon-calendar"></i>
                                                        <span class="fw-bold"> 9 Days Tours</span>
                                                    </div>
                                                </div>
                                                <h5 class="theme mb-1"><i class="flaticon-location-pin"></i> Maldives</h5>
                                                <h3 class="mb-1"><a href="{{ url('/package-detail') }}">Hurawalhi
                                                        Island</a></h3>
                                                <div class="rating-main d-flex align-items-center pb-2">
                                                    <div class="rating">
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                        <span class="fa fa-star checked"></span>
                                                    </div>
                                                    <span class="ms-2">(18)</span>
                                                </div>
                                                <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in
                                                    voluptate velit
                                                    esse cillum</p>
                                                <div class="entry-meta">
                                                    <div class="entry-author d-flex align-items-center">
                                                        <p class="mb-0"><span class="theme fw-bold fs-5"> $260.00</span>
                                                            | Per person
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <!-- top Destination ends -->
@endsection
