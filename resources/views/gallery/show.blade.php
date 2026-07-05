@extends('layouts.app')

@section('title', $gallery->title . ' - Gallery')

@section('content')
<section class="section" style="margin-top: 2rem;">
    <div class="container">
        <a href="{{ route('gallery') }}" class="btn btn-secondary" style="margin-bottom:1rem;">← Back to Gallery</a>
        <h1 class="section-title">{{ $gallery->title }}</h1>
        <p style="text-align:center; margin-top:-2rem; margin-bottom:2rem;">
            {{ \Carbon\Carbon::parse($gallery->week_start_date)->format('M d, Y') }} -
            {{ \Carbon\Carbon::parse($gallery->week_end_date)->format('M d, Y') }}
        </p>

        <div class="card-grid">
            @forelse($gallery->images as $image)
                <div class="card">
                    <img data-src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->caption ?? 'Photo' }}" class="card-image" loading="lazy">
                    <div class="card-body">
                        @if($image->caption)
                        <p class="card-text">{{ $image->caption }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p style="grid-column: 1/-1; text-align:center; padding:2rem;">No photos uploaded for this week.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection


