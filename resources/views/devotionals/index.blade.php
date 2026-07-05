@extends('layouts.app')

@section('title', 'Devotionals - BCMAC Church')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/devotion.css') }}">
@endpush
@section('content')
<!-- Hero Section -->
<section class="devotional-hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <h1 class="hero-title">Daily Devotionals</h1>
            <p class="hero-subtitle">Your daily bread for spiritual growth and inspiration</p>
            <div class="hero-verse">
                <i class="fas fa-quote-left"></i>
                <p>"Your word is a lamp to my feet and a light to my path"</p>
                <span>— Psalm 119:105</span>
            </div>
        </div>
    </div>
</section>

<!-- Today's Devotional CTA -->
<section class="today-section">
    <div class="container">
        <div class="today-card">
            <div class="today-icon">
                <i class="fas fa-sun"></i>
            </div>
            <div class="today-content">
                <h2>Today's Devotional</h2>
                <p>Start your day with God's word. Read today's message of hope and encouragement.</p>
            </div>
            <a href="{{ route('devotional.today') }}" class="btn btn-today">
                <i class="fas fa-book-reader"></i>
                Read Now
            </a>
        </div>
    </div>
</section>

<!-- Past Devotionals Section -->
<section class="devotionals-section">
    <div class="container">
        <div class="section-header">
            <div class="header-line"></div>
            <h2 class="section-heading">
                <i class="fas fa-history"></i>
                Past Devotionals
            </h2>
            <div class="header-line"></div>
        </div>
        <p class="section-description">Browse through our archive of inspiring devotional messages</p>
        
        <div class="devotional-grid">
            @forelse($devotionals as $devotional)
            <article class="devotional-card">
                <!-- Image Section -->
                @if($devotional->verse_image)
                <div class="card-image" style="background-image: url('{{ $devotional->verse_image }}')">
                    <div class="image-overlay"></div>
                    <div class="card-ribbon">
                        <i class="fas fa-cross"></i>
                    </div>
                </div>
                @else
                <div class="card-image" style="background-image: url('https://images.unsplash.com/photo-1507699622108-4be3abd695ad?auto=format&fit=crop&w=800&q=80')">
                    <div class="image-overlay"></div>
                    <div class="card-ribbon">
                        <i class="fas fa-cross"></i>
                    </div>
                </div>
                @endif
                
                <div class="card-header">
                    <div class="date-badge">
                        <i class="fas fa-calendar-alt"></i>
                        <span>{{ \Carbon\Carbon::parse($devotional->devotional_date)->format('M d, Y') }}</span>
                    </div>
                </div>
                <div class="card-content">
                    <h3 class="devotional-title">{{ $devotional->title }}</h3>
                    @if($devotional->author)
                    <div class="author-info">
                        <i class="fas fa-pen-fancy"></i>
                        <span>By {{ $devotional->author }}</span>
                    </div>
                    @endif
                    <p class="devotional-excerpt">{{ Str::limit($devotional->message, 150) }}</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('devotional.show', $devotional->id) }}" class="btn-read-more">
                        <span>Read Full Message</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3>No Devotionals Yet</h3>
                <p>Check back soon for inspiring messages and daily reflections.</p>
            </div>
            @endforelse
        </div>
        
        <div class="pagination-wrapper">
            {{ $devotionals->links() }}
        </div>
    </div>
</section>
@endsection