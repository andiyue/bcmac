@extends('layouts.app')

@section('title', 'Events - BCMAC Church')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/event.css') }}">
@endpush
@section('content')
<!-- Hero Section -->
<section class="events-hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-icon">
                <i class="fas fa-calendar-star"></i>
            </div>
            <h1 class="hero-title">Church Events</h1>
            <p class="hero-subtitle">Join us for fellowship, worship, and community gatherings</p>
        </div>
    </div>
</section>

<!-- Events Section -->
<section class="events-section">
    <div class="container">
        <!-- Upcoming Events -->
        @if($upcomingEvents->count() > 0)
        <div class="events-group">
            <div class="section-header">
                <div class="header-badge upcoming">
                    <i class="fas fa-bolt"></i>
                    <span>Upcoming Events</span>
                </div>
                <p class="section-subtitle">Don't miss these exciting events!</p>
            </div>
            
            <div class="events-grid">
                @foreach($upcomingEvents as $event)
                <article class="event-card upcoming-card">
                    <div class="event-ribbon">
                        <i class="fas fa-star"></i>
                        <span>Upcoming</span>
                    </div>
                    
                    <div class="event-thumbnail">
                        <div class="thumbnail-icon">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="event-date-badge">
                            <span class="month">{{ \Carbon\Carbon::parse($event->event_date)->format('M') }}</span>
                            <span class="day">{{ \Carbon\Carbon::parse($event->event_date)->format('d') }}</span>
                        </div>
                    </div>
                    
                    <div class="event-content">
                        <h3 class="event-title">{{ $event->title }}</h3>
                        
                        <div class="event-meta">
                            <div class="meta-row">
                                <i class="fas fa-clock"></i>
                                <span>{{ \Carbon\Carbon::parse($event->event_date)->format('g:i A') }}</span>
                            </div>
                            @if($event->location)
                            <div class="meta-row">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $event->location }}</span>
                            </div>
                            @endif
                        </div>
                        
                        <p class="event-description">{{ Str::limit($event->description, 120) }}</p>
                        
                        <div class="event-actions">
                            <a href="{{ route('event.show', $event->id) }}" class="btn-primary">
                                <i class="fas fa-info-circle"></i>
                                Learn More
                            </a>
                            @if($event->registration_link)
                            <a href="{{ $event->registration_link }}" target="_blank" class="btn-register">
                                <i class="fas fa-user-plus"></i>
                                Register Now
                            </a>
                            @endif
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Past Events -->
        @if($pastEvents->count() > 0)
        <div class="events-group past-events-group">
            <div class="section-header">
                <div class="header-badge past">
                    <i class="fas fa-history"></i>
                    <span>Past Events</span>
                </div>
                <p class="section-subtitle">Look back at our recent gatherings</p>
            </div>
            
            <div class="events-grid">
                @foreach($pastEvents as $event)
                <article class="event-card past-card">
                    <div class="event-thumbnail past-thumbnail">
                        <div class="thumbnail-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="past-overlay">
                            <span>Completed</span>
                        </div>
                    </div>
                    
                    <div class="event-content">
                        <h3 class="event-title">{{ $event->title }}</h3>
                        
                        <div class="event-meta">
                            <div class="meta-row">
                                <i class="fas fa-calendar"></i>
                                <span>{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</span>
                            </div>
                        </div>
                        
                        <p class="event-description">{{ Str::limit($event->description, 120) }}</p>
                        
                        <div class="event-actions">
                            <a href="{{ route('event.show', $event->id) }}" class="btn-secondary">
                                <i class="fas fa-eye"></i>
                                View Details
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Empty State -->
        @if($upcomingEvents->count() == 0 && $pastEvents->count() == 0)
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-calendar-times"></i>
            </div>
            <h3>No Events Scheduled</h3>
            <p>Check back soon for upcoming events and gatherings!</p>
        </div>
        @endif
    </div>
</section>
@endsection