@extends('layouts.app')

@section('title', 'Prayer Requests - BCMAC Church')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/prayer.css') }}">
@endpush
@section('content')
<!-- Hero Section -->
<section class="prayer-hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-icon">
                <i class="fas fa-praying-hands"></i>
            </div>
            <h1 class="hero-title">Prayer Requests</h1>
            <p class="hero-subtitle">Share your prayer requests and pray for others in our community</p>
            <div class="hero-verse">
                <i class="fas fa-quote-left"></i>
                <p>"The prayer of a righteous person is powerful and effective"</p>
                <span>— James 5:16</span>
            </div>
        </div>
    </div>
</section>

<!-- Prayer Content Section -->
<section class="prayer-section">
    <div class="container">
        <div class="prayer-grid">
            <!-- Prayer Form -->
            <div class="prayer-form-wrapper">
                <div class="form-header">
                    <i class="fas fa-hands"></i>
                    <h3>Submit a Prayer Request</h3>
                    <p>We're here to pray with you and for you</p>
                </div>

                <form action="{{ route('prayer.store') }}" method="POST" class="prayer-form">
                    @csrf
                    <div class="form-group">
                        <label for="name">
                            <i class="fas fa-user"></i>
                            Full Name (optional)
                        </label>
                        <input type="text" id="name" name="name" placeholder="Your name">
                    </div>

                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i>
                            Email (optional)
                        </label>
                        <input type="email" id="email" name="email" placeholder="your.email@example.com">
                    </div>

                    <div class="form-group">
                        <label for="request">
                            <i class="fas fa-comment-dots"></i>
                            Prayer Request *
                        </label>
                        <textarea id="request" name="request" rows="6" required placeholder="Share your prayer request with us..."></textarea>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" id="is_anonymous" name="is_anonymous">
                        <label for="is_anonymous">
                            <i class="fas fa-user-secret"></i>
                            Submit anonymously
                        </label>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-praying-hands"></i>
                        Submit Prayer Request
                    </button>
                </form>
            </div>

            <!-- Prayer Requests List -->
            <div class="prayer-list-wrapper">
                <div class="list-header">
                    <i class="fas fa-heart"></i>
                    <h3>Prayer Requests from Our Community</h3>
                    <p>Join us in lifting these requests to God</p>
                </div>

                @if($prayerRequests->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-dove"></i>
                        </div>
                        <h4>No Prayer Requests Yet</h4>
                        <p>Be the first to share a prayer request with our community</p>
                    </div>
                @else
                    <div class="prayer-list">
                        @foreach($prayerRequests as $prayer)
                            <article class="prayer-card">
                                <div class="prayer-header">
                                    <div class="prayer-avatar {{ $prayer->is_anonymous ? 'anonymous' : '' }}">
                                        @if($prayer->is_anonymous)
                                            <i class="fas fa-user-secret"></i>
                                        @else
                                            <span>{{ strtoupper(substr($prayer->name ?? 'U', 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div class="prayer-info">
                                        <strong class="prayer-name">
                                            {{ $prayer->is_anonymous ? 'Anonymous' : $prayer->name }}
                                        </strong>
                                        <small class="prayer-date">
                                            <i class="far fa-clock"></i> 
                                            {{ $prayer->created_at->format('F j, Y') }}
                                        </small>
                                    </div>
                                </div>
                                <div class="prayer-content">
                                    <p>{{ $prayer->request }}</p>
                                </div>
                                <div class="prayer-footer">
                                    <button class="btn-pray" onclick="prayForThis({{ $prayer->id }})">
                                        <i class="fas fa-praying-hands"></i>
                                        <span>I Prayed</span>
                                    </button>
                                    <span class="prayer-count" id="prayer-count-{{ $prayer->id }}">
                                        <i class="fas fa-heart"></i>
                                        <span>0 prayers</span>
                                    </span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<script>
function prayForThis(prayerId) {
    const countElement = document.getElementById(`prayer-count-${prayerId}`);
    const countSpan = countElement.querySelector('span');
    const currentCount = parseInt(countSpan.textContent.match(/\d+/)[0]);
    
    const newCount = currentCount + 1;
    countSpan.textContent = `${newCount} prayer${newCount !== 1 ? 's' : ''}`;
    
    const button = event.target.closest('.btn-pray');
    button.style.transform = 'scale(0.95)';
    setTimeout(() => {
        button.style.transform = 'scale(1)';
    }, 200);
}
</script>
@endsection