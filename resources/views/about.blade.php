@extends('layouts.app')

@section('title', 'About Us - BCMAC Church')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/about.css') }}?v=2">
@endpush
@section('content')
<!-- Hero Section -->
<section class="about-hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-icon">
                <i class="fas fa-church"></i>
            </div>
            <h1 class="hero-title">About BCMAC Church</h1>
            <p class="hero-subtitle">Discover our story, our mission, and the people who lead us in faith</p>
        </div>
    </div>
</section>

<!-- About Content Section -->
<section class="about-section">
    <div class="container">
        <div class="about-container">
            <!-- Church History -->
            <div class="content-block history-block">
                <div class="block-header">
                    <div class="icon-badge history">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h2>Our History</h2>
                </div>
                <p>{{ $settings['church_history']->value ?? 'Welcome to BCMAC Church — a place where faith, hope, and love come together. Our church was founded with a passion to share God\'s word, nurture believers, and build a strong community centered on Christ.' }}</p>
            </div>
            
            <!-- Vision -->
            <div class="content-block vision-block">
                <div class="block-header">
                    <div class="icon-badge vision">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h2>Our Vision</h2>
                </div>
                 <p>{{ $settings['church_vision']->value ?? 'Welcome to BCMAC Church — a place where faith, hope, and love come together. Our church was founded with a passion to share God\'s word, nurture believers, and build a strong community centered on Christ.' }}</p>
            </div>
            
            <!-- Mission -->
            <div class="content-block mission-block">
                <div class="block-header">
                    <div class="icon-badge mission">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h2>Our Mission</h2>
                </div>
                <p>{{ $settings['church_vision']->value ?? 'To spread the Gospel and nurture believers, equipping them to serve and impact their community through love, compassion, and discipleship.' }}</p>
            </div>
            
            <!-- Church Leaders -->
            @if($leaders->count() > 0)
            <section class="leaders-carousel-section">
                <div class="container">
                    <div class="section-header">
                        <div class="header-line"></div>
                        <h1 class="section-heading">
                            <i class="fas fa-users"></i>
                            Meet Our Leaders
                        </h1>
                        <div class="header-line"></div>
                    </div>

                    <div class="leaders-slider-container">
                        <button class="nav-btn prev-btn" id="prevBtn">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <div class="leaders-slider" id="leadersSlider">
                            <div class="leaders-row" id="leadersRow">
                                @foreach($leaders as $leader)
                                <div class="leader-card">
                                    <div class="leader-avatar">
                                        <img src="{{ $leader->photo ? asset('storage/' . $leader->photo) : asset('images/default-avatar.png') }}" 
                                            alt="{{ $leader->name }}" 
                                            class="leader-image">
                                    </div>
                                    <div class="leader-content">
                                        <h3 class="leader-name">{{ $leader->name }}</h3>
                                        <span class="leader-role">{{ $leader->role }}</span>
                                        @if($leader->bio)
                                        <p class="leader-bio">{{ $leader->bio }}</p>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                                @foreach($leaders as $leader)
                                <div class="leader-card">
                                    <div class="leader-avatar">
                                        <img src="{{ $leader->photo ? asset('storage/' . $leader->photo) : asset('images/default-avatar.png') }}" 
                                            alt="{{ $leader->name }}" 
                                            class="leader-image">
                                    </div>
                                    <div class="leader-content">
                                        <h3 class="leader-name">{{ $leader->name }}</h3>
                                        <span class="leader-role">{{ $leader->role }}</span>
                                        @if($leader->bio)
                                        <p class="leader-bio">{{ $leader->bio }}</p>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <button class="nav-btn next-btn" id="nextBtn">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </section>
            @endif
        </div>
    </div>
</section>

<!-- Image Modal -->
<div id="imageModal" class="modal">
    <span class="close">&times;</span>
    <img class="modal-content" id="modalImage">
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const leadersRow = document.getElementById('leadersRow');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const cards = leadersRow.querySelectorAll('.leader-card');
    let index = 0;

    const scrollSlider = (direction) => {
        const cardWidth = cards[0].offsetWidth + 16;
        const visibleCount = Math.floor(leadersRow.parentElement.offsetWidth / cardWidth);
        const maxIndex = cards.length / 2 - visibleCount;
        index = direction === 'next' ? index + 1 : index - 1;
        if (index < 0) index = maxIndex;
        if (index > maxIndex) index = 0;
        leadersRow.style.transform = `translateX(-${index * cardWidth}px)`;
    };

    prevBtn.addEventListener('click', () => scrollSlider('prev'));
    nextBtn.addEventListener('click', () => scrollSlider('next'));

    // Modal
    const modal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImage");
    const closeBtn = document.querySelector(".close");

    document.querySelectorAll(".leader-image").forEach(img => {
        img.addEventListener("click", () => {
            modal.style.display = "block";
            modalImg.src = img.src;
        });
    });

    closeBtn.addEventListener("click", () => modal.style.display = "none");
    window.addEventListener("click", (e) => { if (e.target === modal) modal.style.display = "none"; });
});
</script>
@endsection
