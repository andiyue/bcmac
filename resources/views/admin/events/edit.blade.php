@extends('layouts.admin')

@section('title', 'Edit Event')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-edit"></i> Edit Event</h1>
</div>

<form action="{{ route('admin.events.update', $event) }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" value="{{ $event->title }}" required>
    </div>
    
    <div class="form-group">
        <label for="event_date">Event Date & Time *</label>
        <input type="datetime-local" id="event_date" name="event_date" value="{{ \Carbon\Carbon::parse($event->event_date)->format('Y-m-d\TH:i') }}" required>
    </div>
    
    <div class="form-group">
        <label for="location">Location</label>
        <input type="text" id="location" name="location" value="{{ $event->location }}">
    </div>
    
    <div class="form-group">
        <label for="description">Description *</label>
        <textarea id="description" name="description" rows="4" required>{{ $event->description }}</textarea>
    </div>
    
    <div class="form-group">
        <label for="registration_link">Registration Link</label>
        <input type="url" id="registration_link" name="registration_link" value="{{ $event->registration_link }}">
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_upcoming" value="1" {{ $event->is_upcoming ? 'checked' : '' }}> Upcoming Event
        </label>
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_featured" value="1" {{ $event->is_featured ? 'checked' : '' }}> Feature on Homepage
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Event</button>
    <a href="{{ route('admin.events.index') }}" class="btn">Cancel</a>
</form>
@endsection

