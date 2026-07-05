@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-envelope"></i> Contact Messages</h1>
</div>

<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Date</th>
                <th>Read</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $message)
            <tr>
                <td>{{ $message->name }}</td>
                <td>{{ $message->email }}</td>
                <td>{{ $message->created_at->format('M d, Y') }}</td>
                <td>
                    @if($message->is_read)
                        <span style="color: #28a745;">✓ Read</span>
                    @else
                        <span style="color: #ffc107;">● New</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.messages.show', $message) }}" class="btn btn-secondary" style="padding: 0.3rem 0.8rem;">View</a>
                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="background: #dc3545; padding: 0.3rem 0.8rem;" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem;">No messages found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1rem;">
    {{ $messages->links() }}
</div>
@endsection

