@extends('layouts.app')

@section('title', 'Home - BCMAC Church')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush
@section('content')

<style>
/* Animations */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translate(-50%, 0); }
    40% { transform: translate(-50%, -10px); }
    60% { transform: translate(-50%, -5px); }
}

/* Responsive Design */
@media (max-width: 992px) {
    .hero {
        height: auto !important;
        padding: 10rem 1rem;
    }
    .hero-content h1 {
        font-size: 2.5rem !important;
    }
    .hero-content p {
        font-size: 1.1rem !important;
    }
}

@media (max-width: 768px) {
    .hero-content {
        padding: 8rem;
    }
    .hero-content h1 {
        font-size: 2rem !important;
        line-height: 1.3;
    }
    .hero-content p {
        font-size: 1rem !important;
    }
    .btn-hero-primary, .btn-hero-secondary {
        width: 100%;
        text-align: center;
    }
}

@media (max-width: 576px) {
    .hero {
        height: auto !important;
        padding: 6rem 1rem;
    }
    .hero-content h1 {
        font-size: 1.8rem !important;
    }
    .hero-content p {
        font-size: 0.95rem !important;
    }
    .scroll-indicator {
        bottom: 1rem !important;
    }
}

</style>

<style>

/* --- MOBILE RESPONSIVE STYLES (Full-width cards & buttons) --- */
@media (max-width: 768px) {
    .sermons-section .container {
        padding-left: 10px;  /* reduce container padding */
        padding-right: 10px;
        max-width: 100%;      /* full width */
    }

    .sermons-section .card-grid {
        grid-template-columns: 1fr;
        justify-items: stretch; /* cards take full container width */
        gap: 1rem;
        width: 100%;
    }

    .sermons-section .sermon-card {
        width: 100%;         /* full width inside container */
        max-width: 100%;     /* override previous max-width */
        margin: 0 auto;
    }

    .sermons-section .card-body {
        padding: 1rem;
    }

    .sermons-section .sermon-meta {
        flex-direction: column;
        gap: 0.5rem;
    }

    .sermons-section .btn,
    .sermons-section .btn-outline {
        width: 100%;         /* full width button */
        max-width: 100%;
        margin: 0 auto;
    }

    .sermons-section .section-title {
        font-size: 1.8rem;
    }

    .sermons-section .section-description {
        font-size: 1rem;
    }
}

</style>

<style>

/* ✅ Mobile Responsiveness (Full-width cards inside container) */
@media (max-width: 768px) {
    .events-section .container {
        padding-left: 10px;  /* reduce container padding */
        padding-right: 10px;
        max-width: 100%;      /* full width */
    }

    .events-section .card-grid {
        grid-template-columns: 1fr;
        justify-items: stretch;
        gap: 1rem;
    }

    .events-section .event-card {
        width: 100%;
        max-width: 100%;
        margin: 0 auto;
    }

    .events-section .card-image-wrapper {
        width: 100%;
        height: auto;
    }

    .events-section .card-image {
        width: 100%;
        height: auto;
    }

    .events-section .btn-outline {
        display: inline-block;
        text-align: center;
        width: auto;
        margin: 0 auto;
    }
}

</style>



<!-- Hero Section -->
<section class="hero"
    style="
        position: relative;
        width: 100%;
        height: 100vh;
        background: url('{{ asset('images/images2.jpg') }}') center center/cover no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        font-family: 'Poppins', sans-serif;
    ">
    <!-- Dark Overlay -->
    <div style="
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.60);
        z-index: 1;
        backdrop-filter: blur(1px);
    "></div>

    <!-- Animated Particles Background (Optional) -->
    <div class="hero-particles" style="
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        z-index: 1;
        overflow: hidden;
    ">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <!-- Hero Content -->
    <div class="hero-content" style="z-index: 2; max-width: 1500px; padding: 2rem; text-shadow: 0 4px 10px rgba(0,0,0,0.6); animation: fadeInUp 1s ease;">
        <div class="hero-badge" style="
            display: inline-block;
            background: rgba(244, 208, 63, 0.2);
            border: 2px solid #f4d03f;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            margin-bottom: 1.5rem;
            font-weight: 600;
            letter-spacing: 2px;
            font-size: 0.9rem;
        ">
            WELCOME HOME
        </div>
        <h1 style="
            font-family: 'Poppins', sans-serif;
            font-size: clamp(2.5rem, 5vw, 4.2rem);
            font-weight: 800;
            margin-bottom: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            line-height: 1.2;
            color: #fff;
            text-shadow: 0 4px 10px rgba(0,0,0,0.6);
        ">
            BANTOG CHRISTIAN MISSIONARY ALLIANCE CHURCH
        </h1>
        <p style="
            font-size: clamp(1.1rem, 2vw, 1.5rem);
            font-weight: 300;
            margin-bottom: 2.5rem;
            color: #ffffff;
            line-height: 1.6;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        ">
            We are a family of churches founded and built on the Gospel of Jesus Christ.
        </p>
        <div style="display: flex; justify-content: center; gap: 1.2rem; flex-wrap: wrap;">
            <a href="{{ route('about') }}" 
               class="btn-hero-primary">
               <i class="fas fa-church"></i> Who We Are
            </a>
            <a href="{{ route('contact') }}" 
               class="btn-hero-secondary">
               <i class="fas fa-envelope"></i> Get Connected
            </a>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="scroll-indicator" style="
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
        ">
            <i class="fas fa-chevron-down" style="font-size: 2rem; color: #f4d03f;"></i>
        </div>
    </div>
</section>


<!-- Verse of the Week -->
<section class="verse-section">
    <div class="container">
        <div class="verse-container">
            <!-- Section Label -->
            <div class="verse-label">
                <i class="fas fa-star"></i>
                VERSE OF THE WEEK
                <i class="fas fa-star"></i>
            </div>

            <!-- Bible Icon -->
            <div class="verse-icon">
                <i class="fas fa-book-bible"></i>
            </div>
            
            <!-- Verse Content -->
            <div class="verse-content">
                @if($latestDevotional && $latestDevotional->scripture)
                    <div class="verse-text">
                        {{ $latestDevotional->scripture }}
                    </div>
                    @if($latestDevotional->scripture_reference)
                        <div class="verse-reference">
                            {{ $latestDevotional->scripture_reference }}
                        </div>
                    @endif
                @else
                    <div class="verse-text">
                        For I know the plans I have for you, declares the LORD, plans to prosper you and not to harm you, plans to give you hope and a future.
                    </div>
                    <div class="verse-reference">
                        Jeremiah 29:11
                    </div>
                @endif
            </div>
            
            <!-- Call to Action -->
            <div class="verse-action">
                <a href="{{ route('devotionals') }}" class="verse-btn">
                    Read Today's Devotional
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Welcome Section with Image -->
<section class="section welcome-section">
    <div class="container">
        <div class="welcome-grid">
            <div class="welcome-content">
                <span class="section-label">ABOUT US</span>
                <h2 class="section-title" style="text-align: left; margin-bottom: 1.5rem;">
                    Welcome to BCMAC Church
                </h2>
                <p class="welcome-text">
                    We're glad you're here! At BCMAC Church, we believe in creating a community where everyone belongs. 
                    Whether you're exploring faith for the first time or have been walking with Jesus for years, 
                    you'll find a home here.
                </p>
                <p class="welcome-text">
                    Our mission is to share the love of Christ, grow together in faith, and serve our community 
                    with compassion and purpose.
                </p>
                <div class="welcome-stats">
                    <div class="stat-item">
                        <div class="stat-number">20+</div>
                        <div class="stat-label">Years Serving</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Members</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">15+</div>
                        <div class="stat-label">Ministries</div>
                    </div>
                </div>
                <a href="{{ route('about') }}" class="btn btn-primary" style="margin-top: 1.5rem;">
                    <i class="fas fa-arrow-right"></i> Learn More About Us
                </a>
            </div>
            <div class="welcome-image">
                <img src="{{ asset('images/images.jpg') }}" alt="BCMAC Church" style="
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    border-radius: 12px;
                    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
                ">
            </div>
        </div>
    </div>
</section>

<!-- Quick Access Section -->
<section class="section quick-access-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label" style="background: #ffffff; color: #000000;">GET STARTED</span>
            <h2 class="section-title" style="color: white;">Explore Our Church</h2>
            <p class="section-description" style="color: rgba(255, 255, 255, 0.8); max-width: 700px;">
                Discover the many ways you can connect, grow, and serve with us. Whether you're new to faith or have been walking with Jesus for years, there's a place for you here.
            </p>
        </div>
        <div class="quick-access">
            <!-- Sermons Card -->
            <a href="{{ route('sermons') }}" class="quick-access-item">
                <div class="quick-icon">
                    <i class="fas fa-microphone-alt"></i>
                </div>
                <h3>Sermons</h3>
                <p>Watch our latest messages and sermon series. Get inspired by powerful biblical teaching that applies to your everyday life.</p>
                <span class="quick-badge">
                    <i class="fas fa-video"></i> New Every Sunday
                </span>
                <span class="quick-arrow">
                    <i class="fas fa-arrow-right"></i>
                </span>
            </a>

            <!-- Daily Bread Card -->
            <a href="{{ route('devotionals') }}" class="quick-access-item">
                <div class="quick-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3>Daily Bread</h3>
                <p>Start your day with God's Word. Access daily devotionals designed to deepen your faith and bring encouragement to your journey.</p>
                <span class="quick-badge">
                    <i class="fas fa-calendar-check"></i> Updated Daily
                </span>
                <span class="quick-arrow">
                    <i class="fas fa-arrow-right"></i>
                </span>
            </a>

            <!-- Ministries Card -->
            <a href="{{ route('ministries') }}" class="quick-access-item">
                <div class="quick-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Ministries</h3>
                <p>Find your place to serve and grow. Explore our various ministries for all ages and discover where God is calling you to make a difference.</p>
                <span class="quick-badge">
                    <i class="fas fa-hands-helping"></i> 15+ Active Groups
                </span>
                <span class="quick-arrow">
                    <i class="fas fa-arrow-right"></i>
                </span>
            </a>

            <!-- Give Card -->
            <a href="{{ route('give') }}" class="quick-access-item">
                <div class="quick-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Give</h3>
                <p>Support God's work through BCMAC Church. Your generosity helps us reach more people and make a lasting impact in our community.</p>
                <span class="quick-badge">
                    <i class="fas fa-shield-alt"></i> Secure & Easy
                </span>
                <span class="quick-arrow">
                    <i class="fas fa-arrow-right"></i>
                </span>
            </a>
        </div>
    </div>
</section>

<!-- Featured Events -->
<section class="section events-section" style="background: #ffffff;">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label">WHAT'S HAPPENING</span>
            <h2 class="section-title">Upcoming Events</h2>
            <p class="section-description">
                Join us for these exciting upcoming events and gatherings
            </p>
        </div>

        <div class="card-grid">
            @forelse($featuredEvents as $event)
                <div class="card event-card">
                    @if($event->banner)
                        <div class="card-image-wrapper">
                            <img src="{{ asset('storage/'.$event->banner) }}" alt="{{ $event->title }}" class="card-image">
                            <div class="card-date-badge">
                                <div class="date-month">{{ \Carbon\Carbon::parse($event->event_date)->format('M') }}</div>
                                <div class="date-day">{{ \Carbon\Carbon::parse($event->event_date)->format('d') }}</div>
                            </div>
                        </div>
                    @else
                        <div class="card-image-wrapper" style="height: 200px; background: black; display: flex; align-items: center; justify-content: center; color: white; position: relative;">
                            <i class="fas fa-calendar-alt" style="font-size: 4rem;"></i>
                            <div class="card-date-badge">
                                <div class="date-month">{{ \Carbon\Carbon::parse($event->event_date)->format('M') }}</div>
                                <div class="date-day">{{ \Carbon\Carbon::parse($event->event_date)->format('d') }}</div>
                            </div>
                        </div>
                    @endif

                    <div class="card-body">
                        <div class="card-category">
                            <i class="fas fa-calendar"></i> Event
                        </div>
                        <h3 class="card-title">{{ $event->title }}</h3>
                        <p class="card-text">{{ Str::limit($event->description, 100) }}</p>
                        <a href="{{ route('event.show', $event->id) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-arrow-right"></i> Learn More
                        </a>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>No upcoming events at the moment.</p>
                    <span>Check back soon for new events!</span>
                </div>
            @endforelse
        </div>

        @if($featuredEvents->count() > 0)
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('events') }}" class="btn btn-outline">
                    View All Events <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Latest Sermons -->
<section class="section sermons-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label">LATEST MESSAGES</span>
            <h2 class="section-title">Recent Sermons</h2>
            <p class="section-description">
                Catch up on our latest sermon series and messages
            </p>
        </div>
        <div class="card-grid">
            @forelse($latestSermons as $sermon)
            <div class="card sermon-card">
                @if($sermon->thumbnail)
                <div class="card-image-wrapper">
                    <img src="{{ asset('storage/'.$sermon->thumbnail) }}" alt="{{ $sermon->title }}" class="card-image">
                    <div class="play-overlay">
                        <i class="fas fa-play-circle"></i>
                    </div>
                </div>
                @else
                <div class="card-image-wrapper" style="height: 200px; background: black; display: flex; align-items: center; justify-content: center; color: white; position: relative;">
                    <i class="fas fa-microphone-alt" style="font-size: 4rem; "></i>
                    <div class="play-overlay">
                        <i class="fas fa-play-circle"></i>
                    </div>
                </div>
                @endif
                <div class="card-body">
                    <div class="card-category">
                        <i class="fas fa-microphone-alt"></i> Sermon
                    </div>
                    <h3 class="card-title">{{ $sermon->title }}</h3>
                    <div class="sermon-meta">
                        <span><i class="fas fa-user"></i> {{ $sermon->preacher }}</span>
                        <span><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($sermon->sermon_date)->format('M d, Y') }}</span>
                    </div>
                    <p class="card-text">{{ Str::limit($sermon->description, 100) }}</p>
                    <a href="{{ route('sermon.show', $sermon->id) }}" class="btn btn-primary btn-block">
                        <i class="fas fa-play"></i> Watch Now
                    </a>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <i class="fas fa-video-slash"></i>
                <p>No sermons available yet.</p>
                <span>New sermons coming soon!</span>
            </div>
            @endforelse
        </div>
        @if($latestSermons->count() > 0)
        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('sermons') }}" class="btn btn-outline">
                View All Sermons <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @endif
    </div>
</section>


<!-- Our Values Section - Full Width Image Grid -->
<section class="values-section-fullwidth">
    <div class="values-header">
        <h2 class="values-main-title">Our Core Values</h2>
    </div>
    
    <div class="values-image-grid">
        <!-- Row 1 -->
        <div class="value-image-item">
            <img src="{{ asset('images/sports.jpg') }}" alt="Make Him Famous" class="value-bg-image">
            <div class="value-overlay-content">
                <div class="value-label-vertical">MAKE HIM FAMOUS</div>
                <div class="value-main-text">
                    <h3>JESUS<br>IS OUR<br>MESSAGE</h3>
                </div>
            </div>
        </div>

        <div class="value-image-item">
            <img src="{{ asset('images/music.jpg') }}" alt="People Are Our Priority" class="value-bg-image">
            <div class="value-overlay-content">
                <div class="value-main-text centered">
                    <h3>PEOPLE<br>PEOPLE<br>PEOPLE<br>ARE OUR<br>PRIORITY</h3>
                </div>
            </div>
        </div>

        <div class="value-image-item">
            <img src="{{ asset('images/music.jpg') }}" alt="Family is Our Culture" class="value-bg-image">
            <div class="value-overlay-content">
                <div class="value-main-text centered">
                    <h3>FAMILY IS<br>OUR CULTURE</h3>
                </div>
            </div>
        </div>

        <div class="value-image-item">
            <img src="{{ asset('images/prayy.jpg') }}" alt="Humility is Our Posture" class="value-bg-image">
            <div class="value-overlay-content">
                <div class="value-label-vertical right">HUMILITY IS<br>OUR POSTURE</div>
                <div class="value-main-text centered">
                    <div class="value-circle-badge">
                        <span>HUMILITY</span>
                        <span class="small">LIFTING THINGS</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2 -->
        <div class="value-image-item">
            <img src="{{ asset('images/give.png') }}" alt="Vulnerability" class="value-bg-image">
            <div class="value-overlay-content">
                <div class="value-label-vertical right">VULNERABILITY IS OUR STRENGTH</div>
            </div>
        </div>

        <div class="value-image-item">
            <img src="{{ asset('images/event.jpeg') }}" alt="Prayer" class="value-bg-image">
            <div class="value-overlay-content">
                <div class="value-main-text">
                    <h3>PRAYER &<br>WORSHIP</h3>
                </div>
            </div>
        </div>

        <div class="value-image-item">
            <img src="{{ asset('images/children.jpg') }}" alt="Community" class="value-bg-image">
            <div class="value-overlay-content">
                <div class="value-main-text centered">
                    <h3>COMMUNITY<br>& SERVICE</h3>
                </div>
            </div>
        </div>

        <div class="value-image-item">
            <img src="{{ asset('images/about.jpg') }}" alt="Growth" class="value-bg-image">
            <div class="value-overlay-content">
                <div class="value-main-text">
                    <h3>SPIRITUAL<br>GROWTH</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Visit Us Section - Add before Quick Access Section -->
<section class="section why-visit-section">
    <div class="container">
        <div class="why-visit-container">
            <div class="why-visit-content">
                <span class="section-label">FIRST TIME HERE?</span>
                <h2 class="section-title" style="text-align: left; color: #ffffff;">Why Visit BCMAC Church?</h2>
                <p class="why-visit-text">
                    Walking into a new church can feel overwhelming. At BCMAC Church, we want you to feel at home from the moment you arrive. Here's what you can expect when you visit us:
                </p>
                
                <div class="why-visit-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-smile"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Warm Welcome</h4>
                            <p>Our friendly greeters and hospitality team will help you feel comfortable and answer any questions you have.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-music"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Uplifting Worship</h4>
                            <p>Experience powerful worship through contemporary music that invites you into God's presence.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-book-reader"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Practical Teaching</h4>
                            <p>Hear messages that are biblically grounded and relevant to your everyday life challenges and questions.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-child"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Kids Ministry</h4>
                            <p>Safe, fun, and age-appropriate programs for children while you attend the service.</p>
                        </div>
                    </div>
                </div>

                <div class="visit-cta">
                    <a href="{{ route('contact') }}" class="btn btn-light-custom">
                        <i class="fas fa-map-marker-alt"></i> Plan Your Visit
                    </a>
                    <a href="{{ route('about') }}" class="btn btn-outline-custom">
                        <i class="fas fa-info-circle"></i> Learn More
                    </a>
                </div>
            </div>
            <div class="why-visit-image">
                <div class="image-stack">
                    <img src="{{ asset('images/event.jpeg') }}" alt="Worship Service" class="stack-image main">
                    <div class="image-badge">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong>Service Times</strong>
                            <span>Sunday 8:00 AM & 10:00 AM</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section - Add after Events Section -->
<!-- <section class="section testimonials-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label">TESTIMONIES</span>
            <h2 class="section-title">Life-Changing Stories</h2>
            <p class="section-description">
                Hear how God is transforming lives in our church community
            </p>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-quote">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p class="testimonial-text">
                    "BCMAC Church has been a true blessing in my life. The genuine love and support from the community helped me through my darkest times. I found not just a church, but a family."
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="author-info">
                        <h4>Maria Santos</h4>
                        <span>Member since 2020</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-quote">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p class="testimonial-text">
                    "The Bible studies and small groups helped me grow spiritually in ways I never imagined. The pastors truly care about each person's spiritual journey."
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="author-info">
                        <h4>John Reyes</h4>
                        <span>Member since 2018</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-quote">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p class="testimonial-text">
                    "As a first-time visitor, I was amazed by the warmth and authenticity of this church. It's a place where faith is real and relationships are genuine."
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="author-info">
                        <h4>Grace Dela Cruz</h4>
                        <span>New Member 2024</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->

 <section class="section get-involved-section">
        <div class="container">
            <div class="section-header-center">
                <span class="section-label">TAKE THE NEXT STEP</span>
                <h2 class="section-title">Get Involved</h2>
                <p class="section-description">
                    Discover meaningful ways to connect, serve, and grow in your faith journey
                </p>
            </div>
            
            <div class="involvement-grid">
                <!-- Card 1 -->
                <div class="involvement-card">
                    <div class="involvement-image visit-service"></div>
                    <div class="involvement-number">01</div>
                    <!-- <div class="involvement-side-text">MAKE HIM FAMOUS</div> -->
                    <div class="involvement-content">
                        <div class="involvement-icon"><i class="fas fa-door-open"></i></div>
                        <h3 class="bold-title">Visit a<br>Service</h3>
                        <p>
                            Join us for Sunday worship and experience inspiring messages, uplifting music, and genuine community.
                        </p>
                        <a href="#contact" class="involvement-link">
                            Find Service Times <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="involvement-card">
                    <div class="involvement-image join-group"></div>
                    <div class="involvement-number">02</div>
                    <!-- <div class="involvement-side-text">PEOPLE ARE OUR PRIORITY</div> -->
                    <div class="involvement-content">
                        <div class="involvement-icon"><i class="fas fa-user-friends"></i></div>
                        <h3 class="bold-title">Join a<br>Small Group</h3>
                        <p>
                            Connect with others through our life groups, Bible studies, and fellowship gatherings.
                        </p>
                        <a href="#ministries" class="involvement-link">
                            Find a Group <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="involvement-card">
                    <div class="involvement-image serve-others"></div>
                    <div class="involvement-number">03</div>
                    <!-- <div class="involvement-side-text">HUMILITY IS OUR POSTURE</div> -->
                    <div class="involvement-content">
                        <div class="involvement-icon"><i class="fas fa-hands"></i></div>
                        <h3 class="bold-title">Serve<br>Others</h3>
                        <p>
                            Use your gifts to make a difference through worship, hospitality, and community outreach.
                        </p>
                        <a href="#ministries" class="involvement-link">
                            Start Serving <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="involvement-card">
                    <div class="involvement-image grow-spiritually"></div>
                    <div class="involvement-number">04</div>
                    <!-- <div class="involvement-side-text">VULNERABILITY IS OUR STRENGTH</div> -->
                    <div class="involvement-content">
                        <div class="involvement-icon"><i class="fas fa-graduation-cap"></i></div>
                        <h3 class="bold-title">Grow<br>Spiritually</h3>
                        <p>
                            Deepen your faith through discipleship classes and resources for your walk with Christ.
                        </p>
                        <a href="#devotionals" class="involvement-link">
                            Explore Resources <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- Ministry Highlights Section - Add after Sermons Section -->
<!-- <section class="section ministry-highlights-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label">SERVING TOGETHER</span>
            <h2 class="section-title">Active Ministries</h2>
            <p class="section-description">
                Discover the different ways we serve God and our community
            </p>
        </div>
        <div class="ministry-highlights-grid">
            <div class="ministry-highlight-card">
                <div class="ministry-image-wrapper">
                    <img src="{{ asset('images/youth-ministry.jpg') }}" alt="Youth Ministry" class="ministry-image">
                    <div class="ministry-overlay">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="ministry-content">
                    <h3>Youth Ministry</h3>
                    <p>Empowering the next generation with faith, fellowship, and fun activities that build character and leadership.</p>
                    <ul class="ministry-features">
                        <li><i class="fas fa-check"></i> Weekly Youth Services</li>
                        <li><i class="fas fa-check"></i> Summer Camps & Retreats</li>
                        <li><i class="fas fa-check"></i> Mentorship Programs</li>
                    </ul>
                </div>
            </div>
            <div class="ministry-highlight-card">
                <div class="ministry-image-wrapper">
                    <img src="{{ asset('images/worship-ministry.jpg') }}" alt="Worship Ministry" class="ministry-image">
                    <div class="ministry-overlay">
                        <i class="fas fa-music"></i>
                    </div>
                </div>
                <div class="ministry-content">
                    <h3>Worship Ministry</h3>
                    <p>Leading our congregation into God's presence through contemporary worship, choir, and instrumental music.</p>
                    <ul class="ministry-features">
                        <li><i class="fas fa-check"></i> Worship Team Training</li>
                        <li><i class="fas fa-check"></i> Choir & Instruments</li>
                        <li><i class="fas fa-check"></i> Special Events</li>
                    </ul>
                </div>
            </div>
            <div class="ministry-highlight-card">
                <div class="ministry-image-wrapper">
                    <img src="{{ asset('images/outreach-ministry.jpg') }}" alt="Outreach Ministry" class="ministry-image">
                    <div class="ministry-overlay">
                        <i class="fas fa-heart"></i>
                    </div>
                </div>
                <div class="ministry-content">
                    <h3>Outreach Ministry</h3>
                    <p>Sharing God's love beyond our walls through community service, feeding programs, and mission trips.</p>
                    <ul class="ministry-features">
                        <li><i class="fas fa-check"></i> Community Feeding</li>
                        <li><i class="fas fa-check"></i> Medical Missions</li>
                        <li><i class="fas fa-check"></i> Prison Ministry</li>
                    </ul>
                </div>
            </div>
        </div>
        <div style="text-align: center; margin-top: 3rem;">
            <a href="{{ route('ministries') }}" class="btn btn-primary-large">
                View All Ministries <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section> -->

<!-- Call to Action Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Join Our Community?</h2>
            <p>We'd love to connect with you! Whether you're new to faith or have been following Jesus for years, there's a place for you here.</p>
            <div class="cta-buttons">
                <a href="{{ route('contact') }}" class="btn btn-light">
                    <i class="fas fa-envelope"></i> Contact Us
                </a>
                <a href="{{ route('prayer-requests') }}" class="btn btn-outline-light">
                    <i class="fas fa-praying-hands"></i> Prayer Request
                </a>
            </div>
        </div>
    </div>
</section>
@endsection