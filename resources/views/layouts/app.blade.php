<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BCMAC Church')</title>
    @yield('meta')
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-removebg-preview.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-removebg-preview.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Georgia&family=Lora:wght@400;700&family=Merriweather:wght@400;700&family=Montserrat:wght@500;700&family=Open+Sans:wght@400;700&family=Playfair+Display:wght@400;700&family=Poppins:wght@400;600&family=Roboto+Slab:wght@400;700&display=swap"
        rel="stylesheet">

</head>

<body>
    <!-- Beautiful Loading Screen -->
    <div class="page-loader">
        <div class="loader-content">
            <div class="loader-logo">
                <img src="{{ asset('images/logo-removebg-preview.png') }}" alt="BCMAC Logo"
                    style="width: 60px; height: auto; filter: brightness(0);">
            </div>
            <h2 class="loader-text">BCMAC Church</h2>
            <div class="loader-spinner"></div>
        </div>
    </div>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('home') }}" class="navbar-brand">
                <img src="{{ asset('images/logo-removebg-preview.png') }}" alt="BCMAC Logo" class="navbar-logo">
                <span class="navbar-brand-text">BCMAC Church</span>
            </a>

            <ul class="navbar-nav">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                </li>
                <li><a href="{{ route('ministries') }}"
                        class="{{ request()->routeIs('ministries') ? 'active' : '' }}">Ministries</a></li>
                <li><a href="{{ route('events') }}"
                        class="{{ request()->routeIs('events') ? 'active' : '' }}">Events</a></li>
                <li><a href="{{ route('sermons') }}"
                        class="{{ request()->routeIs('sermons') ? 'active' : '' }}">Sermons</a></li>
                <li><a href="{{ route('devotionals') }}"
                        class="{{ request()->routeIs('devotionals') ? 'active' : '' }}">Devotionals</a></li>
                <!-- <li><a href="{{ route('gallery') }}"
                        class="{{ request()->routeIs('gallery*') ? 'active' : '' }}">Gallery</a></li> -->
                <li><a href="{{ route('give') }}" class="{{ request()->routeIs('give') ? 'active' : '' }}">Give</a></li>
                <li><a href="{{ route('prayer-requests') }}"
                        class="{{ request()->routeIs('prayer-requests') ? 'active' : '' }}">Prayer</a></li>
            </ul>

            <a href="{{ route('contact') }}" class="navbar-cta">Contact</a>

            <button class="mobile-menu-button" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Main Content -->
    <main>


        @yield('content')
    </main>

 <!-- Footer -->
<footer class="footer">
    <div class="container">
        <!-- Main Footer Content -->
        <div class="footer-content">
            <!-- About Section -->
            <div class="footer-section about-section">
                <div class="footer-logo">
                    <i class="fas fa-church"></i>
                </div>
                <h3>BCMAC Church</h3>
                <p class="footer-tagline">Building Communities, Making a Change</p>
                <p class="footer-description">Connecting hearts, transforming lives, and sharing God's love with our community and beyond through faith, fellowship, and service.</p>
                
                <!-- Social Media -->
                <div class="footer-social">
                    <a href="https://www.facebook.com/bcmacphil" target="_blank" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.youtube.com/@YourChannelName" target="_blank" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="https://www.instagram.com/bcmacphil" target="_blank" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://twitter.com/bcmacphil" target="_blank" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="{{ route('about') }}"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    <li><a href="{{ route('ministries') }}"><i class="fas fa-chevron-right"></i> Ministries</a></li>
                    <li><a href="{{ route('events') }}"><i class="fas fa-chevron-right"></i> Events</a></li>
                    <li><a href="{{ route('sermons') }}"><i class="fas fa-chevron-right"></i> Sermons</a></li>
                    <li><a href="{{ route('devotionals') }}"><i class="fas fa-chevron-right"></i> Devotionals</a></li>
                    <li><a href="{{ route('contact') }}"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
                </ul>
            </div>

            <!-- Services & Schedule -->
            <div class="footer-section">
                <h3>Service Times</h3>
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-sun"></i>
                    </div>
                    <div class="service-info">
                        <h4>Sunday Worship</h4>
                        <p>8:00 AM - 10:00 AM</p>
                    </div>
                </div>
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-praying-hands"></i>
                    </div>
                    <div class="service-info">
                        <h4>Prayer Meeting</h4>
                        <p>Wednesday 7:00 PM</p>
                    </div>
                </div>
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="service-info">
                        <h4>Bible Study</h4>
                        <p>Friday 6:00 PM</p>
                    </div>
                </div>
                <a href="{{ route('location') }}" class="footer-cta">
                    <i class="fas fa-map-marker-alt"></i> Find Our Location
                </a>
            </div>

            <!-- Contact Information -->
            <div class="footer-section">
                <h3>Get In Touch</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Address</h4>
                            <p>San Ildefonso, Bulacan<br>Philippines 3010</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Email</h4>
                            <p><a href="mailto:bcmacchurch@gmail.com">bcmacchurch@gmail.com</a></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Phone</h4>
                            <p><a href="tel:+639123456789">+63 912 345 6789</a></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Office Hours</h4>
                            <p>Mon - Fri: 9:00 AM - 5:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</footer>

    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>