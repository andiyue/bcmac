@extends('layouts.admin')

@section('title', 'Edit Sermon')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-edit"></i> Edit Sermon</h1>
</div>

<form action="{{ route('admin.sermons.update', $sermon) }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" value="{{ $sermon->title }}" required>
    </div>
    
    <div class="form-group">
        <label for="preacher">Preacher *</label>
        <input type="text" id="preacher" name="preacher" value="{{ $sermon->preacher }}" required>
    </div>
    
    <div class="form-group">
        <label for="sermon_date">Sermon Date *</label>
        <input type="date" id="sermon_date" name="sermon_date" value="{{ $sermon->sermon_date }}" required>
    </div>
    
    <div class="form-group">
        <label for="category">Category *</label>
        <select id="category" name="category" required>
            <option value="Sunday Service" {{ $sermon->category == 'Sunday Service' ? 'selected' : '' }}>Sunday Service</option>
            <option value="Wednesday Prayer" {{ $sermon->category == 'Wednesday Prayer' ? 'selected' : '' }}>Wednesday Prayer</option>
            <option value="Youth" {{ $sermon->category == 'Youth' ? 'selected' : '' }}>Youth</option>
            <option value="Special Event" {{ $sermon->category == 'Special Event' ? 'selected' : '' }}>Special Event</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="video_link">Video Link</label>
        <input type="url" id="video_link" name="video_link" value="{{ $sermon->video_link }}">
    </div>
    
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4">{{ $sermon->description }}</textarea>
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_featured" value="1" {{ $sermon->is_featured ? 'checked' : '' }}> Featured on Homepage
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Sermon</button>
    <a href="{{ route('admin.sermons.index') }}" class="btn">Cancel</a>
</form>
@endsection

