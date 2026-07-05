@extends('layouts.admin')

@section('title', 'Edit Leader')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-edit"></i> Edit Leader</h1>
</div>

<form action="{{ route('admin.leaders.update', $leader) }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" id="name" name="name" value="{{ $leader->name }}" required>
    </div>
    
    <div class="form-group">
        <label for="role">Role *</label>
        <input type="text" id="role" name="role" value="{{ $leader->role }}" required>
    </div>
    
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ $leader->email }}">
    </div>
    
    <div class="form-group">
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="{{ $leader->phone }}">
    </div>
    
    <div class="form-group">
        <label for="bio">Bio</label>
        <textarea id="bio" name="bio" rows="5">{{ $leader->bio }}</textarea>
    </div>
    
    <div class="form-group">
        <label for="order">Display Order</label>
        <input type="number" id="order" name="order" value="{{ $leader->order }}">
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_active" value="1" {{ $leader->is_active ? 'checked' : '' }}> Active
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Leader</button>
    <a href="{{ route('admin.leaders.index') }}" class="btn">Cancel</a>
</form>
@endsection

