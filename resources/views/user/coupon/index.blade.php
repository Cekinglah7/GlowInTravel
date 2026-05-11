@extends('layouts.landing')

@section('content')
    <!-- BreadCrumb Starts -->
    <section class="breadcrumb-main pb-20 pt-20" style="background-image: url(assets/images/bungalow.jpg);">
        <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(images/shape8.png);"></div>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center">
                    <h1 class="mb-3">Coupons</h1>
                    <nav aria-label="breadcrumb" class="d-block">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Coupons</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="dot-overlay"></div>
    </section>
    <!-- BreadCrumb Ends -->

    <!-- Coupon List Component -->
<div id="couponGate" style="position:relative; min-height:320px;">
    <x-card 
    url="{{ config('app.backendUrl') . '/api/coupons' }}"
    :filters="[
      [
        'label' => 'Tipe',
        'name' => 'type',
        'dynamicSource' => config('app.backendUrl') . '/api/coupons',
        'field' => 'coupon_type',
        'options' => [['value' => 'percent', 'label' => 'Percentage'], ['value' => 'nominal', 'label' => 'Amount']
        ]]
        ]"
    />  
</div>
@endsection
