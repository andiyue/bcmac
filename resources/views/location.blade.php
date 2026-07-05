@extends('layouts.app')

@section('title', 'Location - BCMAC Church')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/location.css') }}">
@endpush
@section('content')

<!-- Hero Section -->
<section class="location-hero">
    <div class="location-hero-content">
        <div class="location-hero-icon">
            <i class="fas fa-map-marker-alt"></i>
        </div>
        <h1>Find Us</h1>
        <p>Come visit us and experience worship together</p>
    </div>
</section>

<!-- Main Location Info -->
<section class="location-info-section">
    <div class="container">
        <div class="location-grid">
            <!-- Map Section -->
            <div class="map-container">
                <div class="map-header">
                    <h2><i class="fas fa-location-dot"></i> Our Location</h2>
                    <p class="address-text">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $settings['address']->value ?? 'Bantog, San Miguel, Bulacan Philippines' }}
                    </p>
                </div>
                
                <div class="map-placeholder">
                    <div class="map-illustration">
                        <div class="map-pin">
                            <i class="fas fa-church"></i>
                        </div>
                        <div class="map-circles">
                            <div class="map-circle"></div>
                            <div class="map-circle"></div>
                            <div class="map-circle"></div>
                        </div>
                    </div>
                    <p class="map-coming-soon">Interactive Map Coming Soon</p>
                    <a href="https://maps.google.com/?q={{ urlencode($settings['address']->value ?? 'Bantog, San Miguel, Bulacan Philippines') }}" 
                       target="_blank" 
                       class="btn-map">
                        <i class="fab fa-google"></i>
                        Open in Google Maps
                    </a>
                </div>
                
                <!-- Quick Actions -->
                <div class="quick-actions">
                    <a href="https://maps.google.com/?q={{ urlencode($settings['address']->value ?? 'Bantog, San Miguel, Bulacan Philippines') }}" 
                       target="_blank" 
                       class="action-btn">
                        <i class="fas fa-directions"></i>
                        <span>Get Directions</span>
                    </a>
                    <a href="tel:{{ $settings['phone']->value ?? '' }}" 
                       class="action-btn">
                        <i class="fas fa-phone"></i>
                        <span>Call Us</span>
                    </a>
                    <button onclick="shareLocation()" class="action-btn">
                        <i class="fas fa-share-alt"></i>
                        <span>Share Location</span>
                    </button>
                </div>
            </div>
            
            <!-- Contact Info Sidebar -->
            <div class="contact-sidebar">
                <div class="sidebar-card">
                    <div class="sidebar-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h3>Contact Information</h3>
                    
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <span class="contact-label">Address</span>
                            <span class="contact-value">{{ $settings['address']->value ?? 'Bantog, San Miguel, Bulacan Philippines' }}</span>
                        </div>
                    </div>
                    
                    @if(isset($settings['phone']))
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <span class="contact-label">Phone</span>
                            <span class="contact-value">{{ $settings['phone']->value }}</span>
                        </div>
                    </div>
                    @endif
                    
                    @if(isset($settings['email']))
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <span class="contact-label">Email</span>
                            <span class="contact-value">{{ $settings['email']->value }}</span>
                        </div>
                    </div>
                    @endif
                    
                    <a href="{{ route('contact') }}" class="btn-contact-full">
                        <i class="fas fa-paper-plane"></i>
                        Send Us a Message
                    </a>
                </div>
                
                <!-- Transportation Tips -->
                <div class="sidebar-card tips-card">
                    <div class="sidebar-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3>Getting Here</h3>
                    <ul class="tips-list">
                        <li>
                            <i class="fas fa-bus"></i>
                            <span>Public transport available nearby</span>
                        </li>
                        <li>
                            <i class="fas fa-parking"></i>
                            <span>Parking space available</span>
                        </li>
                        <li>
                            <i class="fas fa-wheelchair"></i>
                            <span>Wheelchair accessible</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Service Times Section -->
<section class="service-times-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label">WORSHIP WITH US</span>
            <h2 class="section-title">Service Times</h2>
            <p class="section-description">
                Join us for worship, prayer, and fellowship
            </p>
        </div>
        
        <div class="service-grid">
            <div class="service-card featured">
                <div class="service-badge">Main Service</div>
                <div class="service-icon">
                    <i class="fas fa-church"></i>
                </div>
                <h3>Sunday Worship</h3>
                <div class="service-time">
                    <i class="fas fa-clock"></i>
                    <span>Every Sunday at 9:00 AM</span>
                </div>
                <p class="service-description">
                    Join us for our main worship service featuring inspiring messages, 
                    worship music, and fellowship.
                </p>
                <div class="service-duration">
                    <i class="fas fa-hourglass-half"></i>
                    <span>Duration: ~2 hours</span>
                </div>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-praying-hands"></i>
                </div>
                <h3>Prayer Meeting</h3>
                <div class="service-time">
                    <i class="fas fa-clock"></i>
                    <span>Every Wednesday at 7:00 PM</span>
                </div>
                <p class="service-description">
                    Come together in prayer and intercession for our church, 
                    community, and personal needs.
                </p>
                <div class="service-duration">
                    <i class="fas fa-hourglass-half"></i>
                    <span>Duration: ~1.5 hours</span>
                </div>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-book-bible"></i>
                </div>
                <h3>Bible Study</h3>
                <div class="service-time">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Schedule varies</span>
                </div>
                <p class="service-description">
                    Dive deeper into God's Word through interactive Bible study 
                    and group discussions.
                </p>
                <a href="{{ route('contact') }}" class="service-link">
                    <i class="fas fa-info-circle"></i>
                    Contact us for schedule
                </a>
            </div>
        </div>
        
        <!-- Special Note -->
        <div class="service-note">
            <i class="fas fa-bell"></i>
            <p>
                <strong>First-time visitor?</strong> 
                We'd love to welcome you! Arrive 15 minutes early and our greeters will help you feel at home.
            </p>
        </div>
    </div>
</section>

<!-- What to Expect Section -->
<section class="expect-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label">FIRST TIME?</span>
            <h2 class="section-title">What to Expect</h2>
        </div>
        
        <div class="expect-grid">
            <div class="expect-card">
                <div class="expect-number">1</div>
                <div class="expect-icon">
                    <i class="fas fa-door-open"></i>
                </div>
                <h3>Warm Welcome</h3>
                <p>Our greeters will welcome you at the entrance and help you find your way around.</p>
            </div>
            
            <div class="expect-card">
                <div class="expect-number">2</div>
                <div class="expect-icon">
                    <i class="fas fa-music"></i>
                </div>
                <h3>Worship & Music</h3>
                <p>Experience uplifting worship with contemporary and traditional songs of praise.</p>
            </div>
            
            <div class="expect-card">
                <div class="expect-number">3</div>
                <div class="expect-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3>Biblical Teaching</h3>
                <p>Listen to practical, life-changing messages from God's Word.</p>
            </div>
            
            <div class="expect-card">
                <div class="expect-number">4</div>
                <div class="expect-icon">
                    <i class="fas fa-coffee"></i>
                </div>
                <h3>Fellowship</h3>
                <p>Stay after the service for refreshments and connect with our community.</p>
            </div>
        </div>
        
        <div class="expect-cta">
            <p>Have questions about visiting? We're here to help!</p>
            <a href="{{ route('contact') }}" class="btn-expect">
                <i class="fas fa-comments"></i>
                Contact Us
            </a>
        </div>
    </div>
</section>

<!-- Virtual Visit Option -->
<section class="virtual-section">
    <div class="container">
        <div class="virtual-card">
            <div class="virtual-content">
                <div class="virtual-icon">
                    <i class="fas fa-video"></i>
                </div>
                <h2>Can't Make It In Person?</h2>
                <p>Join us online! Watch our live stream or catch up on previous services.</p>
                <div class="virtual-buttons">
                    <a href="{{ route('sermons') }}" class="btn-virtual-primary">
                        <i class="fas fa-play-circle"></i>
                        Watch Sermons
                    </a>
                    <a href="{{ route('contact') }}" class="btn-virtual-secondary">
                        <i class="fas fa-info-circle"></i>
                        Live Stream Info
                    </a>
                </div>
            </div>
            <div class="virtual-decoration">
                <i class="fas fa-laptop"></i>
            </div>
        </div>
    </div>
</section>

<script>
// Share Location Function
function shareLocation() {
    const address = "{{ $settings['address']->value ?? 'Bantog, San Miguel, Bulacan Philippines' }}";
    const churchName = "BCMAC Church";
    const url = "https://maps.google.com/?q=" + encodeURIComponent(address);
    
    if (navigator.share) {
        navigator.share({
            title: churchName,
            text: `Visit us at ${churchName}`,
            url: url
        })
        .then(() => console.log('Shared successfully'))
        .catch((error) => console.log('Error sharing:', error));
    } else {
        const tempInput = document.createElement('input');
        tempInput.value = `${churchName}\n${address}\n${url}`;
        document.body.appendChild(tempInput);
        tempInput.select();
        
        try {
            document.execCommand('copy');
            alert('Location details copied to clipboard!');
        } catch (err) {
            alert('Unable to share. Please copy manually:\n' + tempInput.value);
        }
        
        document.body.removeChild(tempInput);
    }
}

// Smooth scroll to sections
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
});

// Add loading state for external links
document.addEventListener('DOMContentLoaded', function() {
    const externalLinks = document.querySelectorAll('a[target="_blank"]');
    
    externalLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const icon = this.querySelector('i');
            if (icon && icon.classList.contains('fa-directions')) {
                icon.classList.remove('fa-directions');
                icon.classList.add('fa-spinner', 'fa-spin');
                
                setTimeout(() => {
                    icon.classList.remove('fa-spinner', 'fa-spin');
                    icon.classList.add('fa-directions');
                }, 2000);
            }
        });
    });
});

// Animate elements on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.addEventListener('DOMContentLoaded', function() {
    const animatedElements = document.querySelectorAll('.service-card, .expect-card, .sidebar-card');
    
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});
</script>

@endsection