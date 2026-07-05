@extends('layouts.admin')

@section('title', 'Add Event')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-plus-circle"></i> Add New Event</h1>
</div>

<form action="{{ route('admin.events.store') }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    
    <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" required>
    </div>
    
    <div class="form-group">
        <label for="event_date">Event Date & Time *</label>
        <input type="datetime-local" id="event_date" name="event_date" required>
    </div>
    
    <div class="form-group">
        <label for="location">Location</label>
        <input type="text" id="location" name="location">
    </div>
    
    <div class="form-group">
        <label for="description">Description *</label>
        <textarea id="description" name="description" rows="4" required></textarea>
    </div>
    
    <div class="form-group">
        <label for="registration_link">Registration Link</label>
        <input type="url" id="registration_link" name="registration_link">
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_upcoming" value="1" checked> Upcoming Event
        </label>
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_featured" value="1"> Feature on Homepage
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Create Event</button>
    <a href="{{ route('admin.events.index') }}" class="btn">Cancel</a>
</form>
@endsection

