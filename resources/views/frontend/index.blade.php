@extends('layouts.main')

@section('title', 'Home')

@section('content')
<section class="hero-section position-relative text-white">
    <div class="owl-carousel owl-theme" id="heroCarousel">
        <div class="hero-item d-flex align-items-center" style="background: url('{{ asset('assets_front/images/hero/hero-1.jpg') }}') center/cover no-repeat;">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6 text-center text-lg-start">
                        <div class="hero-text">
                            <h1 class="display-4 display-lg-3 mb-3 text-white">Sona A Luxury Hotel</h1>
                            <p class="mb-4 fs-6 fs-md-5 text-white">Here are the best hotel booking sites, including recommendations for international travel and for finding low-priced hotel rooms.</p>
                            <a href="#" class="btn btn-outline-light-custom btn-lg">Discover Now</a>
                        </div>
                    </div>
                    <div class="col-lg-5 offset-lg-1">
                        <div class="bg-white p-4 rounded shadow w-100">
                            <h3 class="text-dark text-center mb-4">Booking Your Hotel</h3>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Check In</label>
                                    <input type="date" class="form-control form-control-lg">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Check Out</label>
                                    <input type="date" class="form-control form-control-lg">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Guests</label>
                                    <select class="form-select form-select-lg text-dark">
                                        <option>2 Adults</option>
                                        <option>3 Adults</option>
                                        <option>4 Adults</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Room</label>
                                    <select class="form-select form-select-lg text-dark">
                                        <option>1 Room</option>
                                        <option>2 Rooms</option>
                                        <option>3 Rooms</option>
                                    </select>
                                </div>
                                <button type="submit" class="bk btn-warning-custom w-100 mt-2">Check Availability</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                <div class="text-center px-3">
                    <div class="mb-4">
                        <h5 class="text-uppercase fw-medium small d-block mb-2 about-title">About Us</h5>
                        <h2 class="display-5 fw-semibold text-dark">Intercontinental LA Westlake Hotel</h2>
                    </div>
                    <p class="text-secondary fs-6 lh-lg">Sona.com is a leading online accommodation site. We're passionate about travel. Every day, we inspire and reach millions of travelers across 90 local websites in 41 languages.</p>
                    <p class="text-secondary fs-6 lh-lg">So when it comes to booking the perfect hotel, vacation rental, resort, apartment, guest house, or tree house, we've got you covered.</p>
                    <a href="#" class="booking-btn fw-medium text-dark text-decoration-none d-inline-block mt-3">Read More</a>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="row g-3 about-img">
                    <div class="col-6"><img src="{{ asset('assets_front/images/about/about-1.jpg') }}" alt="Hotel Exterior" class="img-fluid rounded"></div>
                    <div class="col-6"><img src="{{ asset('assets_front/images/about/about-2.jpg') }}" alt="Hotel Interior" class="img-fluid rounded"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light services-section">
    <div class="container">
        <div class="text-center mb-5">
            <h5 class="text-uppercase fw-medium small d-block mb-2" style="color:#caa566; letter-spacing:2px;">What We Do</h5>
            <h2 class="display-5 fw-semibold text-dark">Discover Our Services</h2>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-4">
            <div class="service-item text-center p-4" style="flex: 1 1 300px; max-width: 300px;">
                <i class="fas fa-car service-icon mb-3"></i>
                <h4 class="fw-semibold mb-3">Travel Plan</h4>
                <p class="text-secondary">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
            <div class="service-item text-center p-4" style="flex: 1 1 300px; max-width: 300px;">
                <i class="fas fa-utensils service-icon mb-3"></i>
                <h4 class="fw-semibold mb-3">Fine Dining</h4>
                <p class="text-secondary">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
            <div class="service-item text-center p-4" style="flex: 1 1 300px; max-width: 300px;">
                <i class="fas fa-spa service-icon mb-3"></i>
                <h4 class="fw-semibold mb-3">Relaxing Spa</h4>
                <p class="text-secondary">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
        </div>
    </div>
</section>
@endsection
