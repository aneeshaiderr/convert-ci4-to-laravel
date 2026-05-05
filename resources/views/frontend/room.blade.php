@extends('layouts.main')

@section('title', 'Rooms')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h5 class="text-uppercase fw-medium small d-block mb-2" style="color:#caa566; letter-spacing:2px;">Our Rooms</h5>
            <h2 class="display-5 fw-semibold text-dark">Choose Your Perfect Stay</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <img src="{{ asset('assets_front/images/room/room-b1.jpg') }}" class="card-img-top" alt="Room 1">
                    <div class="card-body">
                        <h5 class="card-title">Deluxe Room</h5>
                        <p class="card-text text-secondary">Comfortable and stylish, perfect for a relaxing getaway.</p>
                        <a href="#" class="btn btn-outline-dark">Book Now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <img src="{{ asset('assets_front/images/room/room-b2.jpg') }}" class="card-img-top" alt="Room 2">
                    <div class="card-body">
                        <h5 class="card-title">Family Suite</h5>
                        <p class="card-text text-secondary">Spacious suite with modern amenities for the whole family.</p>
                        <a href="#" class="btn btn-outline-dark">Book Now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <img src="{{ asset('assets_front/images/room/room-b3.jpg') }}" class="card-img-top" alt="Room 3">
                    <div class="card-body">
                        <h5 class="card-title">Premium Room</h5>
                        <p class="card-text text-secondary">Luxury experience with premium facilities and views.</p>
                        <a href="#" class="btn btn-outline-dark">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
