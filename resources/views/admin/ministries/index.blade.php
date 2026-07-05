@extends('layouts.admin')

@section('title', 'Ministries')

@section('content')
<div class="admin-header d-flex justify-content-between align-items-center mb-3">
    <h1><i class="fas fa-users"></i> Manage Ministries</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMinistryModal">
        <i class="fas fa-plus-circle"></i> Add New Ministry
    </button>
</div>

<div class="admin-table">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Head</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ministries as $ministry)
            <tr>
                <td>{{ $ministry->name }}</td>
                <td>{{ $ministry->ministry_head ?? 'TBA' }}</td>
                <td>
                    @if($ministry->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
                <td>
                    <button class="btn btn-secondary btn-sm" 
                            data-bs-toggle="modal" 
                            data-bs-target="#editMinistryModal{{ $ministry->id }}">
                        Edit
                    </button>

                    <form action="{{ route('admin.ministries.destroy', $ministry) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>

            <!-- 🟢 Edit Ministry Modal -->
            <div class="modal fade" id="editMinistryModal{{ $ministry->id }}" tabindex="-1" aria-labelledby="editMinistryLabel{{ $ministry->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title" id="editMinistryLabel{{ $ministry->id }}">
                                <i class="fas fa-edit"></i> Edit Ministry
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('admin.ministries.update', $ministry) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="form-group mb-3">
                                    <label for="name">Ministry Name *</label>
                                    <input type="text" class="form-control" name="name" value="{{ $ministry->name }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description">Description *</label>
                                    <textarea class="form-control" name="description" rows="4" required>{{ $ministry->description }}</textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="ministry_head">Ministry Head</label>
                                    <input type="text" class="form-control" name="ministry_head" value="{{ $ministry->ministry_head }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="contact_email">Contact Email</label>
                                    <input type="email" class="form-control" name="contact_email" value="{{ $ministry->contact_email }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="schedule">Schedule</label>
                                    <textarea class="form-control" name="schedule" rows="3">{{ $ministry->schedule }}</textarea>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="order">Display Order</label>
                                    <input type="number" class="form-control" name="order" value="{{ $ministry->order }}">
                                </div>

                                <div class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="is_active" value="1" {{ $ministry->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update Ministry</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- 🟢 End Edit Modal -->
            @empty
            <tr>
                <td colspan="4" class="text-center py-4">No ministries found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $ministries->links() }}
</div>

<!-- 🟢 Add Ministry Modal -->
<div class="modal fade" id="addMinistryModal" tabindex="-1" aria-labelledby="addMinistryLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="addMinistryLabel">
                    <i class="fas fa-plus-circle"></i> Add New Ministry
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.ministries.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="name">Ministry Name *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="description">Description *</label>
                        <textarea class="form-control" name="description" rows="4" required></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="ministry_head">Ministry Head</label>
                        <input type="text" class="form-control" name="ministry_head">
                    </div>

                    <div class="form-group mb-3">
                        <label for="contact_email">Contact Email</label>
                        <input type="email" class="form-control" name="contact_email">
                    </div>

                    <div class="form-group mb-3">
                        <label for="schedule">Schedule</label>
                        <textarea class="form-control" name="schedule" rows="3" placeholder="e.g., Every Sunday 9:00 AM"></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="order">Display Order</label>
                        <input type="number" class="form-control" name="order" value="0">
                    </div>

                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="is_active" value="1" checked>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Ministry</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- 🟢 End Add Modal -->
@endsection

@push('styles')
<!-- Include Bootstrap if not already loaded -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush