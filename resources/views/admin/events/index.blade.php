@extends('layouts.admin')

@section('title', 'Events')

@section('content')
<div class="admin-header d-flex justify-content-between align-items-center">
    <h1><i class="fas fa-calendar-alt"></i> Manage Events</h1>
    <!-- ✅ Button to trigger Add Event Modal -->
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEventModal">
        Add New Event
    </button>
</div>

<div class="admin-table mt-3">
    <table class="table table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Location</th>
                <th>Status</th>
                <th style="width: 150px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            <tr>
                <td>{{ $event->title }}</td>
                <td>{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y H:i') }}</td>
                <td>{{ $event->location ?? 'TBA' }}</td>
                <td>
                    @if($event->is_upcoming)
                        <span class="text-success fw-bold">Upcoming</span>
                    @else
                        <span class="text-secondary">Past</span>
                    @endif
                </td>
                <td>
                    <!-- ✅ Button triggers modal -->
                    <button class="btn btn-secondary btn-sm" 
                            data-bs-toggle="modal" 
                            data-bs-target="#editEventModal{{ $event->id }}">
                        Edit
                    </button>

                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>

            <!-- ✅ Edit Modal -->
            <div class="modal fade" id="editEventModal{{ $event->id }}" tabindex="-1" aria-labelledby="editEventModalLabel{{ $event->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Event</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('admin.events.update', $event) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="form-group mb-3">
                                    <label>Title *</label>
                                    <input type="text" name="title" class="form-control" value="{{ $event->title }}" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Event Date & Time *</label>
                                    <input type="datetime-local" name="event_date" 
                                           value="{{ \Carbon\Carbon::parse($event->event_date)->format('Y-m-d\TH:i') }}" 
                                           class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Location</label>
                                    <input type="text" name="location" class="form-control" value="{{ $event->location }}">
                                </div>
                                <div class="form-group mb-3">
                                    <label>Description *</label>
                                    <textarea name="description" rows="4" class="form-control" required>{{ $event->description }}</textarea>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Registration Link</label>
                                    <input type="url" name="registration_link" class="form-control" value="{{ $event->registration_link }}">
                                </div>
                                <div class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="is_upcoming" value="1" {{ $event->is_upcoming ? 'checked' : '' }}>
                                    <label class="form-check-label">Upcoming Event</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="is_featured" value="1" {{ $event->is_featured ? 'checked' : '' }}>
                                    <label class="form-check-label">Feature on Homepage</label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Update Event</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <tr>
                <td colspan="5" class="text-center py-4">No events found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ✅ Pagination -->
<div class="mt-3">
    {{ $events->links() }}
</div>

<!-- ✅ Add Event Modal -->
<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Add New Event</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.events.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label>Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Event Date & Time *</label>
                        <input type="datetime-local" name="event_date" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Location</label>
                        <input type="text" name="location" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Description *</label>
                        <textarea name="description" rows="4" class="form-control" required></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label>Registration Link</label>
                        <input type="url" name="registration_link" class="form-control">
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="is_upcoming" value="1" checked>
                        <label class="form-check-label">Upcoming Event</label>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="is_featured" value="1">
                        <label class="form-check-label">Feature on Homepage</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Create Event</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<!-- Include Bootstrap if not already loaded -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush