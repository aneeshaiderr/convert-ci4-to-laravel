@extends('layouts.main')

@section('title', 'News')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h5 class="text-uppercase fw-medium small d-block mb-2" style="color:#caa566; letter-spacing:2px;">Latest News</h5>
            <h2 class="display-5 fw-semibold text-dark">Hotel Updates and Offers</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <img src="{{ asset('assets_front/images/room/room-4.jpg') }}" class="card-img-top" alt="News 1">
                    <div class="card-body">
                        <h5 class="card-title">Summer Special Offers</h5>
                        <p class="card-text text-secondary">Book early and save with our exclusive summer deals for family stays.</p>
                        <a href="#" class="btn btn-outline-dark">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <img src="{{ asset('assets_front/images/room/room-5.jpg') }}" class="card-img-top" alt="News 2">
                    <div class="card-body">
                        <h5 class="card-title">Restaurant Reopening</h5>
                        <p class="card-text text-secondary">Enjoy our renovated dining area with a refreshed menu and local specialties.</p>
                        <a href="#" class="btn btn-outline-dark">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <img src="{{ asset('assets_front/images/room/room-6.jpg') }}" class="card-img-top" alt="News 3">
                    <div class="card-body">
                        <h5 class="card-title">Wellness Retreat</h5>
                        <p class="card-text text-secondary">Relax and unwind with our new spa packages and wellness experiences.</p>
                        <a href="#" class="btn btn-outline-dark">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
