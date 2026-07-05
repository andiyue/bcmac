@extends('layouts.admin')

@section('title', 'Edit Devotional')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-edit"></i> Edit Devotional</h1>
</div>

<form action="{{ route('admin.devotionals.update', $devotional) }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" value="{{ $devotional->title }}" required>
    </div>
    
    <div class="form-group">
        <label for="devotional_date">Date *</label>
        <input type="date" id="devotional_date" name="devotional_date" value="{{ $devotional->devotional_date }}" required>
    </div>
    
    <div class="form-group">
        <label for="scripture">Scripture *</label>
        <textarea id="scripture" name="scripture" rows="3" required>{{ $devotional->scripture }}</textarea>
    </div>
    
    <div class="form-group">
        <label for="message">Message *</label>
        <textarea id="message" name="message" rows="8" required>{{ $devotional->message }}</textarea>
    </div>
    
    <div class="form-group">
        <label for="reflection">Reflection</label>
        <textarea id="reflection" name="reflection" rows="4">{{ $devotional->reflection }}</textarea>
    </div>
    
    <div class="form-group">
        <label for="author">Author</label>
        <input type="text" id="author" name="author" value="{{ $devotional->author }}">
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_featured" value="1" {{ $devotional->is_featured ? 'checked' : '' }}> Featured
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Devotional</button>
    <a href="{{ route('admin.devotionals.index') }}" class="btn">Cancel</a>
</form>
@endsection

