<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\User\LandingPageController;
use App\Http\Controllers\User\AboutController;
use App\Http\Controllers\User\AccountController;
use App\Http\Controllers\User\ArticleController;
use App\Http\Controllers\User\BookingUserController;
use App\Http\Controllers\User\CouponUserController;
use App\Http\Controllers\User\DestinationController;
use App\Http\Controllers\User\ErrorController;
use App\Http\Controllers\User\FaqUserController;
use App\Http\Controllers\User\NewsController;
use App\Http\Controllers\User\PackageUserController;
use App\Http\Controllers\User\PolicyUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\ItineraryController;
use App\Http\Controllers\Admin\DestinasiController;
use App\Http\Controllers\Admin\TravelerController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\SeasonsController;
use App\Http\Controllers\Admin\AmenitiesController;
use App\Http\Controllers\Admin\IconAmenitiesController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\AdditionalController;
use App\Http\Controllers\Admin\InformationController;
use App\Http\Controllers\Admin\InfoCategoryController;
use App\Http\Controllers\Admin\EnquiriesController;
use App\Http\Controllers\Admin\PartnershipController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\PolicyController;
use App\Http\Controllers\Admin\WilayahController;

// LandingPage
Route::get('/', [LandingPageController::class, 'index']);

// == AUTH ==
Route::get('/login', [AuthController::class, 'login']);
Route::get('/login/google/oauth-success', [AuthController::class, 'loginGoogleOauthSuccess']);
Route::get('/register', [AuthController::class, 'register']);
Route::get('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::get('/change-password', [AuthController::class, 'changePassword']);
Route::get('/confirm-password', [AuthController::class, 'confirmPassword']);
Route::get('/verification-email', [AuthController::class, 'confirmEmail']);

// Destination
Route::get('/destination', [DestinationController::class, 'index']);
Route::get('/destination-detail/{id}', [DestinationController::class, 'show']);

// Articles
Route::get('/article', [ArticleController::class, 'index']);
Route::get('/article-detail', [ArticleController::class, 'show']);

// News
Route::get('/news', [NewsController::class, 'index']);
Route::get('/news-detail', [NewsController::class, 'show']);

// Package
Route::get('/package', [PackageUserController::class, 'index']);
Route::get('/package-detail', [PackageUserController::class, 'show']);

// Booking
Route::get('/booking', [BookingUserController::class, 'index']);
Route::get('/bookingsuccess', [BookingUserController::class, 'success']);
Route::get('/bookingpending', [BookingUserController::class, 'pending']);

// Coupon
Route::get('/coupon', [CouponUserController::class, 'index']);
Route::get('/coupon-detail', [CouponUserController::class, 'show']);

// Account
Route::get('/account', [AccountController::class, 'index']);
Route::get('/security', [AccountController::class, 'security']);
Route::get('/mybookings', [AccountController::class, 'mybooking']);

// About
Route::get('/about', [AboutController::class, 'index']);

// Faq
Route::get('/faq', [FaqUserController::class, 'index']);

// Policy
Route::get('/policy', [PolicyUserController::class, 'index']);

// Error
Route::get('/lost-in-travel', [ErrorController::class, 'notFound'])->name('notfound');
Route::fallback(function () {
    return redirect()->route('notfound');
});
Route::get('/lost-in-travel', function () {
    return view('404.index');
})->name('notfound');


// == ROUTE ADMIN ==
Route::prefix('admin')->group(function () {

    // == DASHBOARD ==
    Route::get('/dashboard', [DashboardController::class, 'dashboard']);
    Route::get('/dashboard/revenue-detail', [DashboardController::class, 'revenueDetail']);
    Route::get('/dashboard/revenue-detail/year', [DashboardController::class, 'revenueYear']);
    Route::get('/dashboard/chart/top-package', [DashboardController::class, 'chartTopPackage']);
    Route::get('/dashboard/chart/top-destination', [DashboardController::class, 'chartTopDestination']);

    // == PACKAGE ==
    Route::get('/packages', [PackageController::class, 'packageIndex']);
    Route::get('/packages/create', [PackageController::class, 'packageCreate']);
    Route::get('/packages/edit/{id}', [PackageController::class, 'packageEdit']);
    Route::get('/packages/detail/{id}', [PackageController::class, 'packageShow']);

    // == ITINERARY ==
    Route::get('/itineraries', [ItineraryController::class, 'itineraryIndex']);

    // == WILAYAH ==
    Route::get('/wilayah', [WilayahController::class, 'wilayah']);

    // == DESTINASI ==
    Route::get('/destinations', [DestinasiController::class, 'destinasi']);
    Route::get('/destinations/create', [DestinasiController::class, 'destinasiCreate']);
    Route::get('/destinations/edit/{id}', [DestinasiController::class, 'destinasiEdit']);
    Route::get('/destinations/detail/{id}', [DestinasiController::class, 'destinasiShow']);
    Route::get('/preview-destination-pages', [DestinasiController::class, 'destinasiPreview']);

    // == TRAVELER ==
    Route::get('/travelers', [TravelerController::class, 'traveler']);
    Route::get('travelers/detail/{id}', [TravelerController::class, 'travelerShow']);

    // == BOOKING ==
    Route::get('/bookings', [BookingController::class, 'booking']);
    Route::get('bookings/detail/{id}', [BookingController::class, 'bookingShow']);
    Route::get('bookings/month-revenue', [BookingController::class, 'monthRevenue']);
    Route::get('bookings/year-revenue', [BookingController::class, 'yearRevenue']);
    Route::get('bookings/edit/{id}', [BookingController::class, 'bookingEdit']);

    // == CALENDAR ==
    Route::get('/calendar', [CalendarController::class, 'calendar']);
    
    // == SEASONS ==
    Route::get('/seasons', [SeasonsController::class, 'seasons']);

    // == AMENITIES ==
    Route::get('/amenities', [AmenitiesController::class, 'amenities']);
    Route::get('/amenities/create', [AmenitiesController::class, 'amenitiesCreate']);
    Route::get('/amenities/edit/{id}', [AmenitiesController::class, 'amenitiesEdit']);

    // == ICON AMENITIES ==
    Route::get('/icons', [IconAmenitiesController::class, 'iconAmenities']);
    Route::get('/icons/create', [IconAmenitiesController::class, 'iconCreate']);
    Route::get('/icons/edit/{id}', [IconAmenitiesController::class, 'iconEdit']);

    // == COUPON ==
    Route::get('/coupons', [CouponController::class, 'coupon']);
    Route::get('/coupons/create', [CouponController::class, 'couponCreate']);
    Route::get('/coupons/edit/{id}', [CouponController::class, 'couponEdit']);

    // == ADDITIONAL ==
    Route::get('/additional-services', [AdditionalController::class, 'additional']);
    Route::get('/additional-services/create', [AdditionalController::class, 'additionalCreate']);
    Route::get('/additional-services/edit/{id}', [AdditionalController::class, 'additionalEdit']);
    Route::get('/additional-service-categories', [AdditionalController::class, 'additionalCategory']);

    // == INFORMATION ==
    Route::get('/informations', [InformationController::class, 'information']);
    Route::get('/informations/create', [InformationController::class, 'informationCreate']);
    Route::get('/informations/detail/{id}', [InformationController::class, 'informationShow']);
    Route::get('/informations/edit/{id}', [InformationController::class, 'informationEdit']);

    // == INFORMATIONS CATEGORY ==
    Route::get('/information-types', [InfoCategoryController::class, 'infoType']);

    // == ENQUIRIES ==
    Route::get('/enquiries', [EnquiriesController::class, 'enquiries']);
    Route::get('/enquiries/detail/{id}', [EnquiriesController::class, 'enquiriesShow']);

    // == PARTNERSHIP ==
    Route::get('/partnerships', [PartnershipController::class, 'partnership']);
    Route::get('/partnerships/create', [PartnershipController::class, 'partnerCreate']);
    Route::get('/partnerships/edit/{id}', [PartnershipController::class, 'partnerEdit']);
    
    // == GALERI ==
    Route::get('/galleries', [GaleriController::class, 'galleries']);
    Route::get('/galleries/create', [GaleriController::class, 'galleriesCreate']);
    Route::get('/galleries/edit/{id}', [GaleriController::class, 'galleriesEdit']);

    // == CAROUSEL ==
    Route::get('/carousels', [CarouselController::class, 'carousel']);
    Route::get('/carousels/create', [CarouselController::class, 'carouselCreate']);
    Route::get('/carousels/edit/{id}', [CarouselController::class, 'carouselEdit']);
    Route::get('/carousels/detail/{id}', [CarouselController::class, 'carouselShow']);

    // == REVIEW ==
    Route::get('/reviews', [ReviewController::class, 'review']);
    Route::get('/reviews/detail/{id}', [ReviewController::class, 'reviewShow']);

    // == FAQ ==
    Route::get('/faqs', [FaqController::class, 'faq']);
    Route::get('/faqs/create', [FaqController::class, 'faqCreate']);
    Route::get('/faqs/edit/{id}', [FaqController::class, 'faqEdit']);

    // == POLICY ==
    Route::get('/policies', [PolicyController::class, 'policies']);
    Route::get('/policies/create', [PolicyController::class, 'policiesCreate']);
    Route::get('/policies/edit/{id}', [PolicyController::class, 'policiesEdit']);
    Route::get('/policies/detail/{id}', [PolicyController::class, 'policiesShow']);
});
