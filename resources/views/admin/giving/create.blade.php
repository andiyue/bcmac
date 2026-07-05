@extends('layouts.admin')

@section('title', 'Add Giving Method')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-plus-circle"></i> Add Giving Method</h1>
</div>

<form action="{{ route('admin.giving.store') }}" method="POST" class="admin-table" style="max-width: 800px;">
    @csrf
    
    <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" required placeholder="e.g., GCash Donation">
    </div>
    
    <div class="form-group">
        <label for="type">Type *</label>
        <select id="type" name="type" required>
            <option value="gcash">GCash</option>
            <option value="paymaya">PayMaya</option>
            <option value="bank">Bank</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="account_name">Account Name</label>
        <input type="text" id="account_name" name="account_name">
    </div>
    
    <div class="form-group">
        <label for="account_number">Account Number</label>
        <input type="text" id="account_number" name="account_number">
    </div>
    
    <div class="form-group">
        <label for="instructions">Instructions</label>
        <textarea id="instructions" name="instructions" rows="4"></textarea>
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
    
    <button type="submit" class="btn btn-primary">Create Method</button>
    <a href="{{ route('admin.giving.index') }}" class="btn">Cancel</a>
</form>
@endsection

