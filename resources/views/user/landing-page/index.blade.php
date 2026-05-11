@extends('layouts.landing')

@section('content')
    <x-carousel/>
    <!-- banner ends -->

    <!-- form main starts -->
    <div class="form-main">
        <div class="section-shape top-0" style="background-image: url(images/shape-pat.png);"></div>
        <div class="container">
            <div class="row align-items-center form-content rounded position-relative ms-5 me-5">
                <div class="col-lg-2 p-0">
                    <h4
                        class="form-title form-title1 text-center p-4 py-5 white bg-theme mb-0 rounded-start d-lg-flex align-items-center">
                        <i class="icon-location-pin fs-1 me-1"></i> Find Your Holidays
                    </h4>
                </div>
                <div class="col-lg-10 px-4">
                    <div class="form-content-in d-lg-flex align-items-center">
                        <div class="form-group me-2">
                            <div class="input-box">
                                <select class="niceSelect">
                                    <option value="1">Destination</option>
                                    <option value="2">Argentina</option>
                                    <option value="3">Belgium</option>
                                    <option value="4">Canada</option>
                                    <option value="5">Denmark</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group me-2">
                            <div class="input-box">
                                <input type="date" name="date">
                            </div>
                        </div>
                        <div class="form-group me-2">
                            <div class="input-box">
                                <select class="niceSelect">
                                    <option value="1">Travel Type</option>
                                    <option value="2">City Tour</option>
                                    <option value="3">Family Tour</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group me-2">
                            <div class="input-box">
                                <select class="niceSelect">
                                    <option value="1">Tour Duration</option>
                                    <option value="2">5 days</option>
                                    <option value="3">7 Days</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-0 text-center">
                            <a href="#" class="nir-btn w-100"><i class="fa fa-search mr-2"></i> Search Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- form main ends -->

    <!-- about-us starts -->
    <section class="about-us pb-6 pt-10" style="background-image:url(images/shape4.png); background-position:center;">
        <div class="container">

            <div class="section-title mb-6 w-50 mx-auto text-center">
                <h4 class="mb-1 theme1">Core Features</h4>
                <h2 class="mb-1 theme">Your Journey, <span class="theme1">Your Way</span></h2>
                <p>Plan, explore, and experience the world effortlessly with GrowinTravel</p>
            </div>

            <!-- why us starts -->
            <div class="why-us">
                <div class="why-us-box">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-6 mb-4 d-flex align-items-stretch">
                            <div class="why-us-item p-4 border rounded bg-white w-100">
                                <div class="why-us-content d-flex flex-column h-100">
                                    <div class="why-us-icon mb-3">
                                        <i class="icon-flag theme"></i>
                                    </div>
                                    <h4><a href="#">Tell Us Your Dream Destination</a></h4>
                                    <p class="mb-2">We craft personalized trips tailored to your travel goals.</p>
                                    <p class="mb-0 theme mt-auto">100+ Reviews</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 mb-4 d-flex align-items-stretch">
                            <div class="why-us-item p-4 border rounded bg-white w-100">
                                <div class="why-us-content d-flex flex-column h-100">
                                    <div class="why-us-icon mb-3">
                                        <i class="icon-location-pin theme"></i>
                                    </div>
                                    <h4><a href="#">Discover Hidden Gems</a></h4>
                                    <p class="mb-2">Uncover breathtaking spots beyond the usual tourist paths.</p>
                                    <p class="mb-0 theme mt-auto">100+ Reviews</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 mb-4 d-flex align-items-stretch">
                            <div class="why-us-item p-4 border rounded bg-white w-100">
                                <div class="why-us-content d-flex flex-column h-100">
                                    <div class="why-us-icon mb-3">
                                        <i class="icon-directions theme"></i>
                                    </div>
                                    <h4><a href="#">Customize Every Detail</a></h4>
                                    <p class="mb-2">From activities to accommodations, design your perfect trip.</p>
                                    <p class="mb-0 theme mt-auto">100+ Reviews</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 mb-4 d-flex align-items-stretch">
                            <div class="why-us-item p-4 border rounded bg-white w-100">
                                <div class="why-us-content d-flex flex-column h-100">
                                    <div class="why-us-icon mb-3">
                                        <i class="icon-compass theme"></i>
                                    </div>
                                    <h4><a href="#">Trusted by Travelers Worldwide</a></h4>
                                    <p class="mb-2">Join thousands who travel smarter with GrowthTravel.</p>
                                    <p class="mb-0 theme mt-auto">100+ Reviews</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- why us ends -->
        </div>
        <div class="white-overlay"></div>
    </section>
    <!-- about-us ends -->

    <!-- top Destination starts -->
    <section class="trending pb-3 pt-0">
        <div class="container">
            <div class="section-title mb-6 w-50 mx-auto text-center">
                <h4 class="mb-1 theme1">Top Destinations</h4>
                <h2 class="mb-1 theme">Explore the World's <span class="theme1">Best Travel Spots</span></h2>
                <p>Discover breathtaking destinations handpicked for unforgettable experiences.</p>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <div class="trend-item1">
                                <div class="trend-image position-relative rounded">
                                    <img src="images/destination/destination2.jpg" alt="image">
                                    <div
                                        class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                        <div class="trend-content-title">
                                            <h5 class="mb-0"><a href="tour-grid.html" class="theme1">Italy</a></h5>
                                            <h3 class="mb-0 white">Caspian Valley</h3>
                                        </div>
                                        <span class="white bg-theme p-1 px-2 rounded">18 Tours</span>
                                    </div>
                                    <div class="color-overlay"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 mb-4">
                            <div class="trend-item1">
                                <div class="trend-image position-relative rounded">
                                    <img src="images/destination/destination15.jpg" alt="image">
                                    <div
                                        class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100">
                                        <div class="trend-content-title">
                                            <h5 class="mb-0"><a href="tour-grid.html" class="theme1">Moscow</a></h5>
                                            <h3 class="mb-0 white">Russia</h3>
                                        </div>
                                        <span class="white bg-theme p-1 px-2 rounded">15 Tours</span>
                                    </div>
                                    <div class="color-overlay"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 mb-4">
                            <div class="trend-item1">
                                <div class="trend-image position-relative rounded">
                                    <img src="images/destination/destination16.jpg" alt="image">
                                    <div
                                        class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                        <div class="trend-content-title">
                                            <h5 class="mb-0"><a href="tour-grid.html" class="theme1">Florida</a></h5>
                                            <h3 class="mb-0 white">America</h3>
                                        </div>
                                        <span class="white bg-theme p-1 px-2 rounded">32 Tours</span>
                                    </div>
                                    <div class="color-overlay"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 mb-4">
                    <div class="trend-item1">
                        <div class="trend-image position-relative rounded">
                            <img src="images/destination/destination1.jpg" alt="image">
                            <div
                                class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                <div class="trend-content-title">
                                    <h5 class="mb-0"><a href="tour-grid.html" class="theme1">England</a></h5>
                                    <h3 class="mb-0 white">London</h3>
                                </div>
                                <span class="white bg-theme p-1 px-2 rounded">15 Tours</span>
                            </div>
                            <div class="color-overlay"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- top Destination ends -->

    <!-- best tour Starts -->
    <section class="trending bg-grey pt-17 pb-6">
        <div class="section-shape top-0" style="background-image: url(images/shape8.png);"></div>
        <div class="container">
            <div class="row align-items-center justify-content-between mb-6 ">
                <div class="col-lg-7">
                    <div class="section-title text-center text-lg-start">
                        <h4 class="mb-1 theme">Top Pick</h4>
                        <h2 class="mb-1 theme1">Best Tour <span class="theme">Packages</span></h2>
                        <p>Experience the beauty of Indonesia's nature and culture with the best travel destinations you
                            must visit.</p>
                    </div>
                </div>
                <div class="col-lg-5">
                </div>
            </div>
            <div class="trend-box">
                <div class="row item-slider">
                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                        <div class="trend-item rounded box-shadow bg-white">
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
                                <h3 class="mb-1"><a href="tour-grid.html">Piazza Castello</a></h3>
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
                                <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate velit
                                    esse cillum</p>
                                <div class="entry-meta">
                                    <div class="entry-author d-flex align-items-center">
                                        <p class="mb-0"><span class="theme fw-bold fs-5"> $170.00</span> | Per person
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                        <div class="trend-item box-shadow rounded bg-white">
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
                                <h3 class="mb-1"><a href="tour-grid.html">Santorini, Oia</a></h3>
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
                                <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate velit
                                    esse cillum</p>
                                <div class="entry-meta">
                                    <div class="entry-author d-flex align-items-center">
                                        <p class="mb-0"><span class="theme fw-bold fs-5"> $180.00</span> | Per person
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                        <div class="trend-item box-shadow rounded bg-white">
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
                                <h3 class="mb-1"><a href="tour-grid.html">Hurawalhi Island</a></h3>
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
                                <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate velit
                                    esse cillum</p>
                                <div class="entry-meta">
                                    <div class="entry-author d-flex align-items-center">
                                        <p class="mb-0"><span class="theme fw-bold fs-5"> $260.00</span> | Per person
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                        <div class="trend-item box-shadow rounded bg-white">
                            <div class="trend-image position-relative">
                                <img src="images/trending/trending1.jpg" alt="image">
                                <div class="color-overlay"></div>
                            </div>
                            <div class="trend-content p-4 pt-5 position-relative">
                                <div class="trend-meta bg-theme white px-3 py-2 rounded">
                                    <div class="entry-author">
                                        <i class="icon-calendar"></i>
                                        <span class="fw-bold"> 5 Days Tours</span>
                                    </div>
                                </div>
                                <h5 class="theme mb-1"><i class="flaticon-location-pin"></i> Greece</h5>
                                <h3 class="mb-1"><a href="tour-grid.html">Santorini, Oia</a></h3>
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
                                <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate velit
                                    esse cillum</p>
                                <div class="entry-meta">
                                    <div class="entry-author d-flex align-items-center">
                                        <p class="mb-0"><span class="theme fw-bold fs-5"> $180.00</span> | Per person
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="{{ url('/package') }}" class="nir-btn">View More →</a>
        </div>
    </section>
    <!-- best tour Ends -->

    <!-- testimonial starts -->
    <section class="testimonial pt-10 pb-20" style="background-image: url(images/bg/bg1.jpg);">
        <div class="container">
            <div class="testimonial-in">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="section-title">
                            <h4 class="mb-1 theme1">Our Testimonails</h4>
                            <h2 class="mb-1 white">Good Reviews By <span class="theme">Clients</span></h2>
                            <p class="mb-0 white">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                                tempor incididunt ut labore.</p>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="row about-slider">
                            <div class="col-sm-4 item">
                                <div class="testimonial-item1">
                                    <div class="details d-flex">
                                        <i class="fa fa-quote-left fs-1 mb-0"></i>
                                        <div class="author-content ms-4">
                                            <p class="mb-4 white fs-5 fw-normal">Lorem Ipsum is simply dummy text of the
                                                printing andypesetting industry. Lorem ipsum a simple Lorem Ipsum has been
                                                the industry's standard dummy hic et quidem. Dignissimos maxime velit unde
                                                inventore quasi vero dolorem.</p>
                                            <div class="author-info d-flex align-items-center">
                                                <img src="images/testimonial/img1.jpg" alt="">
                                                <div class="author-title ms-3">
                                                    <h5 class="m-0 theme1">Lonell South</h5>
                                                    <span class="white">Accountant</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 item">
                                <div class="testimonial-item1">
                                    <div class="details d-flex">
                                        <i class="fa fa-quote-left fs-1 mb-0"></i>
                                        <div class="author-content ms-4">
                                            <p class="mb-4 white fs-5 fw-normal">Lorem Ipsum is simply dummy text of the
                                                printing andypesetting industry. Lorem ipsum a simple Lorem Ipsum has been
                                                the industry's standard dummy hic et quidem. Dignissimos maxime velit unde
                                                inventore quasi vero dolorem.</p>
                                            <div class="author-info d-flex align-items-center">
                                                <img src="images/testimonial/img2.jpg" alt="">
                                                <div class="author-title ms-3">
                                                    <h5 class="m-0 theme1">Kelton Mick</h5>
                                                    <span class="white">Manager</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 item">
                                <div class="testimonial-item1">
                                    <div class="details d-flex">
                                        <i class="fa fa-quote-left fs-1 mb-0"></i>
                                        <div class="author-content ms-4">
                                            <p class="mb-4 white fs-5 fw-normal">Lorem Ipsum is simply dummy text of the
                                                printing andypesetting industry. Lorem ipsum a simple Lorem Ipsum has been
                                                the industry's standard dummy hic et quidem. Dignissimos maxime velit unde
                                                inventore quasi vero dolorem.</p>
                                            <div class="author-info d-flex align-items-center">
                                                <img src="images/testimonial/img3.jpg" alt="">
                                                <div class="author-title ms-3">
                                                    <h5 class="m-0 theme1">Jared Erondu</h5>
                                                    <span class="white">Supervisor</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="dot-overlay"></div>
    </section>
    <!-- testimonial Ends -->

    <!-- Last Minute Deal Starts -->
    <section class="trending pb-9">
        <div class="container">
            <div class="section-title mb-6 w-75 mx-auto text-center">
                <h4 class="mb-1 theme1">Top Deals</h4>
                <h2 class="mb-1 theme">The Last Minute Deals - <span class="theme1">Explore Indonesia's Hidden Gems</span>
                </h2>
                <p>It's time for a gateway! Discover your dream destination with the best deals. An unforgettable adventure
                    awaits!</p>
            </div>
            <div class="trend-box">
                <div class="row">
                    <x-card 
                    url="{{ config('app.backendUrl') . '/api/coupons' }}"
                    />
                    <div class="col-lg-12 text-center">
                        <a href="{{ url('/coupon') }}" class="nir-btn">View All Deals</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Last Minute Deal Ends -->

    <!-- recent-articles starts -->
    <section class="trending recent-articles pb-3 pt-4">
        <div class="container">
            <div class="section-title mb-6 w-75 mx-auto text-center">
                <h4 class="mb-1 theme1">Our Informations</h4>
                <h2 class="mb-1 theme">Stay Inspired with <span class="theme1">Our Latest Travel Stories</span></h2>
                <p>Bringing you the best travel news, tips, and insights to fuel your next adventure!</p>
            </div>
            <div class="recent-articles-inner">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="trend-item box-shadow bg-white mb-4 rounded">
                            <div class="trend-image">
                                <img src="images/trending/trending10.jpg" alt="image">
                            </div>
                            <div class="trend-content-main p-4">
                                <div class="trend-content">
                                    <h5 class="theme mb-1">Technology</h5>
                                    <h4><a href="detail-1.html">How a developer duo at Deutsche Bank keep remote
                                            alive.</a></h4>
                                    <p class="mb-3">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                                    </p>
                                    <div class="entry-meta d-flex align-items-center justify-content-between">
                                        <div class="entry-author">
                                            <img src="images/reviewer/2.jpg" alt="" class="rounded-circle me-1">
                                            <span>Sollmond Nell</span>
                                        </div>
                                        <div class="entry-button d-flex align-items-center">
                                            <a href="{{ url('/article-detail') }}" class="nir-btn">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="trend-item box-shadow bg-white mb-4 rounded">
                            <div class="trend-image">
                                <img src="images/trending/trending12.jpg" alt="image">
                            </div>
                            <div class="trend-content-main p-4">
                                <div class="trend-content">
                                    <h5 class="theme mb-1">Inspiration</h5>
                                    <h4><a href="{{ url('/article-detail') }}">Inspire Runner with Autism Graces of Women's
                                            Running</a></h4>
                                    <p class="mb-3">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                                    </p>
                                    <div class="entry-meta d-flex align-items-center justify-content-between">
                                        <div class="entry-author mb-2">
                                            <img src="images/reviewer/1.jpg" alt="" class="rounded-circle me-1">
                                            <span>David Scott</span>
                                        </div>
                                        <div class="entry-button d-flex align-items-center mb-2">
                                            <a href="{{ url('/article-detail') }}" class="nir-btn">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="trend-item box-shadow bg-white mb-4 rounded">
                            <div class="trend-image">
                                <img src="images/trending/trending13.jpg" alt="image">
                            </div>
                            <div class="trend-content-main p-4">
                                <div class="trend-content">
                                    <h5 class="theme mb-1">Public</h5>
                                    <h4><a href="{{ url('/news-detail') }}">Services To Grow Your Business Sell
                                            Affiliate Products</a></h4>
                                    <p class="mb-3">
                                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                                    </p>
                                    <div class="entry-meta d-flex align-items-center justify-content-between">
                                        <div class="entry-author mb-2">
                                            <img src="images/reviewer/3.jpg" alt="" class="rounded-circle me-1">
                                            <span>John Bolden</span>
                                        </div>
                                        <div class="entry-button d-flex align-items-center mb-2">
                                            <a href="{{ url('/news-detail') }}" class="nir-btn">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="faq">
    <section id="faq">
        <div class="container">
            <div class="section-title mb-6 text-center w-75 mx-auto">
                <h4 class="mb-1 theme1">Faq</h4>
                <h2 class="mb-1 theme">Frequent Asked <span class="theme1">Questions</span></h2>
                <p>Find answers to the most common questions about our travel services, booking process, and more.</p>
            </div>
            <div class="recent-articles-inner" id="faq">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="">
                            <div class="trend-image" style="padding-bottom: 30px;">
                                <img src="{{ url('assets/images/faq.png') }}" alt="image">
                            </div>
                            <div class="trend-content-main">
                                <div class="trend-content " style="padding-left: 20px;">
                                    <a href="{{ url('/faq') }}" class="nir-btn">Click here for more FAQ!</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="trend-item box-shadow bg-white rounded">
                            <div class="faq-accordian">
                                <div class="row">
                                    <div class="accrodion-grp faq-accrodion" data-grp-name="faq-accrodion1">
                                        <div class="accrodion">
                                            <div class="accrodion-title">
                                                <h5>Who We Are?</h5>
                                            </div>
                                            <div class="accrodion-content" style="display: none;">
                                                <div class="inner">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa,
                                                        inventore cumque veniam, praesentium velit incidunt rem quas a, quos
                                                        eos ipsum, reprehenderit voluptatem.</p>
                                                </div><!-- /.inner -->
                                            </div>
                                        </div>
                                        <div class="accrodion">
                                            <div class="accrodion-title">
                                                <h5>Wanna know our Special Features?</h5>
                                            </div>
                                            <div class="accrodion-content" style="display: none;">
                                                <div class="inner">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa,
                                                        inventore cumque veniam, praesentium velit incidunt rem quas a, quos
                                                        eos ipsum, reprehenderit voluptatem.</p>
                                                </div><!-- /.inner -->
                                            </div>
                                        </div>
                                        <div class="accrodion">
                                            <div class="accrodion-title">
                                                <h5>Check Your Status</h5>
                                            </div>
                                            <div class="accrodion-content" style="display: none;">
                                                <div class="inner">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa,
                                                        inventore cumque veniam, praesentium velit incidunt rem quas a, quos
                                                        eos ipsum, reprehenderit voluptatem.</p>
                                                </div><!-- /.inner -->
                                            </div>
                                        </div>
                                        <div class="accrodion ">
                                            <div class="accrodion-title">
                                                <h5>Why choose us?</h5>
                                            </div>
                                            <div class="accrodion-content" style="display: none;">
                                                <div class="inner">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa,
                                                        inventore cumque veniam, praesentium velit incidunt rem quas a, quos
                                                        eos ipsum, reprehenderit voluptatem.</p>
                                                </div><!-- /.inner -->
                                            </div>
                                        </div>
                                        <div class="accrodion ">
                                            <div class="accrodion-title">
                                                <h5>How do I post my listing</h5>
                                            </div>
                                            <div class="accrodion-content" style="display: none;">
                                                <div class="inner">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa,
                                                        inventore cumque veniam, praesentium velit incidunt rem quas a, quos
                                                        eos ipsum, reprehenderit voluptatem.</p>
                                                </div><!-- /.inner -->
                                            </div>
                                        </div>
                                        <div class="accrodion ">
                                            <div class="accrodion-title">
                                                <h5>How do I post my listing</h5>
                                            </div>
                                            <div class="accrodion-content" style="display: none;">
                                                <div class="inner">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa,
                                                        inventore cumque veniam, praesentium velit incidunt rem quas a, quos
                                                        eos ipsum, reprehenderit voluptatem.</p>
                                                </div><!-- /.inner -->
                                            </div>
                                        </div>
                                        <div class="accrodion ">
                                            <div class="accrodion-title">
                                                <h5>How do I post my listing</h5>
                                            </div>
                                            <div class="accrodion-content" style="display: none;">
                                                <div class="inner">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa,
                                                        inventore cumque veniam, praesentium velit incidunt rem quas a, quos
                                                        eos ipsum, reprehenderit voluptatem.</p>
                                                </div><!-- /.inner -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

    </section>
    <!-- recent-articles ends -->

    <!-- partner starts -->
    <section class="our-partner pt-4 pb-5">
        <div class="container">
            <div class="section-title mb-6 w-75 mx-auto text-center">
                <h4 class="mb-1 theme1">Our Partners</h4>
                <h2 class="mb-1 theme">Our Awesome <span class="theme1">partners</span></h2>
                <p>We collaborate with the best to bring you seamless travel experiences, exclusive deals, and unforgettable adventures.    </p>
            </div>
            <div class="row align-items-center partner-in partner-slider">
                <div class="col-md-3 col-sm-6">
                    <div class="partner-item p-4 py-2 rounded bg-lgrey">
                        <img src="images/cl-1.png" alt="">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="partner-item p-4 py-2 rounded bg-lgrey">
                        <img src="images/cl-5.png" alt="">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="partner-item p-4 py-2 rounded bg-lgrey">
                        <img src="images/cl-2.png" alt="">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="partner-item p-4 py-2 rounded bg-lgrey">
                        <img src="images/cl-3.png" alt="">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="partner-item p-4 py-2 rounded bg-lgrey">
                        <img src="images/cl-4.png" alt="">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="partner-item p-4 py-2 rounded bg-lgrey">
                        <img src="images/cl-5.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- partner ends -->
@endsection
