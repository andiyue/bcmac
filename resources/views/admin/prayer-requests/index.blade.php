@extends('layouts.admin')

@section('title', 'Prayer Requests')

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-pray"></i> Prayer Requests</h1>
</div>

<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Request</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($prayerRequests as $request)
            <tr>
                <td>{{ $request->is_anonymous ? 'Anonymous' : ($request->name ?? 'Anonymous') }}</td>
                <td>{{ Str::limit($request->request, 50) }}</td>
                <td>{{ $request->created_at->format('M d, Y') }}</td>
                <td>
                    @if($request->is_approved)
                        <span style="color: #28a745;">✓ Approved</span>
                    @else
                        <span style="color: #ffc107;">Pending</span>
                    @endif
                </td>
                <td>
                    @if(!$request->is_approved)
                    <form action="{{ route('admin.prayer-requests.approve', $request) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn" style="background: #28a745; padding: 0.3rem 0.8rem;">Approve</button>
                    </form>
                    @endif
                    <form action="{{ route('admin.prayer-requests.destroy', $request) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="background: #dc3545; padding: 0.3rem 0.8rem;" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem;">No prayer requests found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1rem;">
    {{ $prayerRequests->links() }}
</div>
@endsection

