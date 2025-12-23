@extends('layouts.app')

@section('content')

<!-- Page Header -->
<section class="hero-section" style="padding: 3rem 0;">
    <div class="container">
        <div class="text-center">
            <h1 class="mb-3">About Our Hospital</h1>
            <p class="lead">Leading healthcare provider committed to excellence</p>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <h2 class="mb-4">Who We Are</h2>
                <p class="mb-3">Our hospital is a leading healthcare institution dedicated to providing high-quality medical services to our community. With state-of-the-art facilities and a team of experienced healthcare professionals, we strive to deliver excellent patient care.</p>
                <p class="mb-3">We are committed to advancing medical science and improving patient outcomes through continuous innovation and professional excellence. Our mission is to provide accessible, affordable, and high-quality healthcare services to all segments of society.</p>
                <p>With modern infrastructure, experienced doctors, and compassionate nursing staff, we are equipped to handle a wide range of medical conditions and emergencies.</p>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <i class="fas fa-hospital fa-5x text-primary mb-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-bullseye fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Our Mission</h5>
                        <p class="card-text">To provide accessible and affordable healthcare services of the highest quality, improving the health and wellbeing of our patients and community.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-eye fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Our Vision</h5>
                        <p class="card-text">To be a leading healthcare provider recognized for excellence, innovation, and patient-centered care, serving our community with dedication and compassion.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="section">
    <div class="container">
        <h2 class="text-center mb-5">Our Core Values</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-heart fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Compassion</h5>
                        <p class="card-text">We treat every patient with empathy, respect, and dignity, understanding their medical and emotional needs.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-certificate fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Excellence</h5>
                        <p class="card-text">We maintain the highest standards of medical practice and continuously improve our services and facilities.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-handshake fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Integrity</h5>
                        <p class="card-text">We operate with transparency and honesty, prioritizing patient welfare and maintaining ethical standards.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4" style="color: white;">Experience Our Excellence</h2>
        <p class="lead mb-4">Visit our hospital and discover our commitment to your health</p>
        <a href="{{ url('contact') }}" class="btn btn-light">Contact Us Today</a>
    </div>
</section>

@endsection
