@extends('layouts.admin')

@section('title', 'View Message')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-envelope"></i> View Message</h1>
</div>

<div class="admin-table">
    <div style="margin-bottom: 2rem;">
        <p><strong>Name:</strong> {{ $message->name }}</p>
        <p><strong>Email:</strong> {{ $message->email }}</p>
        @if($message->phone)
        <p><strong>Phone:</strong> {{ $message->phone }}</p>
        @endif
        <p><strong>Date:</strong> {{ $message->created_at->format('M d, Y H:i') }}</p>
    </div>
    
    <div style="background: #f8f8f8; padding: 1.5rem; border-radius: 5px;">
        <h3>Message:</h3>
        <p>{{ $message->message }}</p>
    </div>
    
    <div style="margin-top: 2rem;">
        <a href="{{ route('admin.messages') }}" class="btn btn-secondary">Back to Messages</a>
    </div>
</div>
@endsection

