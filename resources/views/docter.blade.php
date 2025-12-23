@extends('layouts.app')

@section('content')

<!-- Page Header -->
<section class="hero-section" style="padding: 3rem 0;">
    <div class="container">
        <div class="text-center">
            <h1 class="mb-3">Our Doctors</h1>
            <p class="lead">Meet our experienced healthcare professionals</p>
        </div>
    </div>
</section>

<!-- Doctors Section -->
<section class="section">
    <div class="container">
        <div class="row">
            <!-- Doctor Card 1 -->
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-md fa-5x text-primary"></i>
                        </div>
                        <h5 class="card-title">Dr. John Smith</h5>
                        <p class="text-muted mb-2">Cardiologist</p>
                        <p class="card-text small mb-3">15+ years of experience in cardiology and cardiovascular surgery. Specialist in heart disease treatment and prevention.</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="#" class="btn btn-sm btn-primary">Contact</a>
                            <a href="#" class="btn btn-sm btn-outline-primary">Profile</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doctor Card 2 -->
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-md fa-5x text-primary"></i>
                        </div>
                        <h5 class="card-title">Dr. Sarah Johnson</h5>
                        <p class="text-muted mb-2">Neurologist</p>
                        <p class="card-text small mb-3">12+ years of experience in neurology and neurological disorders. Expert in brain and nervous system diseases.</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="#" class="btn btn-sm btn-primary">Contact</a>
                            <a href="#" class="btn btn-sm btn-outline-primary">Profile</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doctor Card 3 -->
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-md fa-5x text-primary"></i>
                        </div>
                        <h5 class="card-title">Dr. Michael Brown</h5>
                        <p class="text-muted mb-2">Orthopedic Surgeon</p>
                        <p class="card-text small mb-3">18+ years of experience in orthopedic surgery and joint care. Specialist in sports medicine.</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="#" class="btn btn-sm btn-primary">Contact</a>
                            <a href="#" class="btn btn-sm btn-outline-primary">Profile</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doctor Card 4 -->
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-md fa-5x text-primary"></i>
                        </div>
                        <h5 class="card-title">Dr. Emily Davis</h5>
                        <p class="text-muted mb-2">Pediatrician</p>
                        <p class="card-text small mb-3">10+ years of experience in pediatric care. Specialist in child health and development.</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="#" class="btn btn-sm btn-primary">Contact</a>
                            <a href="#" class="btn btn-sm btn-outline-primary">Profile</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doctor Card 5 -->
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-md fa-5x text-primary"></i>
                        </div>
                        <h5 class="card-title">Dr. Robert Wilson</h5>
                        <p class="text-muted mb-2">General Surgeon</p>
                        <p class="card-text small mb-3">20+ years of experience in general surgery. Specialist in abdominal and laparoscopic surgery.</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="#" class="btn btn-sm btn-primary">Contact</a>
                            <a href="#" class="btn btn-sm btn-outline-primary">Profile</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doctor Card 6 -->
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-md fa-5x text-primary"></i>
                        </div>
                        <h5 class="card-title">Dr. Lisa Anderson</h5>
                        <p class="text-muted mb-2">Dentist</p>
                        <p class="card-text small mb-3">8+ years of experience in dentistry. Specialist in cosmetic and restorative dental care.</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="#" class="btn btn-sm btn-primary">Contact</a>
                            <a href="#" class="btn btn-sm btn-outline-primary">Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4" style="color: white;">Book an Appointment</h2>
        <p class="lead mb-4">Schedule a consultation with our expert doctors</p>
        <a href="{{ url('book_appointment') }}" class="btn btn-light">Book Now</a>
    </div>
</section>

@endsection
