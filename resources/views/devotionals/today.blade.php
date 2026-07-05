@extends('layouts.app')

@section('title', 'Today\'s Devotional - BCMAC Church')

@section('content')
    <section class="today-devotional">
        <div class="container">
            <div class="devotional-container">
                <!-- Back Button -->
                <a href="{{ route('devotionals') }}" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    <span>All Devotionals</span>
                </a>

                @if($devotional)
                    <!-- Today Badge -->
                    <div class="today-badge">
                        <i class="fas fa-sun"></i>
                        <span>Today's Devotional</span>
                    </div>

                    <!-- Header -->
                    <header class="devotional-header">
                        <h1 class="devotional-title">{{ $devotional->title }}</h1>
                        <div class="devotional-meta">
                            <span class="meta-item">
                                <i class="fas fa-calendar-day"></i>
                                {{ \Carbon\Carbon::parse($devotional->devotional_date)->format('F d, Y') }}
                            </span>
                            @if($devotional->author)
                                <span class="meta-divider">•</span>
                                <span class="meta-item">
                                    <i class="fas fa-pen-fancy"></i>
                                    {{ $devotional->author }}
                                </span>
                            @endif
                        </div>
                    </header>

  <!-- Scripture Box -->
                    <div class="scripture-box">
                        @if($devotional->verse_image)
                            <!-- Display Image if available -->
                            <div class="verse-image-container">
                                <img src="{{ $devotional->verse_image }}" alt="Verse Image" class="verse-image">
                            </div>
                            <button id="downloadBtn" class="download-btn">
                                <i class="fas fa-download"></i> Download Verse Image
                            </button>
                        @else
                            <!-- Display Text if no image -->
                            <div class="scripture-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <blockquote class="scripture-text">
                                "{{ $devotional->scripture }}"
                            </blockquote>
                        @endif
                    </div>


                    <!-- Message Section -->
                    <div class="message-section">
                        <h3 class="section-heading">
                            <i class="fas fa-comment-dots"></i>
                            Today's Message
                        </h3>
                        <div class="message-content">
                            <p>{{ $devotional->message }}</p>
                        </div>
                    </div>

                    <!-- Reflection Section -->
                    @if($devotional->reflection)
                        <div class="reflection-section">
                            <h3 class="section-heading reflection-heading">
                                <i class="fas fa-lightbulb"></i>
                                Reflection
                            </h3>
                            <div class="reflection-content">
                                <p>{{ $devotional->reflection }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Share Section -->
                    <div class="share-section">
                        <p class="share-text">Share today's devotional with others</p>
                        <div class="share-buttons">
                            <button class="share-btn facebook" onclick="shareOnFacebook()">
                                <i class="fab fa-facebook-f"></i>
                                <span>Facebook</span>
                            </button>
                            <button class="share-btn twitter" onclick="shareOnTwitter()">
                                <i class="fab fa-twitter"></i>
                                <span>Twitter</span>
                            </button>
                            <button class="share-btn whatsapp" onclick="shareOnWhatsApp()">
                                <i class="fab fa-whatsapp"></i>
                                <span>WhatsApp</span>
                            </button>
                        </div>
                    </div>

                @else
                    <!-- Empty State -->
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h2>No Devotional for Today</h2>
                        <p>Check back tomorrow for a new inspiring message, or browse our previous devotionals.</p>
                        <a href="{{ route('devotionals') }}" class="btn-browse">
                            <i class="fas fa-search"></i>
                            Browse Past Devotionals
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
    <style>
/* ============================================
   BCMAC Church - Today's Devotional Styles
   Black & White Elegant Design - Responsive
   ============================================ */

/* Root Variables */
:root {
    --primary-black: #000000;
    --dark-gray: #1a1a1a;
    --medium-gray: #4a4a4a;
    --light-gray: #999999;
    --border-gray: #e0e0e0;
    --bg-light: #f5f5f5;
    --bg-white: #ffffff;
    --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.1);
    --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.15);
}
/* Navbar styling */
nav.navbar {
    background-color: #000 !important;
}

nav.navbar .navbar-brand,
nav.navbar .nav-link {
    color: #fff !important;
}

nav.navbar .nav-link:hover {
    color: var(--accent-color) !important;
}


/* Base Styles */
.today-devotional {
    background: linear-gradient(to bottom, #fafafa 0%, #ffffff 100%);
    min-height: 100vh;
    padding: 40px 20px;
}

.container {
    max-width: 900px;
    margin: 0 auto;
}

.devotional-container {
    background: var(--bg-white);
    border-radius: 20px;
    box-shadow: var(--shadow-lg);
    padding: 50px;
    position: relative;
    overflow: hidden;
    border: 1px solid var(--border-gray);
}

/* Decorative Background Elements */
.devotional-container::before {
    content: '';
    position: absolute;
    top: -100px;
    right: -100px;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(0, 0, 0, 0.03) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 0;
}

.devotional-container::after {
    content: '';
    position: absolute;
    bottom: -150px;
    left: -150px;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(0, 0, 0, 0.02) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 0;
}

.devotional-container > * {
    position: relative;
    z-index: 1;
}

/* Back Link */
.back-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--medium-gray);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 30px;
    padding: 10px 20px;
    border-radius: 50px;
    background: var(--bg-light);
    transition: all 0.3s ease;
    border: 1px solid var(--border-gray);
}

.back-link:hover {
    color: var(--primary-black);
    background: #e8e8e8;
    transform: translateX(-5px);
    border-color: var(--medium-gray);
}

.back-link i {
    font-size: 12px;
}

/* Today Badge */
.today-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--primary-black);
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 30px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

.today-badge i {
    font-size: 16px;
    animation: rotate 3s linear infinite;
}

@keyframes rotate {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

/* Header */
.devotional-header {
    margin-bottom: 40px;
    text-align: center;
}

.devotional-title {
    font-size: 42px;
    font-weight: 700;
    color: var(--primary-black);
    margin-bottom: 20px;
    line-height: 1.3;
    letter-spacing: -0.5px;
}

.devotional-meta {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
    color: var(--light-gray);
    font-size: 15px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.meta-item i {
    color: var(--medium-gray);
}

.meta-divider {
    color: var(--border-gray);
}

/* Scripture Box */
.scripture-box {
    background: var(--primary-black);
    border-radius: 16px;
    padding: 40px;
    margin: 40px 0;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
    position: relative;
    overflow: hidden;
}

.scripture-box::before {
    content: '"';
    position: absolute;
    top: -20px;
    left: 20px;
    font-size: 150px;
    font-family: Georgia, serif;
    color: rgba(255, 255, 255, 0.1);
    line-height: 1;
}

.scripture-icon {
    text-align: center;
    margin-bottom: 20px;
}

.scripture-icon i {
    font-size: 36px;
    color: rgba(255, 255, 255, 0.9);
}

.scripture-text {
    color: white;
    font-size: 22px;
    line-height: 1.8;
    font-style: italic;
    text-align: center;
    margin: 0 0 30px 0;
    font-weight: 400;
    position: relative;
}

/* Verse Image Styles */
.verse-image-container {
    text-align: center;
    margin-bottom: 30px;
}

.verse-image {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(255, 255, 255, 0.1);
}

.download-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: white;
    color: var(--primary-black);
    border: 2px solid white;
    padding: 14px 28px;
    border-radius: 50px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin: 0 auto;
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
}

.download-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3);
    background: var(--bg-light);
}

.download-btn i {
    font-size: 16px;
}

/* Message Section */
.message-section,
.reflection-section {
    margin: 40px 0;
    padding: 30px;
    background: var(--bg-light);
    border-radius: 16px;
    border-left: 4px solid var(--primary-black);
}

.section-heading {
    font-size: 24px;
    font-weight: 600;
    color: var(--primary-black);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-heading i {
    color: var(--primary-black);
    font-size: 22px;
}

.reflection-section {
    border-left-color: var(--dark-gray);
}

.reflection-heading i {
    color: var(--dark-gray);
}

.message-content p,
.reflection-content p {
    font-size: 17px;
    line-height: 1.9;
    color: var(--dark-gray);
    margin: 0;
    text-align: justify;
}

/* Share Section */
.share-section {
    text-align: center;
    margin-top: 50px;
    padding-top: 40px;
    border-top: 2px solid var(--border-gray);
}

.share-text {
    font-size: 18px;
    color: var(--light-gray);
    margin-bottom: 25px;
    font-weight: 500;
}

.share-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.share-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 28px;
    border: 2px solid var(--primary-black);
    border-radius: 50px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    color: var(--primary-black);
    background: white;
    box-shadow: var(--shadow-md);
}

.share-btn:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-lg);
    background: var(--primary-black);
    color: white;
}

.share-btn.facebook {
    border-color: #1a1a1a;
}

.share-btn.twitter {
    border-color: #2a2a2a;
}

.share-btn.whatsapp {
    border-color: #0a0a0a;
}

.share-btn i {
    font-size: 18px;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 80px 20px;
}

.empty-icon {
    font-size: 80px;
    color: var(--border-gray);
    margin-bottom: 30px;
}

.empty-state h2 {
    font-size: 32px;
    color: var(--primary-black);
    margin-bottom: 15px;
    font-weight: 700;
}

.empty-state p {
    font-size: 17px;
    color: var(--light-gray);
    margin-bottom: 30px;
    line-height: 1.6;
}

.btn-browse {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--primary-black);
    color: white;
    padding: 16px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    border: 2px solid var(--primary-black);
}

.btn-browse:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.3);
    background: white;
    color: var(--primary-black);
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */
@media (max-width: 992px) {
 .today-devotional {
        padding: 20px 15px;
        margin-top: 7rem;
    }

    .devotional-container {
        padding: 30px 25px;
        border-radius: 15px;
    }

    .devotional-title {
        font-size: 32px;
    }

    .scripture-box {
        padding: 30px 20px;
    }

    .scripture-text {
        font-size: 18px;
    }

    .section-heading {
        font-size: 20px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 16px;
        text-align: left;
    }

    .share-buttons {
        flex-direction: column;
        align-items: stretch;
    }

    .share-btn {
        justify-content: center;
    }
}

/* Tablets (768px and below) */
@media (max-width: 768px) {
    .today-devotional {
        padding: 20px 15px;
        margin-top: 7rem;
    }

    .devotional-container {
        padding: 30px 25px;
        border-radius: 15px;
    }

    .devotional-title {
        font-size: 32px;
    }

    .scripture-box {
        padding: 30px 20px;
    }

    .scripture-text {
        font-size: 18px;
    }

    .section-heading {
        font-size: 20px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 16px;
        text-align: left;
    }

    .share-buttons {
        flex-direction: column;
        align-items: stretch;
    }

    .share-btn {
        justify-content: center;
    }
}

/* Mobile (480px and below) */
@media (max-width: 480px) {
    /* Make the container full-width on mobile */
    .container {
        max-width: 100% !important;
        width: 100% !important;
        padding: 0 10px; /* small padding for spacing */
        margin: 0 auto;
    }

    .today-devotional {
        padding: 1rem;
        margin-top: 6rem;
        width: 100%;
        max-width: 100%;
    }

    .devotional-container {
        padding: 1rem;
        margin: 0;
        width: 100%;
        max-width: 100%;
        border-radius: 10px;
    }
    .back-link {
        font-size: 13px;
        padding: 8px 16px;
    }

    .today-badge {
        font-size: 13px;
        padding: 10px 20px;
    }

    .devotional-title {
        font-size: 26px;
        margin-bottom: 15px;
    }

    .devotional-meta {
        font-size: 13px;
        flex-direction: column;
        gap: 10px;
    }

    .meta-divider {
        display: none;
    }

    .scripture-box {
        padding: 25px 15px;
        margin: 30px 0;
    }

    .scripture-icon i {
        font-size: 28px;
    }

    .scripture-text {
        font-size: 16px;
        line-height: 1.6;
    }

    .download-btn {
        padding: 12px 20px;
        font-size: 14px;
        width: 100%;
    }

    .message-section,
    .reflection-section {
        padding: 20px 15px;
        margin: 30px 0;
    }

    .section-heading {
        font-size: 18px;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 15px;
        line-height: 1.7;
    }

    .share-section {
        margin-top: 40px;
        padding-top: 30px;
    }

    .share-text {
        font-size: 16px;
    }

    .share-btn {
        padding: 12px 20px;
        font-size: 14px;
    }

    .empty-state {
        padding: 60px 15px;
    }

    .empty-icon {
        font-size: 60px;
    }

    .empty-state h2 {
        font-size: 24px;
    }

    .empty-state p {
        font-size: 15px;
    }

    .btn-browse {
        padding: 14px 28px;
        font-size: 15px;
        width: 100%;
        justify-content: center;
    }
}

/* Extra Small Mobile (360px and below) */
@media (max-width: 360px) {
    .devotional-container {
        padding: 20px 15px;
    }

    .devotional-title {
        font-size: 22px;
    }

    .scripture-text {
        font-size: 15px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 14px;
    }
}

/* Print Styles */
@media print {
    .back-link,
    .today-badge,
    .download-btn,
    .share-section {
        display: none;
    }

    .devotional-container {
        box-shadow: none;
        padding: 20px;
    }

    .scripture-box {
        box-shadow: none;
        border: 2px solid var(--primary-black);
    }
}
/* ============================================
   LARGE SCREEN OPTIMIZATION (Desktops & Wide Screens)
   ============================================ */

/* Large Laptops (min-width: 1200px) */
@media (min-width: 1200px) {
    .container {
        max-width: 1100px;
    }

    .today-devotional {
        padding: 80px 60px;
        margin-top: 6rem;
    }

    .devotional-container {
        padding: 60px 50px;
        border-radius: 24px;
    }

    .devotional-title {
        font-size: 46px;
    }

    .scripture-box {
        padding: 60px 50px;
    }

    .scripture-text {
        font-size: 24px;
    }

    .section-heading {
        font-size: 26px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 18px;
        line-height: 2;
    }

    .share-section {
        margin-top: 70px;
        padding-top: 50px;
    }

    .share-btn {
        font-size: 16px;
        padding: 16px 32px;
    }
}

/* Ultra-Wide Monitors (min-width: 1600px) */
@media (min-width: 1600px) {
    .container {
        max-width: 1300px;
    }

    .today-devotional {
        padding: 80px 80px;
    }

    .devotional-container {
        padding: 70px 60px;
        border-radius: 28px;
    }

    .devotional-title {
        font-size: 52px;
    }

    .scripture-text {
        font-size: 26px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 19px;
    }

    .section-heading {
        font-size: 28px;
    }
}

</style>

    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
        function shareOnFacebook() {
            const url = window.location.href;
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank', 'width=600,height=400');
        }

        function shareOnTwitter() {
            const url = window.location.href;
            const text = "Check out today's devotional from BCMAC Church";
            window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`, '_blank', 'width=600,height=400');
        }

        function shareOnWhatsApp() {
            const url = window.location.href;
            const text = "Check out today's devotional from BCMAC Church: " + url;
            window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
        }

        @if($devotional && $devotional->verse_image)
        document.getElementById('downloadBtn').addEventListener('click', function () {
            // Get the base64 image from database
            const base64Image = "{{ $devotional->verse_image }}";
            
            // Create a temporary link element
            const link = document.createElement('a');
            link.href = base64Image;
            link.download = 'BCMAC_Verse_{{ \Carbon\Carbon::parse($devotional->devotional_date)->format("Y-m-d") }}.png';
            
            // Trigger download
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
        @endif
    </script>


@endsection