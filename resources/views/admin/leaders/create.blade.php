@extends('layouts.admin')

@section('title', 'Add Leader')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-plus-circle"></i> Add New Leader</h1>
</div>

<form action="{{ route('admin.leaders.store') }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    
    <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" required>
    </div>
    
    <div class="form-group">
        <label for="role">Role *</label>
        <input type="text" id="role" name="role" required>
    </div>
    
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email">
    </div>
    
    <div class="form-group">
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone">
    </div>
    
    <div class="form-group">
        <label for="bio">Bio</label>
        <textarea id="bio" name="bio" rows="5"></textarea>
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
    
    <button type="submit" class="btn btn-primary">Create Leader</button>
    <a href="{{ route('admin.leaders.index') }}" class="btn">Cancel</a>
</form>
@endsection

