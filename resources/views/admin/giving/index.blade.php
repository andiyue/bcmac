@extends('layouts.admin')

@section('title', 'Giving')

@section('content')
<div class="admin-header d-flex justify-content-between align-items-center">
    <h1><i class="fas fa-heart"></i> Manage Giving Methods</h1>
    <!-- Button trigger Add Modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGivingModal">
        Add New Method
    </button>
</div>

<div class="admin-table">
    <table class="table table-bordered align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Type</th>
                <th>Account</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($givings as $giving)
            <tr>
                <td>{{ $giving->title }}</td>
                <td>{{ ucfirst($giving->type) }}</td>
                <td>{{ $giving->account_number ?? 'N/A' }}</td>
                <td>
                    @if($giving->is_active)
                        <span style="color: #28a745;">Active</span>
                    @else
                        <span style="color: #6c757d;">Inactive</span>
                    @endif
                </td>
                <td>
                    <!-- Edit Button trigger modal -->
                    <button class="btn btn-secondary btn-sm" style="padding: 0.3rem 0.8rem;" 
                        data-bs-toggle="modal" data-bs-target="#editGivingModal{{ $giving->id }}">
                        Edit
                    </button>

                    <form action="{{ route('admin.giving.destroy', $giving) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm" style="background: #dc3545; padding: 0.3rem 0.8rem;" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>

            <!-- Edit Modal -->
            <div class="modal fade" id="editGivingModal{{ $giving->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('admin.giving.update', $giving) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Giving Method</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group mb-3">
                                    <label for="title{{ $giving->id }}">Title *</label>
                                    <input type="text" id="title{{ $giving->id }}" name="title" value="{{ $giving->title }}" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="type{{ $giving->id }}">Type *</label>
                                    <select id="type{{ $giving->id }}" name="type" class="form-control" required>
                                        <option value="gcash" {{ $giving->type=='gcash' ? 'selected' : '' }}>GCash</option>
                                        <option value="paymaya" {{ $giving->type=='paymaya' ? 'selected' : '' }}>PayMaya</option>
                                        <option value="bank" {{ $giving->type=='bank' ? 'selected' : '' }}>Bank</option>
                                    </select>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="account_name{{ $giving->id }}">Account Name</label>
                                    <input type="text" id="account_name{{ $giving->id }}" name="account_name" value="{{ $giving->account_name }}" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="account_number{{ $giving->id }}">Account Number</label>
                                    <input type="text" id="account_number{{ $giving->id }}" name="account_number" value="{{ $giving->account_number }}" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="instructions{{ $giving->id }}">Instructions</label>
                                    <textarea id="instructions{{ $giving->id }}" name="instructions" class="form-control" rows="4">{{ $giving->instructions }}</textarea>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="order{{ $giving->id }}">Display Order</label>
                                    <input type="number" id="order{{ $giving->id }}" name="order" value="{{ $giving->order }}" class="form-control">
                                </div>
                                <div class="form-check mb-3">
                                    <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $giving->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Update Method</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @empty
            <tr>
                <td colspan="5" class="text-center p-4">No giving methods found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addGivingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.giving.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Add Giving Method</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="title">Title *</label>
                        <input type="text" id="title" name="title" class="form-control" placeholder="e.g., GCash Donation" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="type">Type *</label>
                        <select id="type" name="type" class="form-control" required>
                            <option value="gcash">GCash</option>
                            <option value="paymaya">PayMaya</option>
                            <option value="bank">Bank</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="account_name">Account Name</label>
                        <input type="text" id="account_name" name="account_name" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label for="account_number">Account Number</label>
                        <input type="text" id="account_number" name="account_number" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label for="instructions">Instructions</label>
                        <textarea id="instructions" name="instructions" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="order">Display Order</label>
                        <input type="number" id="order" name="order" class="form-control" value="0">
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" checked>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Create Method</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div style="margin-top: 1rem;">
    {{ $givings->links() }}
</div>
@endsection

@push('styles')
<!-- Include Bootstrap if not already loaded -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush
