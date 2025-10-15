@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="fas fa-users me-2"></i>User Management</h2>
        <p class="text-muted mb-0">Manage system users, roles, and permissions</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-user-shield me-1"></i> Manage Roles
        </a>
        <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-shield-alt me-1"></i> Manage Permissions
        </a>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> New User
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $users->total() }}</h4>
                        <p class="mb-0">Total Users</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $users->where('is_active', true)->count() }}</h4>
                        <p class="mb-0">Active Users</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-check fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $users->where('is_active', false)->count() }}</h4>
                        <p class="mb-0">Inactive Users</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-times fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $roles->count() }}</h4>
                        <p class="mb-0">Total Roles</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-shield fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Users</h5>
            </div>
            <div class="card-body">
                <!-- Search and Filter Form -->
                <form method="GET" action="{{ route('users.index') }}" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, email, phone">
                    </div>
                    <div class="col-md-3">
                        <select name="role" class="form-select">
                            <option value="">All Roles</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" @selected(request('role')===$role->name)>{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Any Status</option>
                            <option value="active" @selected(request('status')==='active')>Active</option>
                            <option value="inactive" @selected(request('status')==='inactive')>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="fas fa-search me-1"></i> Filter
                        </button>
                    </div>
                </form>

                <!-- Bulk Actions -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form id="bulkForm" method="POST" action="{{ route('users.bulk-action') }}">
                            @csrf
                            <div class="input-group">
                                <select name="action" class="form-select" id="bulkAction">
                                    <option value="">Bulk Actions</option>
                                    <option value="activate">Activate Selected</option>
                                    <option value="deactivate">Deactivate Selected</option>
                                    <option value="assign_role">Assign Role</option>
                                    <option value="delete">Delete Selected</option>
                                </select>
                                <select name="role" class="form-select" id="bulkRole" style="display: none;">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-outline-secondary" type="submit" id="bulkSubmit" disabled>
                                    <i class="fas fa-check me-1"></i> Apply
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-outline-secondary" onclick="selectAll()">
                            <i class="fas fa-check-square me-1"></i> Select All
                        </button>
                        <button class="btn btn-outline-secondary" onclick="deselectAll()">
                            <i class="fas fa-square me-1"></i> Deselect All
                        </button>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>
                                    <input type="checkbox" id="selectAll" onchange="toggleAll(this)">
                                </th>
                                <th>User</th>
                                <th>Contact</th>
                                <th>Roles</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>
                                        @if(auth()->id() !== $user->id)
                                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" class="user-checkbox">
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0">
                                                    <a href="{{ route('users.show', $user) }}" class="text-decoration-none">
                                                        {{ $user->name }}
                                                    </a>
                                                </h6>
                                                <small class="text-muted">ID: {{ $user->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-medium">{{ $user->email }}</div>
                                            <small class="text-muted">{{ $user->phone ?? 'No phone' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @forelse($user->roles as $role)
                                            <span class="badge bg-secondary me-1">{{ ucfirst($role->name) }}</span>
                                        @empty
                                            <span class="text-muted">No roles</span>
                                        @endforelse
                                    </td>
                                    <td>
                                        @if($user->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $user->updated_at?->diffForHumans() ?? 'Never' }}</small>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-outline-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if(auth()->id() !== $user->id)
                                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this user?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No users found</h5>
                                        <p class="text-muted">Try adjusting your search criteria</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $users->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Role Statistics -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Role Distribution</h6>
            </div>
            <div class="card-body">
                @forelse($roleStats as $stat)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-medium">{{ ucfirst($stat['name']) }}</span>
                        <span class="badge bg-primary">{{ $stat['user_count'] }} users</span>
                    </div>
                @empty
                    <p class="text-muted">No role statistics available</p>
                @endforelse
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('users.create') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Add New User
                    </a>
                    <a href="{{ route('roles.create') }}" class="btn btn-outline-primary">
                        <i class="fas fa-user-shield me-2"></i>Create Role
                    </a>
                    <a href="{{ route('permissions.create') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-shield-alt me-2"></i>Create Permission
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bulkAction = document.getElementById('bulkAction');
    const bulkRole = document.getElementById('bulkRole');
    const bulkSubmit = document.getElementById('bulkSubmit');
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    const selectAllCheckbox = document.getElementById('selectAll');

    // Show/hide role selector based on bulk action
    bulkAction.addEventListener('change', function() {
        if (this.value === 'assign_role') {
            bulkRole.style.display = 'block';
        } else {
            bulkRole.style.display = 'none';
        }
    });

    // Enable/disable bulk submit button
    function updateBulkSubmit() {
        const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
        bulkSubmit.disabled = checkedBoxes.length === 0 || !bulkAction.value;
    }

    userCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkSubmit);
    });

    bulkAction.addEventListener('change', updateBulkSubmit);

    // Bulk form submission
    document.getElementById('bulkForm').addEventListener('submit', function(e) {
        const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
        if (checkedBoxes.length === 0) {
            e.preventDefault();
            alert('Please select at least one user.');
            return;
        }

        if (bulkAction.value === 'delete') {
            if (!confirm('Are you sure you want to delete the selected users?')) {
                e.preventDefault();
                return;
            }
        }

        // Add selected user IDs to form
        checkedBoxes.forEach(checkbox => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'user_ids[]';
            input.value = checkbox.value;
            this.appendChild(input);
        });
    });
});

function selectAll() {
    document.querySelectorAll('.user-checkbox').forEach(checkbox => {
        checkbox.checked = true;
    });
    document.getElementById('selectAll').checked = true;
    updateBulkSubmit();
}

function deselectAll() {
    document.querySelectorAll('.user-checkbox').forEach(checkbox => {
        checkbox.checked = false;
    });
    document.getElementById('selectAll').checked = false;
    updateBulkSubmit();
}

function toggleAll(checkbox) {
    document.querySelectorAll('.user-checkbox').forEach(cb => {
        cb.checked = checkbox.checked;
    });
    updateBulkSubmit();
}

function updateBulkSubmit() {
    const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
    const bulkAction = document.getElementById('bulkAction');
    const bulkSubmit = document.getElementById('bulkSubmit');
    bulkSubmit.disabled = checkedBoxes.length === 0 || !bulkAction.value;
}
</script>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: 600;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #6c757d;
}

.btn-group .btn {
    border-radius: 0.375rem;
}

.btn-group .btn:not(:last-child) {
    margin-right: 2px;
}
</style>
@endsection



