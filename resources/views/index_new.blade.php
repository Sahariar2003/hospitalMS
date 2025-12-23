@extends('layouts.app')
@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="mb-4">Welcome to Hospital Management System</h1>
                <p class="lead mb-4">Providing comprehensive healthcare services with modern facilities and expert medical professionals.</p>
                <div class="d-flex gap-3">
                    <a href="#services" class="btn btn-primary">Explore Services</a>
                    <a href="{{ url('contact') }}" class="btn btn-outline-light">Contact Us</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <i class="fas fa-hospital fa-10x" style="color: rgba(255,255,255,0.1)"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="info-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="info-box">
                    <i class="fas fa-ambulance"></i>
                    <h5>Emergency Services</h5>
                    <p>24/7 Emergency care available for urgent medical needs with experienced emergency staff.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="info-box">
                    <i class="fas fa-clock"></i>
                    <h5>Working Hours</h5>
                    <p>Monday - Friday: 8:00 AM - 6:00 PM<br>Saturday: 8:00 AM - 4:00 PM<br>Sunday: 9:00 AM - 1:00 PM</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="info-box">
                    <i class="fas fa-stethoscope"></i>
                    <h5>Expert Care</h5>
                    <p>Highly qualified doctors and healthcare professionals dedicated to your well-being.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section" id="services">
    <div class="container">
        <h2 class="section-title mb-2">Our Services</h2>
        <p class="section-subtitle">Comprehensive healthcare solutions for the entire family</p>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-heartbeat fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Cardiology</h5>
                        <p class="card-text">Advanced heart care and cardiovascular services with modern diagnostic equipment.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-brain fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Neurology</h5>
                        <p class="card-text">Specialized treatment for neurological conditions with expert neurologists.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-bone fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Orthopedics</h5>
                        <p class="card-text">Complete orthopedic care for bone, joint and muscle conditions.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-tooth fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Dentistry</h5>
                        <p class="card-text">Professional dental services for preventive and cosmetic care.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-baby fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Pediatrics</h5>
                        <p class="card-text">Specialized healthcare for infants, children and adolescents.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <i class="fas fa-user-md fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">General Practice</h5>
                        <p class="card-text">Comprehensive general medical services for the whole family.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Doctors Section -->
<section class="section bg-light">
    <div class="container">
        <h2 class="section-title mb-2">Our Doctors</h2>
        <p class="section-subtitle">Meet our experienced healthcare professionals</p>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-md fa-5x text-primary"></i>
                        </div>
                        <h5 class="card-title">Dr. John Smith</h5>
                        <p class="text-muted">Cardiologist</p>
                        <p class="card-text small">15+ years of experience in cardiology and cardiovascular surgery.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-md fa-5x text-primary"></i>
                        </div>
                        <h5 class="card-title">Dr. Sarah Johnson</h5>
                        <p class="text-muted">Neurologist</p>
                        <p class="card-text small">12+ years of experience in neurology and neurological disorders.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-md fa-5x text-primary"></i>
                        </div>
                        <h5 class="card-title">Dr. Michael Brown</h5>
                        <p class="text-muted">Orthopedic Surgeon</p>
                        <p class="card-text small">18+ years of experience in orthopedic surgery and joint care.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="{{ url('docters') }}" class="btn btn-primary">View All Doctors</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4" style="color: white;">Need Medical Assistance?</h2>
        <p class="lead mb-4">Book an appointment with our specialists today</p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="{{ url('book_apiontment') }}" class="btn btn-light">Book Appointment</a>
            <a href="{{ url('contact') }}" class="btn btn-outline-light">Get in Touch</a>
        </div>
    </div>
</section>
