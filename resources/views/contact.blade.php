@extends('layouts.app')

@section('title', 'Contact Us - BCMAC Church')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endpush
@section('content')

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session("success") }}',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif


<section class="contact-hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Get in Touch</h1>
            <p class="hero-subtitle">We'd love to hear from you. Reach out to us for any questions or prayer requests.</p>
        </div>
    </div>
</section>

<section class="section contact-section">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Form -->
            <div class="contact-form-wrapper">
                <div class="form-header">
                    <i class="fas fa-envelope-open"></i>
                    <h3>Send Us a Message</h3>
                    <p>Fill out the form below and we'll get back to you as soon as possible.</p>
                </div>
                
                <form action="{{ route('contact.store') }}" method="POST" class="modern-form">
                    @csrf
                    <div class="form-group">
                        <label for="name">
                            <i class="fas fa-user"></i>
                            Full Name *
                        </label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i>
                            Email Address *
                        </label>
                        <input type="email" id="email" name="email" placeholder="your.email@example.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">
                            <i class="fas fa-phone"></i>
                            Phone Number
                        </label>
                        <input type="text" id="phone" name="phone" placeholder="+63 912 345 6789">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">
                            <i class="fas fa-comment-dots"></i>
                            Your Message *
                        </label>
                        <textarea id="message" name="message" rows="6" placeholder="How can we help you?" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="fas fa-paper-plane"></i>
                        Send Message
                    </button>
                </form>
            </div>
            
            <!-- Contact Information -->
            <div class="contact-info-wrapper">
                <div class="info-header">
                    <i class="fas fa-info-circle"></i>
                    <h3>Contact Information</h3>
                    <p>Here's how you can reach us directly.</p>
                </div>
                
                <div class="info-cards">
                    <div class="info-card">
                        <div class="icon-wrapper email-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h4>Email</h4>
                            <p>{{ $settings['email']->value ?? 'info@bcmac.com' }}</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="icon-wrapper phone-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <h4>Phone</h4>
                            <p>{{ $settings['phone']->value ?? '+63 912 345 6789' }}</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="icon-wrapper location-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Address</h4>
                            <p>{{ $settings['address']->value ?? 'Bantog, San Miguel, Bulacan, Philippines' }}</p>
                        </div>
                    </div>
                    
                    <div class="info-card schedule-card">
                        <div class="icon-wrapper schedule-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h4>Service Schedule</h4>
                            <div class="schedule-details">
                                <div class="schedule-item">
                                    <i class="fas fa-calendar-day"></i>
                                    <div>
                                        <strong>Sunday Worship</strong>
                                        <span>8:00 AM</span>
                                    </div>
                                </div>
                                <div class="schedule-item">
                                    <i class="fas fa-calendar-week"></i>
                                    <div>
                                        <strong>Prayer Meeting</strong>
                                        <span>Wednesday 7:00 PM</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Google Maps Section -->
        <div class="map-section">
            <div class="map-header">
                <i class="fas fa-map-marked-alt"></i>
                <h3>Find Us Here</h3>
                <p>Located in Bantog, San Miguel, Bulacan</p>
            </div>
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3850.0157290162715!2d120.95269067515271!3d15.212305585349789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33971e923c074ccb%3A0x6fcd023e130b7853!2sBantog%20Christian%20and%20Missionary%20Alliance%20Church!5e0!3m2!1sen!2sph!4v1761635676131!5m2!1sen!2sph" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush