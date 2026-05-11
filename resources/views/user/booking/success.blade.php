<!-- resources/views/booking/success.blade.php -->
@extends('layouts.landing')

@section('content')
<div class="text-center py-5">
    <h1 class="text-success">Payment Successful! 🎉</h1>
    <p>Booking ID: {{ request()->order_id }}</p>
    <a href="/" class="btn btn-primary">Back to Home</a>
</div>
@endsection