@extends('layouts.main')

@section('title', 'About Us')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <h1 class="display-5 fw-semibold">About Sona Luxury Hotel</h1>
                <p class="text-secondary fs-6 lh-lg">Sona Hotel provides premium hotel booking, curated travel experiences, and an elegant stay for families and business travelers. Our mission is to make your stay comfortable and memorable.</p>
                <ul class="list-unstyled text-secondary">
                    <li class="mb-3"><i class="fas fa-check-circle text-warning me-2"></i>Luxury rooms with modern amenities</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-warning me-2"></i>Fine dining and event services</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-warning me-2"></i>Customer support available 24/7</li>
                </ul>
                <a href="#" class="btn btn-warning-custom mt-3">Learn More</a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6"><img src="{{ asset('assets_front/images/about/about-1.jpg') }}" alt="About image" class="img-fluid rounded"></div>
                    <div class="col-6"><img src="{{ asset('assets_front/images/about/about-2.jpg') }}" alt="About image" class="img-fluid rounded"></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
