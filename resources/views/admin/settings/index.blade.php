@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-cog"></i> Church Settings</h1>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" class="admin-table">
    @csrf
    
    <h3 style="margin-top: 2rem;">Church Information</h3>
    
    <div class="form-group">
        <label for="church_name">Church Name</label>
        <input type="text" id="church_name" name="church_name" value="{{ $settings['church_name']->value ?? '' }}">
    </div>
    
    <div class="form-group">
        <label for="church_mission">Mission</label>
        <textarea id="church_mission" name="church_mission" rows="3">{{ $settings['church_mission']->value ?? '' }}</textarea>
    </div>
    
    <div class="form-group">
        <label for="church_vision">Vision</label>
        <textarea id="church_vision" name="church_vision" rows="3">{{ $settings['church_vision']->value ?? '' }}</textarea>
    </div>
    
    <div class="form-group">
        <label for="church_history">History</label>
        <textarea id="church_history" name="church_history" rows="5">{{ $settings['church_history']->value ?? '' }}</textarea>
    </div>
    
    <h3 style="margin-top: 2rem;">Verse of the Week</h3>
    
    <div class="form-group">
        <label for="verse_of_week">Verse</label>
        <textarea id="verse_of_week" name="verse_of_week" rows="3">{{ $settings['verse_of_week']->value ?? '' }}</textarea>
    </div>
    
    <h3 style="margin-top: 2rem;">Contact Information</h3>
    
    <div class="form-group">
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="{{ $settings['phone']->value ?? '' }}">
    </div>
    
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ $settings['email']->value ?? '' }}">
    </div>
    
    <div class="form-group">
        <label for="address">Address</label>
        <input type="text" id="address" name="address" value="{{ $settings['address']->value ?? '' }}">
    </div>
    
    <button type="submit" class="btn btn-primary">Update Settings</button>
</form>
@endsection

