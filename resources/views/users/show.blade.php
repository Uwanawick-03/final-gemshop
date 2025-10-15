@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="fas fa-user me-2"></i>{{ $user->name }}</h2>
        <p class="text-muted mb-0">User profile and permissions</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Users
        </a>
        <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">
            <i class="fas fa-edit me-1"></i> Edit User
        </a>
    </div>
</div>

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- User Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">User Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Full Name</label>
                            <p class="mb-0">{{ $user->name }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email Address</label>
                            <p class="mb-0">
                                <a href="mailto:{{ $user->email }}" class="text-decoration-none">{{ $user->email }}</a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Phone Number</label>
                            <p class="mb-0">{{ $user->phone ?? 'Not provided' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Account Status</label>
                            <p class="mb-0">
                                @if($user->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Created</label>
                            <p class="mb-0">{{ $user->created_at?->format('M d, Y \a\t g:i A') ?? 'Unknown' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Last Updated</label>
                            <p class="mb-0">{{ $user->updated_at?->format('M d, Y \a\t g:i A') ?? 'Unknown' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Roles and Permissions -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Roles & Permissions</h5>
            </div>
            <div class="card-body">
                <!-- Roles -->
                <div class="mb-4">
                    <h6 class="text-primary mb-3">Assigned Roles</h6>
                    @forelse($userRolesAndPermissions['roles'] as $role)
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ ucfirst($role->name) }}</h6>
                                        @if($role->description)
                                            <small class="text-muted">{{ $role->description }}</small>
                                        @endif
                                    </div>
                                    <span class="badge bg-primary">{{ $role->permissions()->count() }} permissions</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3">
                            <i class="fas fa-user-shield fa-2x text-muted mb-2"></i>
                            <p class="text-muted">No roles assigned</p>
                        </div>
                    @endforelse
                </div>

                <!-- Direct Permissions -->
                @if($userRolesAndPermissions['direct_permissions']->count() > 0)
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">Direct Permissions</h6>
                        <div class="row">
                            @foreach($userRolesAndPermissions['direct_permissions'] as $permission)
                                <div class="col-md-6 mb-2">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-shield-alt text-success me-2"></i>
                                        <span>{{ ucfirst(str_replace(['.', '_'], [' ', ' '], $permission->name)) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- All Permissions Summary -->
                <div>
                    <h6 class="text-primary mb-3">All Permissions ({{ $userRolesAndPermissions['permissions']->count() }})</h6>
                    <div class="row">
                        @php
                            $groupedPermissions = $userRolesAndPermissions['permissions']->groupBy(function($permission) {
                                $parts = explode('.', $permission->name);
                                return $parts[0] ?? 'General';
                            });
                        @endphp
                        
                        @foreach($groupedPermissions as $category => $permissions)
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-header py-2">
                                        <h6 class="mb-0">{{ ucfirst($category) }}</h6>
                                    </div>
                                    <div class="card-body py-2">
                                        @foreach($permissions as $permission)
                                            <div class="d-flex align-items-center mb-1">
                                                <i class="fas fa-check text-success me-2" style="font-size: 0.8em;"></i>
                                                <small>{{ ucfirst(str_replace(['.', '_'], [' ', ' '], $permission->name)) }}</small>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- User Avatar -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-0">{{ $user->email }}</p>
                <div class="mt-3">
                    @if($user->is_active)
                        <span class="badge bg-success">Active User</span>
                    @else
                        <span class="badge bg-secondary">Inactive User</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Edit User
                    </a>
                    <a href="{{ route('users.activity', $user) }}" class="btn btn-outline-info">
                        <i class="fas fa-history me-2"></i>View Activity
                    </a>
                    @if(auth()->id() !== $user->id)
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash me-2"></i>Delete User
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Statistics</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-primary mb-0">{{ $userRolesAndPermissions['roles']->count() }}</h4>
                        <small class="text-muted">Roles</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success mb-0">{{ $userRolesAndPermissions['permissions']->count() }}</h4>
                        <small class="text-muted">Permissions</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 80px;
    height: 80px;
    font-size: 24px;
    font-weight: 600;
}

.text-primary {
    color: #0d6efd !important;
}

.card-header h6 {
    color: #495057;
}

.badge {
    font-size: 0.75em;
}
</style>
@endsection