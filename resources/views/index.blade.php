@extends('layouts.app')
@section('content')

<!-- Hero Section -->
<section class="hero-section position-relative overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-white">
                <div class="hero-content">
                    <span class="badge bg-light text-primary mb-3 px-3 py-2">🏥 Healthcare Excellence</span>
                    <h1 class="display-4 fw-bold mb-4" style="font-size: 3.5rem; line-height: 1.2;">
                        Advanced <span class="text-warning">Healthcare</span> Solutions
                    </h1>
                    <p class="lead mb-4 fs-5" style="opacity: 0.9;">
                        Experience world-class medical care with cutting-edge technology, compassionate staff, and personalized treatment plans designed for your well-being.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#services" class="btn btn-warning btn-lg px-4 py-3 fw-bold">
                            <i class="fas fa-stethoscope me-2"></i>Explore Services
                        </a>
                        <a href="{{ url('book_appointment') }}" class="btn btn-outline-light btn-lg px-4 py-3 fw-bold">
                            <i class="fas fa-calendar-check me-2"></i>Book Appointment
                        </a>
                    </div>
                    <div class="mt-4">
                        <small class="text-light opacity-75">
                            <i class="fas fa-phone me-2"></i>Emergency: +880 (157) 0211-594 |
                            <i class="fas fa-clock me-2 ms-3"></i>24/7 Available
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <div class="hero-image text-center position-relative">
                    <div class="floating-elements">
                        <div class="floating-card card shadow-sm position-absolute" style="top: 10%; right: -10%; background: white;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success rounded-circle p-2 me-3">
                                        <i class="fas fa-heartbeat text-white"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">98% Success Rate</h6>
                                        <small class="text-muted">Patient Recovery</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="floating-card card shadow-sm position-absolute" style="bottom: 10%; left: -10%; background: white;">
                            <div class="card-body p-2">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary rounded-circle p-2 me-3">
                                        <i class="fas fa-user-md text-white"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-3">50+ Specialists</h6>
                                        <small class="text-muted">Expert Doctors</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-shape"></div>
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
<section class="services-section py-5" id="services" style="background: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title display-4 fw-bold mb-3">Our Medical Services</h2>
            <p class="section-subtitle lead text-muted fs-5">Comprehensive healthcare solutions for the entire family with cutting-edge technology and compassionate care</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="service-icon mb-4">
                            <div class="icon-circle bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-heartbeat fa-2x text-danger"></i>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3">Cardiology</h5>
                        <p class="card-text text-muted">Advanced heart care and cardiovascular services with modern diagnostic equipment, angioplasty, and cardiac surgery.</p>
                        <a href="#" class="btn btn-outline-danger mt-3">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="service-icon mb-4">
                            <div class="icon-circle bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-brain fa-2x text-primary"></i>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3">Neurology</h5>
                        <p class="card-text text-muted">Specialized treatment for neurological conditions with expert neurologists, MRI, CT scans, and rehabilitation services.</p>
                        <a href="#" class="btn btn-outline-primary mt-3">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="service-icon mb-4">
                            <div class="icon-circle bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-bone fa-2x text-warning"></i>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3">Orthopedics</h5>
                        <p class="card-text text-muted">Complete orthopedic care for bone, joint and muscle conditions with minimally invasive surgery and rehabilitation.</p>
                        <a href="#" class="btn btn-outline-warning mt-3">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="service-icon mb-4">
                            <div class="icon-circle bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-tooth fa-2x text-info"></i>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3">Dentistry</h5>
                        <p class="card-text text-muted">Professional dental services for preventive and cosmetic care with modern equipment and sedation dentistry.</p>
                        <a href="#" class="btn btn-outline-info mt-3">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="service-icon mb-4">
                            <div class="icon-circle bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-baby fa-2x text-success"></i>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3">Pediatrics</h5>
                        <p class="card-text text-muted">Specialized healthcare for infants, children and adolescents with child-friendly environment and vaccination services.</p>
                        <a href="#" class="btn btn-outline-success mt-3">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4 text-center">
                        <div class="service-icon mb-4">
                            <div class="icon-circle bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-user-md fa-2x text-secondary"></i>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3">General Practice</h5>
                        <p class="card-text text-muted">Comprehensive general medical services for the whole family with preventive care and health screenings.</p>
                        <a href="#" class="btn btn-outline-secondary mt-3">Learn More</a>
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
<section class="cta-section py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="container text-center position-relative">
        <div class="cta-content">
            <h2 class="display-4 fw-bold mb-4">Ready to Get Started?</h2>
            <p class="lead mb-5 fs-4" style="opacity: 0.9;">Take the first step towards better health. Book an appointment with our world-class medical professionals today.</p>
            <div class="d-flex gap-4 justify-content-center flex-wrap">
                <a href="{{ url('book_appointment') }}" class="btn btn-warning btn-lg px-5 py-3 fw-bold shadow-lg">
                    <i class="fas fa-calendar-check me-2"></i>Book Appointment
                </a>
                <a href="{{ url('contact') }}" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold shadow-lg">
                    <i class="fas fa-phone me-2"></i>Get in Touch
                </a>
            </div>
            <div class="mt-5 pt-4">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="cta-stat">
                            <h3 class="fw-bold mb-2">24/7</h3>
                            <p class="mb-0 opacity-75">Emergency Care</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="cta-stat">
                            <h3 class="fw-bold mb-2">50+</h3>
                            <p class="mb-0 opacity-75">Expert Doctors</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="cta-stat">
                            <h3 class="fw-bold mb-2">98%</h3>
                            <p class="mb-0 opacity-75">Patient Satisfaction</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="cta-shape position-absolute top-0 start-0 w-100 h-100" style="background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="0,0 1000,0 1000,60 0,100"/></svg>') no-repeat center bottom; background-size: cover;"></div>
</section>

@endsection
