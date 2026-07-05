@extends('layouts.admin')

@section('title', 'Add Sermon')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-plus-circle"></i> Add New Sermon</h1>
</div>

<form action="{{ route('admin.sermons.store') }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    
    <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" required>
    </div>
    
    <div class="form-group">
        <label for="preacher">Preacher *</label>
        <input type="text" id="preacher" name="preacher" required>
    </div>
    
    <div class="form-group">
        <label for="sermon_date">Sermon Date *</label>
        <input type="date" id="sermon_date" name="sermon_date" required>
    </div>
    
    <div class="form-group">
        <label for="category">Category *</label>
        <select id="category" name="category" required>
            <option value="Sunday Service">Sunday Service</option>
            <option value="Wednesday Prayer">Wednesday Prayer</option>
            <option value="Youth">Youth</option>
            <option value="Special Event">Special Event</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="video_link">Video Link</label>
        <input type="url" id="video_link" name="video_link" placeholder="https://www.youtube.com/embed/...">
    </div>
    
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"></textarea>
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_featured" value="1"> Featured on Homepage
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Create Sermon</button>
    <a href="{{ route('admin.sermons.index') }}" class="btn">Cancel</a>
</form>
@endsection

