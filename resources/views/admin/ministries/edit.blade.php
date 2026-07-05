@extends('layouts.admin')

@section('title', 'Edit Ministry')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-edit"></i> Edit Ministry</h1>
</div>

<form action="{{ route('admin.ministries.update', $ministry) }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="name">Ministry Name *</label>
        <input type="text" id="name" name="name" value="{{ $ministry->name }}" required>
    </div>
    
    <div class="form-group">
        <label for="description">Description *</label>
        <textarea id="description" name="description" rows="5" required>{{ $ministry->description }}</textarea>
    </div>
    
    <div class="form-group">
        <label for="ministry_head">Ministry Head</label>
        <input type="text" id="ministry_head" name="ministry_head" value="{{ $ministry->ministry_head }}">
    </div>
    
    <div class="form-group">
        <label for="contact_email">Contact Email</label>
        <input type="email" id="contact_email" name="contact_email" value="{{ $ministry->contact_email }}">
    </div>
    
    <div class="form-group">
        <label for="schedule">Schedule</label>
        <textarea id="schedule" name="schedule" rows="3">{{ $ministry->schedule }}</textarea>
    </div>
    
    <div class="form-group">
        <label for="order">Display Order</label>
        <input type="number" id="order" name="order" value="{{ $ministry->order }}">
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_active" value="1" {{ $ministry->is_active ? 'checked' : '' }}> Active
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Ministry</button>
    <a href="{{ route('admin.ministries.index') }}" class="btn">Cancel</a>
</form>
@endsection

