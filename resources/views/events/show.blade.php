@extends('layouts.app')

@section('title', $event->title . ' - Events')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/event.show.css') }}">
@endpush
@section('content')
<section class="event-single">
    <div class="container">
        <div class="event-wrapper">
            <!-- Back Button -->
            <a href="{{ route('events') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Events
            </a>
            
            <!-- Event Status Badge -->
            @if(\Carbon\Carbon::parse($event->event_date)->isFuture())
            <div class="status-badge upcoming">
                <i class="fas fa-calendar-check"></i>
                Upcoming Event
            </div>
            @else
            <div class="status-badge past">
                <i class="fas fa-history"></i>
                Past Event
            </div>
            @endif
            
            <!-- Title -->
            <h1 class="event-title">{{ $event->title }}</h1>
            
            <!-- Event Info Card -->
            <div class="event-info">
                <div class="info-item">
                    <i class="fas fa-calendar-alt"></i>
                    <div>
                        <span class="info-label">Date</span>
                        <strong>{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</strong>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <span class="info-label">Time</span>
                        <strong>{{ \Carbon\Carbon::parse($event->event_date)->format('g:i A') }}</strong>
                    </div>
                </div>
                
                @if($event->location)
                <div class="info-item location">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <span class="info-label">Location</span>
                        <strong>{{ $event->location }}</strong>
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Description -->
            <div class="event-description">
                <h3><i class="fas fa-info-circle"></i> About This Event</h3>
                <p>{{ $event->description }}</p>
            </div>
            
            <!-- Registration Button -->
            @if($event->registration_link && \Carbon\Carbon::parse($event->event_date)->isFuture())
            <div class="event-footer">
                <a href="{{ $event->registration_link }}" target="_blank" class="btn-register">
                    <i class="fas fa-user-plus"></i>
                    Register for This Event
                </a>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection