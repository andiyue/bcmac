@extends('layouts.admin')

@section('title', 'Add Devotional')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-plus-circle"></i> Add New Devotional</h1>
</div>

<form action="{{ route('admin.devotionals.store') }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    
    <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" required>
    </div>
    
    <div class="form-group">
        <label for="devotional_date">Date *</label>
        <input type="date" id="devotional_date" name="devotional_date" required>
    </div>
    
    <div class="form-group">
        <label for="scripture">Scripture *</label>
        <textarea id="scripture" name="scripture" rows="3" required></textarea>
    </div>
    
    <div class="form-group">
        <label for="message">Message *</label>
        <textarea id="message" name="message" rows="8" required></textarea>
    </div>
    
    <div class="form-group">
        <label for="reflection">Reflection</label>
        <textarea id="reflection" name="reflection" rows="4"></textarea>
    </div>
    
    <div class="form-group">
        <label for="author">Author</label>
        <input type="text" id="author" name="author">
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_featured" value="1"> Featured
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Create Devotional</button>
    <a href="{{ route('admin.devotionals.index') }}" class="btn">Cancel</a>
</form>
@endsection

