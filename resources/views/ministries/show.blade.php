@extends('layouts.app')

@section('title', $ministry->name . ' - Ministries')

@section('content')
<section class="section" style="margin-top: 2rem;">
    <div class="container" style="max-width: 900px;">
        <a href="{{ route('ministries') }}" class="btn" style="margin-bottom: 2rem;">← Back to Ministries</a>
        
        <h1 style="color: var(--primary-color); margin-bottom: 1rem;">{{ $ministry->name }}</h1>
        
        <div class="admin-table" style="padding: 2rem;">
            <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem;">{{ $ministry->description }}</p>
            
            @if($ministry->ministry_head)
            <div style="padding: 1rem; background: #f8f8f8; border-radius: 5px; margin-bottom: 1rem;">
                <strong><i class="fas fa-user-tie"></i> Ministry Head:</strong> {{ $ministry->ministry_head }}
            </div>
            @endif
            
            @if($ministry->schedule)
            <div style="padding: 1rem; background: #f8f8f8; border-radius: 5px; margin-bottom: 1rem;">
                <strong><i class="fas fa-calendar"></i> Schedule:</strong><br>
                {{ $ministry->schedule }}
            </div>
            @endif
            
            @if($ministry->contact_email)
            <div style="padding: 1rem; background: #f8f8f8; border-radius: 5px; margin-bottom: 1rem;">
                <strong><i class="fas fa-envelope"></i> Contact:</strong><br>
                <a href="mailto:{{ $ministry->contact_email }}">{{ $ministry->contact_email }}</a>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection

