@extends('layouts.app')

@section('content')

<!-- Page Header -->
<section class="hero-section" style="padding: 3rem 0;">
    <div class="container">
        <div class="text-center">
            <h1 class="mb-3">Our Services</h1>
            <p class="lead">Comprehensive healthcare solutions and specialized medical services</p>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-heartbeat fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Cardiology</h5>
                        <p class="card-text">Advanced heart care and cardiovascular services with state-of-the-art diagnostic equipment.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-brain fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Neurology</h5>
                        <p class="card-text">Specialized treatment for neurological conditions with expert neurologists and modern equipment.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-bone fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Orthopedics</h5>
                        <p class="card-text">Complete orthopedic care for bone, joint and muscle conditions with latest surgical techniques.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-tooth fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Dentistry</h5>
                        <p class="card-text">Professional dental services for preventive care, cosmetic treatments and emergency procedures.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-baby fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Pediatrics</h5>
                        <p class="card-text">Specialized healthcare for infants, children and adolescents with compassionate care.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-stethoscope fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">General Practice</h5>
                        <p class="card-text">Comprehensive general medical services for primary care and health management.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-x-ray fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Radiology</h5>
                        <p class="card-text">Advanced imaging services including X-ray, CT scans and ultrasound diagnostics.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-flask fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Laboratory</h5>
                        <p class="card-text">Comprehensive laboratory testing with quick and accurate results for patient care.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4" style="color: white;">Schedule Your Appointment Today</h2>
        <p class="lead mb-4">Get expert medical care from our specialized physicians</p>
        <a href="{{ url('book_appointment') }}" class="btn btn-light">Book Appointment</a>
    </div>
</section>

@endsection
