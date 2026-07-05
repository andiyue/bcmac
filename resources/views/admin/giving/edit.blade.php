@extends('layouts.admin')

@section('title', 'Edit Giving Method')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-edit"></i> Edit Giving Method</h1>
</div>

<form action="{{ route('admin.giving.update', $giving) }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" value="{{ $giving->title }}" required>
    </div>
    
    <div class="form-group">
        <label for="type">Type *</label>
        <select id="type" name="type" required>
            <option value="gcash" {{ $giving->type == 'gcash' ? 'selected' : '' }}>GCash</option>
            <option value="paymaya" {{ $giving->type == 'paymaya' ? 'selected' : '' }}>PayMaya</option>
            <option value="bank" {{ $giving->type == 'bank' ? 'selected' : '' }}>Bank</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="account_name">Account Name</label>
        <input type="text" id="account_name" name="account_name" value="{{ $giving->account_name }}">
    </div>
    
    <div class="form-group">
        <label for="account_number">Account Number</label>
        <input type="text" id="account_number" name="account_number" value="{{ $giving->account_number }}">
    </div>
    
    <div class="form-group">
        <label for="instructions">Instructions</label>
        <textarea id="instructions" name="instructions" rows="4">{{ $giving->instructions }}</textarea>
    </div>
    
    <div class="form-group">
        <label for="order">Display Order</label>
        <input type="number" id="order" name="order" value="{{ $giving->order }}">
    </div>
    
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_active" value="1" {{ $giving->is_active ? 'checked' : '' }}> Active
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Update Method</button>
    <a href="{{ route('admin.giving.index') }}" class="btn">Cancel</a>
</form>
@endsection

