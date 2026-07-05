@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="admin-header">
    <h1 style="margin: 0;"><i class="fas fa-dashboard"></i> Dashboard</h1>
    <p style="margin: 0.5rem 0 0 0; color: #666;">Welcome back, {{ auth()->user()->name }}!</p>
</div>

<!-- Stats Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div style="background: var(--white); padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <i class="fas fa-microphone-alt" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
        <h2 style="margin: 0; font-size: 2.5rem;">{{ $stats['sermons'] }}</h2>
        <p style="color: #666; margin: 0.5rem 0 0 0;">Total Sermons</p>
    </div>
    
    <div style="background: var(--white); padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <i class="fas fa-calendar-alt" style="font-size: 2.5rem; color: var(--secondary-color); margin-bottom: 1rem;"></i>
        <h2 style="margin: 0; font-size: 2.5rem;">{{ $stats['events'] }}</h2>
        <p style="color: #666; margin: 0.5rem 0 0 0;">Total Events</p>
    </div>
    
    <div style="background: var(--white); padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <i class="fas fa-users" style="font-size: 2.5rem; color: var(--accent-color); margin-bottom: 1rem;"></i>
        <h2 style="margin: 0; font-size: 2.5rem;">{{ $stats['ministries'] }}</h2>
        <p style="color: #666; margin: 0.5rem 0 0 0;">Total Ministries</p>
    </div>
    
    <div style="background: var(--white); padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
        <i class="fas fa-book-open" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
        <h2 style="margin: 0; font-size: 2.5rem;">{{ $stats['devotionals'] }}</h2>
        <p style="color: #666; margin: 0.5rem 0 0 0;">Total Devotionals</p>
    </div>
</div>

<!-- Recent Activity -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
    <!-- Recent Sermons -->
    <div class="admin-table">
        <h3 style="margin: 0 0 1rem 0;"><i class="fas fa-microphone-alt"></i> Recent Sermons</h3>
        @forelse($recentSermons as $sermon)
        <div style="padding: 1rem; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <strong>{{ $sermon->title }}</strong>
                <p style="margin: 0.5rem 0 0 0; color: #666; font-size: 0.9rem;">{{ $sermon->preacher }}</p>
            </div>
            <span style="color: #666; font-size: 0.9rem;">{{ \Carbon\Carbon::parse($sermon->sermon_date)->format('M d') }}</span>
        </div>
        @empty
        <p style="text-align: center; padding: 2rem; color: #666;">No sermons yet.</p>
        @endforelse
        <div style="text-align: center; margin-top: 1rem;">
            <a href="{{ route('admin.sermons.index') }}" style="color: var(--primary-color); text-decoration: none;">View All →</a>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="admin-table">
        <h3 style="margin: 0 0 1rem 0;"><i class="fas fa-calendar-alt"></i> Upcoming Events</h3>
        @forelse($upcomingEvents as $event)
        <div style="padding: 1rem; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <strong>{{ $event->title }}</strong>
                <p style="margin: 0.5rem 0 0 0; color: #666; font-size: 0.9rem;">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</p>
            </div>
        </div>
        @empty
        <p style="text-align: center; padding: 2rem; color: #666;">No upcoming events.</p>
        @endforelse
        <div style="text-align: center; margin-top: 1rem;">
            <a href="{{ route('admin.events.index') }}" style="color: var(--primary-color); text-decoration: none;">View All →</a>
        </div>
    </div>
</div>

<!-- Notifications -->
<div class="admin-table">
    <h3 style="margin: 0 0 1rem 0;"><i class="fas fa-bell"></i> Notifications</h3>
    @if($stats['messages'] > 0)
    <div style="padding: 1rem; background: #fff3cd; border-left: 4px solid #ffc107; margin-bottom: 1rem;">
        <a href="{{ route('admin.messages') }}" style="color: #856404; text-decoration: none;">
            <strong>{{ $stats['messages'] }} unread message(s)</strong>
            <p style="margin: 0.5rem 0 0 0;">View contact messages</p>
        </a>
    </div>
    @endif
    
    @if($stats['prayer_requests'] > 0)
    <div style="padding: 1rem; background: #d1ecf1; border-left: 4px solid #0c5460; margin-bottom: 1rem;">
        <a href="{{ route('admin.prayer-requests') }}" style="color: #0c5460; text-decoration: none;">
            <strong>{{ $stats['prayer_requests'] }} prayer request(s) pending approval</strong>
            <p style="margin: 0.5rem 0 0 0;">Review prayer requests</p>
        </a>
    </div>
    @endif

    @if($stats['messages'] == 0 && $stats['prayer_requests'] == 0)
    <p style="text-align: center; padding: 2rem; color: #666;">No new notifications.</p>
    @endif
</div>

@endsection

