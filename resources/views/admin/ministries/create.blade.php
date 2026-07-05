@extends('layouts.admin')

@section('title', 'Add Ministry')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-plus-circle"></i> Add New Ministry</h1>
</div>

<form action="{{ route('admin.ministries.store') }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    
    <div class="form-group">
        <label for="name">Ministry Name *</label>
        <input type="text" id="name" name="name" required>
    </div>
    
    <div class="form-group">
        <label for="description">Description *</label>
        <textarea id="description" name="description" rows="5" required></textarea>
    </div>
    
    <div class="form-group">
        <label for="ministry_head">Ministry Head</label>
        <input type="text" id="ministry_head" name="ministry_head">
    </div>
    
    <div class="form-group">
        <label for="contact_email">Contact Email</label>
        <input type="email" id="contact_email" name="contact_email">
    </div>
    
    <div class="form-group">
        <label for="schedule">Schedule</label>
        <textarea id="schedule" name="schedule" rows="3" placeholder="e.g., Every Sunday 9:00 AM"></textarea>
    </div>
    
    <div class="form-group">
        <label for="order">Display Order</label>
        <input type="number" id="order" name="order" value="0">
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_active" value="1" checked> Active
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Create Ministry</button>
    <a href="{{ route('admin.ministries.index') }}" class="btn">Cancel</a>
</form>
@endsection

