@extends('layouts.main')

@section('title', 'Contact')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h1 class="display-5 fw-semibold">Get in Touch</h1>
                <p class="text-secondary fs-6 lh-lg">If you have any questions or want to book a stay, our team is ready to help. Fill out the form and we will respond as soon as possible.</p>
                <ul class="list-unstyled text-secondary">
                    <li class="mb-3"><i class="fas fa-map-marker-alt me-2 text-warning"></i> 123 Luxury Street, Los Angeles</li>
                    <li class="mb-3"><i class="fas fa-phone me-2 text-warning"></i> (12) 345 67890</li>
                    <li class="mb-3"><i class="fas fa-envelope me-2 text-warning"></i> info.colorlib@gmail.com</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm p-4">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" placeholder="Your Name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="Your Email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="5" placeholder="Your Message"></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning-custom w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
