@extends('layouts.app')

@section('title', $sermon->title . ' - Sermons')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/sermon.show.css') }}">
@endpush
@section('content')
    <section class="sermon-single">
        <div class="container">
            <div class="sermon-wrapper">
                <!-- Back Button -->
                <a href="{{ route('sermons') }}" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Back to Sermons
                </a>

                <!-- Title -->
                <h1 class="sermon-title">{{ $sermon->title }}</h1>

                <!-- Meta Info -->
                <div class="sermon-meta">
                    <div class="meta-item">
                        <i class="fas fa-user-tie"></i>
                        <div>
                            <span class="meta-label">Preacher</span>
                            <strong>{{ $sermon->preacher }}</strong>
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <span class="meta-label">Date</span>
                            <strong>{{ \Carbon\Carbon::parse($sermon->sermon_date)->format('M d, Y') }}</strong>
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <div>
                            <span class="meta-label">Category</span>
                            <strong>{{ $sermon->category }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                @if($sermon->description)
                    <div class="sermon-description">
                        <p>{{ $sermon->description }}</p>
                    </div>
                @endif

                <!-- Video -->
                @if($sermon->video_link)
                    @php
                        $videoLink = trim($sermon->video_link);
                        $embedLink = $videoLink;
                        $isFacebook = false;

                        // 🎥 YouTube - convert watch URL to embed
                        if (str_contains($videoLink, 'youtube.com/watch?v=')) {
                            $embedLink = str_replace('watch?v=', 'embed/', $videoLink) . '?rel=0&autoplay=0';
                        }

                        // 🎥 YouTube short link (youtu.be)
                        elseif (str_contains($videoLink, 'youtu.be/')) {
                            $videoId = explode('youtu.be/', $videoLink)[1] ?? '';
                            $embedLink = 'https://www.youtube.com/embed/' . $videoId . '?rel=0&autoplay=0';
                        }

                        // 🎬 Facebook video
                        elseif (str_contains($videoLink, 'facebook.com') || str_contains($videoLink, 'fb.watch')) {
                            $isFacebook = true;
                            $embedLink = 'https://www.facebook.com/plugins/video.php?href=' . urlencode($videoLink) . '&show_text=0&width=560';
                        }

                        // 🎞️ Vimeo
                        elseif (str_contains($videoLink, 'vimeo.com')) {
                            $videoId = preg_replace('/[^0-9]/', '', $videoLink);
                            $embedLink = 'https://player.vimeo.com/video/' . $videoId . '?autoplay=0';
                        }
                    @endphp

                    <div class="video-wrapper">
                        <iframe src="{{ $embedLink }}" frameborder="0"
                            scrolling="no"
                            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>

                @else
                    <div class="no-video">
                        <i class="fas fa-video-slash"></i>
                        <p>Video coming soon</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

@endsection
