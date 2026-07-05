@extends('layouts.admin')

@section('title', 'Leaders')

@section('content')
<div class="admin-header d-flex justify-content-between align-items-center">
    <h1><i class="fas fa-user-tie"></i> Manage Leaders</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLeaderModal">
        Add New Leader
    </button>
</div>

<div class="admin-table mt-3">
    <table class="table table-bordered align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Role</th>
                <th>Email</th>
                <th>Status</th>
                <th width="180">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaders as $leader)
            <tr>
                <td>
                    <img src="{{ $leader->photo ? asset('storage/' . $leader->photo) : asset('images/default-avatar.png') }}" 
                         alt="Leader Image" width="60" height="60" class="rounded-circle">
                </td>
                <td>{{ $leader->name }}</td>
                <td>{{ $leader->role }}</td>
                <td>{{ $leader->email ?? 'N/A' }}</td>
                <td>
                    @if($leader->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
                <td>
                    <button 
                        class="btn btn-sm btn-secondary editLeaderBtn" 
                        data-bs-toggle="modal" 
                        data-bs-target="#editLeaderModal"
                        data-id="{{ $leader->id }}"
                        data-name="{{ $leader->name }}"
                        data-role="{{ $leader->role }}"
                        data-email="{{ $leader->email }}"
                        data-phone="{{ $leader->phone }}"
                        data-bio="{{ $leader->bio }}"
                        data-order="{{ $leader->order }}"
                        data-active="{{ $leader->is_active }}"
                        data-image="{{ $leader->photo ? asset('storage/' . $leader->photo) : asset('images/default-avatar.png') }}">
                        Edit
                    </button>

                    <form action="{{ route('admin.leaders.destroy', $leader) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this leader?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-3">No leaders found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $leaders->links() }}
</div>

{{-- ==================== ADD MODAL ==================== --}}
<div class="modal fade" id="addLeaderModal" tabindex="-1" aria-labelledby="addLeaderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.leaders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="addLeaderModalLabel">Add New Leader</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label>Leader Image</label>
                        <input type="file" name="photo" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Role *</label>
                        <input type="text" name="role" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Bio</label>
                        <textarea name="bio" rows="4" class="form-control"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label>Display Order</label>
                        <input type="number" name="order" value="0" class="form-control">
                    </div>
                    <div class="form-group form-check mb-2">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" checked>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Leader</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==================== EDIT MODAL ==================== --}}
<div class="modal fade" id="editLeaderModal" tabindex="-1" aria-labelledby="editLeaderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editLeaderForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="editLeaderModalLabel">Edit Leader</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img id="editPreviewImage" src="{{ asset('images/default-avatar.png') }}" alt="Preview" width="100" height="100" class="rounded-circle mb-2">
                        <div>
                            <label>Change Image</label>
                            <input type="file" name="photo" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label>Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Role *</label>
                        <input type="text" name="role" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label>Bio</label>
                        <textarea name="bio" rows="4" class="form-control"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label>Display Order</label>
                        <input type="number" name="order" class="form-control">
                    </div>
                    <div class="form-group form-check mb-2">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input">
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Leader</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==================== JS TO FILL EDIT FORM & IMAGE PREVIEW ==================== --}}
<script>
document.addEventListener("DOMContentLoaded", function() {
    const editButtons = document.querySelectorAll('.editLeaderBtn');
    const editForm = document.getElementById('editLeaderForm');
    const previewImg = document.getElementById('editPreviewImage');
    const fileInput = editForm.querySelector('input[name="photo"]');

    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            editForm.action = `/admin/leaders/${id}`;

            editForm.querySelector('[name="name"]').value = this.dataset.name;
            editForm.querySelector('[name="role"]').value = this.dataset.role;
            editForm.querySelector('[name="email"]').value = this.dataset.email;
            editForm.querySelector('[name="phone"]').value = this.dataset.phone;
            editForm.querySelector('[name="bio"]').value = this.dataset.bio;
            editForm.querySelector('[name="order"]').value = this.dataset.order;

            const isActiveCheckbox = editForm.querySelector('[name="is_active"]');
            isActiveCheckbox.checked = this.dataset.active == 1;

            // Set preview image
            previewImg.src = this.dataset.image;

            // Clear file input
            fileInput.value = '';
        });
    });

    // Live preview when selecting a new image
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImg.src = event.target.result;
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
});
</script>

@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush
