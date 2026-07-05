@extends('layouts.app')

@section('title', 'Gallery - BCMAC Church')

@section('content')
<section class="section" style="margin-top: 2rem;">
    <div class="container">
        <h1 class="section-title">Weekly Photo Gallery</h1>
        <div class="card-grid">
            @forelse($galleries as $gallery)
                <a href="{{ route('gallery.show', $gallery->id) }}" class="card" style="text-decoration:none; color:inherit;">
                    <div style="height: 200px; background: #000; display:flex; align-items:center; justify-content:center; color: var(--yellow);">
                        <i class="fas fa-images" style="font-size:3rem;"></i>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">{{ $gallery->title }}</h3>
                        <p class="card-text">
                            {{ \Carbon\Carbon::parse($gallery->week_start_date)->format('M d, Y') }} -
                            {{ \Carbon\Carbon::parse($gallery->week_end_date)->format('M d, Y') }}
                        </p>
                    </div>
                </a>
            @empty
                <p style="grid-column: 1/-1; text-align:center; padding:2rem;">No galleries yet.</p>
            @endforelse
        </div>
        <div style="text-align:center; margin-top:2rem;">
            {{ $galleries->links() }}
        </div>
    </div>
    
</section>
@endsection


