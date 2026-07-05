@extends('layouts.app')

@section('title', 'Sermons - BCMAC Church')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/sermon.css') }}">
@endpush
@section('content')
<!-- Hero Section -->
<section class="sermons-hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-icon">
                <i class="fas fa-microphone-alt"></i>
            </div>
            <h1 class="hero-title">Sermons</h1>
            <p class="hero-subtitle">Watch and listen to our latest messages from God's Word</p>
            <div class="hero-stats">
                <div class="stat-item">
                    <i class="fas fa-video"></i>
                    <span>Video Messages</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <i class="fas fa-bible"></i>
                    <span>Biblical Teaching</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <i class="fas fa-heart"></i>
                    <span>Life Application</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sermons Section -->
<section class="sermons-section">
    <div class="container">
        <div class="sermons-grid">
            @forelse($sermons as $sermon)
            <article class="sermon-card">
                <div class="sermon-thumbnail">
                    <div class="thumbnail-overlay">
                        <i class="fas fa-play-circle"></i>
                        <span class="watch-text">Watch Sermon</span>
                    </div>
                    <div class="thumbnail-gradient">
                        <i class="fas fa-microphone-alt"></i>
                    </div>
                </div>
                
                <div class="sermon-content">
                    <div class="sermon-header">
                        <span class="category-badge">
                            <i class="fas fa-tag"></i>
                            {{ $sermon->category }}
                        </span>
                        <span class="date-badge">
                            <i class="fas fa-calendar-alt"></i>
                            {{ \Carbon\Carbon::parse($sermon->sermon_date)->format('M d, Y') }}
                        </span>
                    </div>
                    
                    <h3 class="sermon-title">{{ $sermon->title }}</h3>
                    
                    <div class="preacher-info">
                        <i class="fas fa-user-tie"></i>
                        <span>{{ $sermon->preacher }}</span>
                    </div>
                    
                    @if($sermon->description)
                    <p class="sermon-description">{{ Str::limit($sermon->description, 100) }}</p>
                    @endif
                    
                    <a href="{{ route('sermon.show', $sermon->id) }}" class="btn-watch">
                        <i class="fas fa-play"></i>
                        <span>Watch Now</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-microphone-alt"></i>
                </div>
                <h3>No Sermons Yet</h3>
                <p>Check back soon for inspiring messages from God's Word.</p>
            </div>
            @endforelse
        </div>
        
        <div class="pagination-wrapper">
            {{ $sermons->links() }}
        </div>
    </div>
</section>

@endsection