@extends('layouts.admin')

@section('title', 'Sermons')

@section('content')
<div class="admin-header d-flex justify-content-between align-items-center mb-3">
    <h1><i class="fas fa-microphone-alt"></i> Manage Sermons</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSermonModal">
        <i class="fas fa-plus-circle"></i> Add New Sermon
    </button>
</div>

<div class="admin-table">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Preacher</th>
                <th>Date</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sermons as $sermon)
            <tr>
                <td>{{ $sermon->title }}</td>
                <td>{{ $sermon->preacher }}</td>
                <td>{{ \Carbon\Carbon::parse($sermon->sermon_date)->format('M d, Y') }}</td>
                <td>{{ $sermon->category }}</td>
                <td>
                    <button class="btn btn-secondary btn-sm" 
                            data-bs-toggle="modal" 
                            data-bs-target="#editSermonModal{{ $sermon->id }}">
                        Edit
                    </button>

                    <form action="{{ route('admin.sermons.destroy', $sermon) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>

            <!-- 🟢 Edit Sermon Modal -->
            <div class="modal fade" id="editSermonModal{{ $sermon->id }}" tabindex="-1" aria-labelledby="editSermonLabel{{ $sermon->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title" id="editSermonLabel{{ $sermon->id }}"><i class="fas fa-edit"></i> Edit Sermon</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('admin.sermons.update', $sermon) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="form-group mb-3">
                                    <label for="title">Title *</label>
                                    <input type="text" class="form-control" name="title" value="{{ $sermon->title }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="preacher">Preacher *</label>
                                    <input type="text" class="form-control" name="preacher" value="{{ $sermon->preacher }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sermon_date">Sermon Date *</label>
                                    <input type="date" class="form-control" name="sermon_date" value="{{ $sermon->sermon_date }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="category">Category *</label>
                                    <select class="form-control" name="category" required>
                                        <option value="Sunday Service" {{ $sermon->category == 'Sunday Service' ? 'selected' : '' }}>Sunday Service</option>
                                        <option value="Wednesday Prayer" {{ $sermon->category == 'Wednesday Prayer' ? 'selected' : '' }}>Wednesday Prayer</option>
                                        <option value="Youth" {{ $sermon->category == 'Youth' ? 'selected' : '' }}>Youth</option>
                                        <option value="Special Event" {{ $sermon->category == 'Special Event' ? 'selected' : '' }}>Special Event</option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="video_link">Video Link</label>
                                    <input type="url" class="form-control" name="video_link" value="{{ $sermon->video_link }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" name="description" rows="3">{{ $sermon->description }}</textarea>
                                </div>

                                <div class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="is_featured" value="1" {{ $sermon->is_featured ? 'checked' : '' }}>
                                    <label class="form-check-label">Featured on Homepage</label>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update Sermon</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- 🟢 End Edit Sermon Modal -->
            @empty
            <tr>
                <td colspan="5" class="text-center py-4">No sermons found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $sermons->links() }}
</div>

<!-- 🟢 Add Sermon Modal -->
<div class="modal fade" id="addSermonModal" tabindex="-1" aria-labelledby="addSermonLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="addSermonLabel"><i class="fas fa-plus-circle"></i> Add New Sermon</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.sermons.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="title">Title *</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="preacher">Preacher *</label>
                        <input type="text" class="form-control" name="preacher" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="sermon_date">Sermon Date *</label>
                        <input type="date" class="form-control" name="sermon_date" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="category">Category *</label>
                        <select class="form-control" name="category" required>
                            <option value="Sunday Service">Sunday Service</option>
                            <option value="Wednesday Prayer">Wednesday Prayer</option>
                            <option value="Youth">Youth</option>
                            <option value="Special Event">Special Event</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="video_link">Video Link</label>
                        <input type="url" class="form-control" name="video_link" placeholder="https://www.youtube.com/embed/...">
                    </div>

                    <div class="form-group mb-3">
                        <label for="description">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>

                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" name="is_featured" value="1">
                        <label class="form-check-label">Featured on Homepage</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Sermon</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- 🟢 End Add Sermon Modal -->
@endsection

@push('styles')
<!-- Include Bootstrap if not already loaded -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush