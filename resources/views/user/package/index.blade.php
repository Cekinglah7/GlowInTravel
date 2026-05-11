@extends('layouts.landing')

@section('content')
    <!-- BreadCrumb Starts -->
    <section class="breadcrumb-main pb-20 pt-20" style="background-image: url(assets/images/bungalow.jpg);">
        <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(images/shape8.png);">
        </div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Tour Grid</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tour Grid Rightside</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="dot-overlay"></div>
    </section>
    <!-- BreadCrumb Ends -->

    <!-- top Destination starts -->
    <section class="trending pt-6 pb-0 bg-lgrey">
        <div class="container">
            <div class="row flex-row-reverse">
                <div class="col-lg-8">
                    <div class="list-results d-flex align-items-center justify-content-between">
                        <div class="list-results-sort">
                            <p class="m-0">Showing 1-5 of 80 results</p>
                        </div>
                        <div class="click-menu d-flex align-items-center justify-content-between">
                            <div class="change-list me-2"><a href="tour-list.html"><i class="fa fa-bars rounded"></i></a>
                            </div>
                            <div class="change-grid f-active me-2"><a href="tour-grid.html"><i
                                        class="fa fa-th rounded"></i></a></div>
                            <div class="sortby d-flex align-items-center justify-content-between ml-2">
                                <select class="niceSelect">
                                    <option value="1">Sort By</option>
                                    <option value="2">Average rating</option>
                                    <option value="3">Price: low to high</option>
                                    <option value="4">Price: high to low</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6 mb-4">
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
                                        <h3 class="mb-1">Piazza Castello</h3>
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
                                        <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate
                                            velit esse cillum</p>
                                        <div class="entry-meta">
                                            <div class="entry-author d-flex align-items-center">
                                                <p class="mb-0"><span class="theme fw-bold fs-5"> $170.00</span> | Per
                                                    person</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-4">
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
                                        <h3 class="mb-1"><a href="tour-single.html">Santorini, Oia</a></h3>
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
                                        <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate
                                            velit
                                            esse cillum</p>
                                        <div class="entry-meta">
                                            <div class="entry-author d-flex align-items-center">
                                                <p class="mb-0"><span class="theme fw-bold fs-5"> $180.00</span> | Per
                                                    person
                                                </p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-4">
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
                                        <h3 class="mb-1"><a href="tour-single.html">Hurawalhi Island</a></h3>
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
                                        <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate
                                            velit esse cillum</p>
                                        <div class="entry-meta">
                                            <div class="entry-author d-flex align-items-center">
                                                <p class="mb-0"><span class="theme fw-bold fs-5"> $260.00</span> | Per
                                                    person</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-4">
                            <a href="{{ url('/package-detail') }}">
                                <div class="trend-item box-shadow rounded">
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
                                        <h3 class="mb-1"><a href="tour-single.html">Santorini, Oia</a></h3>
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
                                        <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate
                                            velit esse cillum</p>
                                        <div class="entry-meta">
                                            <div class="entry-author d-flex align-items-center">
                                                <p class="mb-0"><span class="theme fw-bold fs-5"> $180.00</span> | Per
                                                    person</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-4">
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
                                        <h3 class="mb-1"><a href="tour-single.html">Piazza Castello</a></h3>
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
                                        <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate
                                            velit esse cillum</p>
                                        <div class="entry-meta">
                                            <div class="entry-author d-flex align-items-center">
                                                <p class="mb-0"><span class="theme fw-bold fs-5"> $170.00</span> | Per
                                                    person</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-4">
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
                                        <h3 class="mb-1"><a href="tour-single.html">Santorini, Oia</a></h3>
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
                                        <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate
                                            velit esse cillum</p>
                                        <div class="entry-meta">
                                            <div class="entry-author d-flex align-items-center">
                                                <p class="mb-0"><span class="theme fw-bold fs-5"> $180.00</span> | Per
                                                    person</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-4">
                            <a href="{{ url('/package-detail') }}">
                                <div class="trend-item box-shadow rounded">
                                    <div class="trend-image position-relative">
                                        <img src="images/trending/trending5.jpg" alt="image">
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
                                        <h3 class="mb-1"><a href="tour-single.html">Hurawalhi Island</a></h3>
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
                                        <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate
                                            velit esse cillum</p>
                                        <div class="entry-meta">
                                            <div class="entry-author d-flex align-items-center">
                                                <p class="mb-0"><span class="theme fw-bold fs-5"> $260.00</span> | Per
                                                    person</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-4">
                            <a href="{{ url('/package-detail') }}">
                                <div class="trend-item box-shadow rounded">
                                    <div class="trend-image position-relative">
                                        <img src="images/trending/trending6.jpg" alt="image">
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
                                        <h3 class="mb-1"><a href="tour-single.html">Santorini, Oia</a></h3>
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
                                        <p class=" border-b pb-2 mb-2">Duis aute irure dolor in reprehenderit in voluptate
                                            velit esse cillum</p>
                                        <div class="entry-meta">
                                            <div class="entry-author d-flex align-items-center">
                                                <p class="mb-0"><span class="theme fw-bold fs-5"> $180.00</span> | Per
                                                    person</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-12">
                            <div class="text-center">
                                <a href="#" class="nir-btn">Load More <i
                                        class="fa fa-long-arrow-alt-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 pe-lg-4">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            <div class="sidebar-item mb-4">
                                <h3 class="">Categories Type</h3>
                                <ul class="sidebar-category1">
                                    <li><input type="checkbox" checked> Tours <span class="float-end">92</span></li>
                                    <li><input type="checkbox"> Attractions <span class="float-end">22</span></li>
                                    <li><input type="checkbox"> Day Trips <span class="float-end">35</span></li>
                                    <li><input type="checkbox"> Outdoor Activities <span class="float-end">41</span></li>
                                    <li><input type="checkbox"> Concert & Show <span class="float-end">11</span></li>
                                    <li><input type="checkbox"> Indoor <span class="float-end">61</span></li>
                                    <li><input type="checkbox"> Sight Seeing <span class="float-end">18</span></li>
                                    <li><input type="checkbox"> Travels <span class="float-end">88</span></li>
                                </ul>
                            </div>

                            <div class="sidebar-item mb-4">
                                <h3 class="">Duration Type</h3>
                                <ul class="sidebar-category1">
                                    <li><input type="checkbox" checked> up to 1 hour <span class="float-end">92</span>
                                    </li>
                                    <li><input type="checkbox"> 1 to 2 hour <span class="float-end">22</span></li>
                                    <li><input type="checkbox"> 2 to 4 hour <span class="float-end">35</span></li>
                                    <li><input type="checkbox"> 4 to 8 hour <span class="float-end">41</span></li>
                                    <li><input type="checkbox"> 8 to 1 Day <span class="float-end">11</span></li>
                                    <li><input type="checkbox"> 1 Day to 2 Days <span class="float-end">61</span></li>
                                </ul>
                            </div>

                            <div class="sidebar-item mb-4">
                                <h3 class="">Duration Type</h3>
                                <div class="range-slider mt-0">
                                    <p class="text-start mb-2">Price Range</p>
                                    <div data-min="0" data-max="2000" data-unit="$" data-min-name="min_price"
                                        data-max-name="max_price"
                                        class="range-slider-ui ui-slider ui-slider-horizontal ui-widget ui-widget-content ui-corner-all"
                                        aria-disabled="false">
                                        <span class="min-value">0 $</span>
                                        <span class="max-value">20000 $</span>
                                        <div class="ui-slider-range ui-widget-header ui-corner-all full"
                                            style="left: 0%; width: 100%;"></div>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                            </div>

                            <div class="sidebar-item">
                                <h3>Related Destinations</h3>
                                <div class="sidebar-destination">
                                    <div class="row about-slider">
                                        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                            <div class="trend-item1">
                                                <div class="trend-image position-relative rounded">
                                                    <img src="images/destination/destination17.jpg" alt="image">
                                                    <div
                                                        class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                                        <div class="trend-content-title">
                                                            <h5 class="mb-0"><a href="tour-single.html"
                                                                    class="theme1">Italy</a></h5>
                                                            <h4 class="mb-0 white">Caspian Valley</h4>
                                                        </div>
                                                        <span class="white bg-theme p-1 px-2 rounded">18 Tours</span>
                                                    </div>
                                                    <div class="color-overlay"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                            <div class="trend-item1">
                                                <div class="trend-image position-relative rounded">
                                                    <img src="images/destination/destination14.jpg" alt="image">
                                                    <div
                                                        class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                                        <div class="trend-content-title">
                                                            <h5 class="mb-0"><a href="tour-single.html"
                                                                    class="theme1">Tokyo</a></h5>
                                                            <h4 class="mb-0 white">Japan</h4>
                                                        </div>
                                                        <span class="white bg-theme p-1 px-2 rounded">21 Tours</span>
                                                    </div>
                                                    <div class="color-overlay"></div>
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
    </section>
    <!-- top Destination ends -->
@endsection
