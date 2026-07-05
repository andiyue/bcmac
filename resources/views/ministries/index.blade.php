@extends('layouts.app')

@section('title', 'Ministries - BCMAC Church')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/ministry.css') }}">
@endpush
@section('content')
<!-- Hero Section -->
<section class="ministries-hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-icon">
                <i class="fas fa-hands-helping"></i>
            </div>
            <h1 class="hero-title">Our Ministries</h1>
            <p class="hero-subtitle">Get involved and make a difference in our community through service and fellowship</p>
            <div class="hero-cta">
                <div class="cta-item">
                    <i class="fas fa-heart"></i>
                    <span>Serve Others</span>
                </div>
                <div class="cta-divider"></div>
                <div class="cta-item">
                    <i class="fas fa-praying-hands"></i>
                    <span>Grow in Faith</span>
                </div>
                <div class="cta-divider"></div>
                <div class="cta-item">
                    <i class="fas fa-users"></i>
                    <span>Build Community</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Ministries Section -->
<section class="ministries-section">
    <div class="container">
        <div class="ministries-grid">
            @forelse($ministries as $ministry)
            <article class="ministry-card">
                <!-- Ministry Image Section -->
                <div class="ministry-image-wrapper">
                    @if($ministry->name == 'Dance Ministry')
                        <img src="{{ asset('images/dance.jpg') }}" alt="Dance Ministry" class="ministry-image">
                    @elseif($ministry->name == 'Music Ministry')
                        <img src="{{ asset('images/music.jpg') }}" alt="Music Ministry" class="ministry-image">
                    @elseif($ministry->name == 'Sports Ministry')
                        <img src="{{ asset('images/sports.jpg') }}" alt="Sports Ministry" class="ministry-image">
                    @elseif($ministry->name == 'Children Ministry')
                        <img src="{{ asset('images/children.jpg') }}" alt="Children Ministry" class="ministry-image">
                    @endif
                    <div class="ministry-badge">
                        <i class="fas fa-star"></i>
                        <span>Active Ministry</span>
                    </div>
                </div>

                <!-- Ministry Content -->
                <div class="ministry-content text-center">
                    <h3 class="ministry-title">{{ $ministry->name }}</h3>
                    <p class="ministry-description">{{ $ministry->description }}</p>

                    <div class="ministry-details text-start">
                        @if($ministry->ministry_head)
                        <div class="detail-item head d-flex align-items-start mb-2">
                            <i class="fas fa-user-tie me-2 mt-1 text-primary"></i>
                            <div>
                                <span class="detail-label d-block fw-semibold">Ministry Head</span>
                                <strong>{{ $ministry->ministry_head }}</strong>
                            </div>
                        </div>
                        @endif

                        @if($ministry->schedule)
                        <div class="detail-item schedule d-flex align-items-start mb-2">
                            <i class="fas fa-calendar-week me-2 mt-1 text-success"></i>
                            <div>
                                <span class="detail-label d-block fw-semibold">Schedule</span>
                                <strong>{{ $ministry->schedule }}</strong>
                            </div>
                        </div>
                        @endif

                        @if($ministry->contact_email)
                        <div class="detail-item contact d-flex align-items-start">
                            <i class="fas fa-envelope me-2 mt-1 text-warning"></i>
                            <div>
                                <span class="detail-label d-block fw-semibold">Contact</span>
                                <a href="mailto:{{ $ministry->contact_email }}">{{ $ministry->contact_email }}</a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </article>
            @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>No Ministries Yet</h3>
                <p>Check back soon for opportunities to serve and connect with our community.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection