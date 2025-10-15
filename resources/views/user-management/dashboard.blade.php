@extends('layouts.app')

@section('title', 'User Management Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="fas fa-tachometer-alt me-2"></i>User Management Dashboard</h2>
        <p class="text-muted mb-0">Overview of users, roles, and permissions</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-users me-1"></i> Manage Users
        </a>
        <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-user-shield me-1"></i> Manage Roles
        </a>
    </div>
</div>

<!-- Key Metrics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $totalUsers }}</h4>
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
                        <h4 class="mb-0">{{ $activeUsers }}</h4>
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
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $totalRoles }}</h4>
                        <p class="mb-0">Total Roles</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-shield fa-2x opacity-75"></i>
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
                        <h4 class="mb-0">{{ $totalPermissions }}</h4>
                        <p class="mb-0">Total Permissions</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-shield-alt fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- User Statistics -->
    <div class="col-lg-8">
        <!-- Role Distribution Chart -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Role Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="roleDistributionChart" height="300"></canvas>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Users</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Roles</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $user->name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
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
                                    <td>{{ $user->created_at?->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No users found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Permission Usage -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Most Used Permissions</h5>
            </div>
            <div class="card-body">
                @forelse($mostUsedPermissions as $permission)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>{{ ucfirst(str_replace(['.', '_'], [' ', ' '], $permission->name)) }}</span>
                        <span class="badge bg-primary">{{ $permission->roles_count }} roles</span>
                    </div>
                @empty
                    <p class="text-muted">No permission data available</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Quick Stats -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Quick Statistics</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <h4 class="text-success mb-0">{{ $activeUsers }}</h4>
                        <small class="text-muted">Active</small>
                    </div>
                    <div class="col-6 mb-3">
                        <h4 class="text-warning mb-0">{{ $inactiveUsers }}</h4>
                        <small class="text-muted">Inactive</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-info mb-0">{{ $newUsersThisMonth }}</h4>
                        <small class="text-muted">This Month</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-primary mb-0">{{ $totalRoles }}</h4>
                        <small class="text-muted">Roles</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Distribution -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Users by Role</h6>
            </div>
            <div class="card-body">
                @forelse($usersByRole as $roleData)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="fw-medium">{{ ucfirst($roleData['role']) }}</span>
                            <div class="progress mt-1" style="height: 4px;">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ $roleData['percentage'] }}%"></div>
                            </div>
                        </div>
                        <span class="badge bg-primary">{{ $roleData['count'] }}</span>
                    </div>
                @empty
                    <p class="text-muted">No role data available</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Recent Activity</h6>
            </div>
            <div class="card-body">
                @forelse($recentActivity as $activity)
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm bg-info text-white rounded-circle d-flex align-items-center justify-content-center">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2">
                            <div class="fw-medium">{{ $activity->user }}</div>
                            <div class="text-muted small">{{ $activity->action }}</div>
                            <div class="text-muted small">{{ $activity->time->diffForHumans() }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">No recent activity</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Role Distribution Chart
    const roleData = @json($usersByRole);
    const ctx = document.getElementById('roleDistributionChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: roleData.map(item => item.role.charAt(0).toUpperCase() + item.role.slice(1)),
            datasets: [{
                data: roleData.map(item => item.count),
                backgroundColor: [
                    '#0d6efd',
                    '#198754',
                    '#ffc107',
                    '#dc3545',
                    '#6f42c1',
                    '#20c997',
                    '#fd7e14'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
});
</script>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: 600;
}

.card-header h5, .card-header h6 {
    color: #495057;
}

.progress {
    background-color: #e9ecef;
}

.badge {
    font-size: 0.75em;
}
</style>
@endsection
