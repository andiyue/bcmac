@extends('layouts.app')
@section('title', 'Past Devotional - BCMAC Church')
@push('styles')
<style>
/* ============================================
   BCMAC Church - Devotional Show Page Styles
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

/* Reset & Base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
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
.devotional-single {
    background: linear-gradient(to bottom, #fafafa 0%, #ffffff 100%);
    min-height: 100vh;
    padding: 60px 0 0 0; /* Remove bottom padding */
    margin-top: 4rem;
}

.devotional-content-wrapper {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 20px 40px 20px;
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
    top: -80px;
    right: -80px;
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(0, 0, 0, 0.03) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 0;
}

.devotional-container::after {
    content: '';
    position: absolute;
    bottom: -120px;
    left: -120px;
    width: 350px;
    height: 350px;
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
    transition: transform 0.3s ease;
}

.back-link:hover i {
    transform: translateX(-3px);
}

/* Header */
.devotional-header {
    margin-bottom: 40px;
    text-align: center;
    padding-bottom: 30px;
    border-bottom: 2px solid var(--border-gray);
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
    font-weight: bold;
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
    top: -30px;
    left: 20px;
    font-size: 180px;
    font-family: Georgia, serif;
    color: rgba(255, 255, 255, 0.08);
    line-height: 1;
    font-weight: bold;
}

.scripture-box::after {
    content: '"';
    position: absolute;
    bottom: -100px;
    right: 20px;
    font-size: 180px;
    font-family: Georgia, serif;
    color: rgba(255, 255, 255, 0.08);
    line-height: 1;
    font-weight: bold;
    transform: rotate(180deg);
}

.scripture-icon {
    text-align: center;
    margin-bottom: 25px;
    position: relative;
    z-index: 2;
}

.scripture-icon i {
    font-size: 40px;
    color: rgba(255, 255, 255, 0.95);
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
}

.scripture-text {
    color: white;
    font-size: 24px;
    line-height: 1.8;
    font-style: italic;
    text-align: center;
    margin: 0;
    font-weight: 400;
    position: relative;
    z-index: 2;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Verse Image Styles */
.verse-image-container {
    text-align: center;
    position: relative;
    z-index: 2;
}

.verse-image {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(255, 255, 255, 0.1);
    display: block;
    margin: 0 auto;
}

/* Message Section */
.message-section,
.reflection-section {
    margin: 40px 0;
    padding: 35px;
    background: var(--bg-light);
    border-radius: 16px;
    border-left: 5px solid var(--primary-black);
    transition: all 0.3s ease;
}

.message-section:hover,
.reflection-section:hover {
    box-shadow: var(--shadow-md);
    transform: translateX(5px);
}

.section-heading {
    font-size: 26px;
    font-weight: 600;
    color: var(--primary-black);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-heading i {
    color: var(--primary-black);
    font-size: 24px;
}

.reflection-section {
    border-left-color: var(--dark-gray);
    background: linear-gradient(135deg, #fafafa 0%, #f5f5f5 100%);
}

.reflection-heading i {
    color: var(--dark-gray);
}

.message-content p,
.reflection-content p {
    font-size: 18px;
    line-height: 2;
    color: var(--dark-gray);
    margin: 0;
    text-align: justify;
    font-weight: 400;
}

/* Footer - FULL WIDTH */
.devotional-footer-wrapper {
    width: 100%;
    background: var(--bg-white);
    border-top: 2px solid var(--border-gray);
    padding: 50px 20px;
    margin-top: 60px;
}

.devotional-footer {
    max-width: 900px;
    margin: 0 auto;
    text-align: center;
}

.footer-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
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

.footer-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.3);
    background: white;
    color: var(--primary-black);
}

.footer-btn i {
    font-size: 18px;
    transition: transform 0.3s ease;
}

.footer-btn:hover i {
    transform: scale(1.1);
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */

/* Large Desktop (1440px and above) */
@media (min-width: 1440px) {
    .devotional-single {
        padding: 100px 0 0 0;
    }

    .devotional-content-wrapper {
        max-width: 1000px;
    }

    .devotional-container {
        padding: 60px;
    }

    .devotional-title {
        font-size: 48px;
    }

    .scripture-box {
        padding: 50px;
    }

    .scripture-text {
        font-size: 26px;
    }

    .section-heading {
        font-size: 28px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 19px;
        line-height: 2.1;
    }

    .footer-btn {
        padding: 18px 36px;
        font-size: 17px;
    }
}

/* Desktop (1024px to 1439px) */
@media (min-width: 1024px) and (max-width: 1439px) {
    .devotional-single {
        padding: 70px 0 0 0;
        margin-top: 10rem;
    }

    .devotional-content-wrapper {
        max-width: 950px;
    }

    .devotional-container {
        padding: 55px;
    }

    .devotional-title {
        font-size: 44px;
    }

    .scripture-text {
        font-size: 25px;
    }

    .section-heading {
        font-size: 27px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 18px;
    }
}

/* Laptop (769px to 1023px) */
@media (min-width: 769px) and (max-width: 1023px) {
    .devotional-single {
        padding: 50px 0 0 0;
        margin-top: 10rem;
    }

    .devotional-content-wrapper {
        max-width: 800px;
    }

    .devotional-container {
        padding: 45px;
    }

    .devotional-title {
        font-size: 38px;
    }

    .scripture-box {
        padding: 35px;
    }

    .scripture-text {
        font-size: 22px;
    }

    .section-heading {
        font-size: 24px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 17px;
    }
}

/* Tablets (768px and below) */
@media (max-width: 768px) {
    .devotional-single {
        padding: 40px 0 0 0;
        margin-top: 10rem;
    }

    .devotional-content-wrapper {
        padding: 0 15px 30px 15px;
    }

    .devotional-container {
        padding: 30px 25px;
        border-radius: 15px;
    }

    .devotional-header {
        padding-bottom: 25px;
    }

    .devotional-title {
        font-size: 32px;
    }

    .scripture-box {
        padding: 30px 20px;
        margin: 30px 0;
    }

    .scripture-box::before,
    .scripture-box::after {
        font-size: 120px;
    }

    .scripture-icon i {
        font-size: 32px;
    }

    .scripture-text {
        font-size: 20px;
        line-height: 1.7;
    }

    .message-section,
    .reflection-section {
        padding: 25px 20px;
        margin: 30px 0;
    }

    .section-heading {
        font-size: 22px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 16px;
        text-align: left;
        line-height: 1.8;
    }

    .devotional-footer-wrapper {
        padding: 40px 15px;
        margin-top: 40px;
    }

    .footer-btn {
        width: 100%;
        justify-content: center;
        padding: 14px 28px;
        font-size: 15px;
    }
}

/* Mobile (480px and below) */
@media (max-width: 480px) {
    .devotional-single {
        padding: 30px 0 0 0;
        margin-top: 6rem;
    }

    .devotional-content-wrapper {
        padding: 0 10px 25px 10px;
    }

    .devotional-container {
        padding: 25px 20px;
        border-radius: 12px;
    }

    .back-link {
        font-size: 13px;
        padding: 8px 16px;
    }

    .devotional-header {
        padding-bottom: 20px;
        margin-bottom: 30px;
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
        margin: 25px 0;
    }

    .scripture-box::before {
        font-size: 100px;
        top: -20px;
        left: 10px;
    }

    .scripture-box::after {
        font-size: 100px;
        bottom: -70px;
        right: 10px;
    }

    .scripture-icon {
        margin-bottom: 20px;
    }

    .scripture-icon i {
        font-size: 28px;
    }

    .scripture-text {
        font-size: 17px;
        line-height: 1.6;
    }

    .message-section,
    .reflection-section {
        padding: 20px 15px;
        margin: 25px 0;
        border-left-width: 4px;
    }

    .section-heading {
        font-size: 20px;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .section-heading i {
        font-size: 20px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 15px;
        line-height: 1.7;
    }

    .devotional-footer-wrapper {
        padding: 35px 10px;
        margin-top: 30px;
    }

    .footer-btn {
        padding: 13px 24px;
        font-size: 14px;
    }

    .footer-btn i {
        font-size: 16px;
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
        font-size: 16px;
    }

    .section-heading {
        font-size: 18px;
    }

    .message-content p,
    .reflection-content p {
        font-size: 14px;
        line-height: 1.6;
    }

    .footer-btn {
        padding: 12px 20px;
        font-size: 13px;
    }
}

/* Print Styles */
@media print {
    .back-link,
    .devotional-footer-wrapper {
        display: none;
    }

    .devotional-container {
        box-shadow: none;
        padding: 20px;
        border: 1px solid var(--border-gray);
    }

    .scripture-box {
        box-shadow: none;
        border: 2px solid var(--primary-black);
        page-break-inside: avoid;
    }

    .message-section,
    .reflection-section {
        page-break-inside: avoid;
    }
}
</style>
@endpush

@section('content')
<section class="devotional-single">
    <!-- Main Content -->
    <div class="devotional-content-wrapper">
        <div class="devotional-container">
            <!-- Back Button -->
            <a href="{{ route('devotionals') }}" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Devotionals</span>
            </a>
            
            <!-- Header -->
            <header class="devotional-header">
                <h1 class="devotional-title">{{ $devotional->title }}</h1>
                <div class="devotional-meta">
                    <span class="meta-item">
                        <i class="fas fa-calendar-alt"></i>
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
                    Message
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
        </div>
    </div>

    <!-- Footer Navigation - FULL WIDTH -->
    <div class="devotional-footer-wrapper">
        <div class="devotional-footer">
            <a href="{{ route('devotionals') }}" class="footer-btn">
                <i class="fas fa-list"></i>
                View All Devotionals
            </a>
        </div>
    </div>
</section>
@endsection