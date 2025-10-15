@extends('layouts.app')

@section('title', 'User Activity')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="fas fa-history me-2"></i>User Activity</h2>
        <p class="text-muted mb-0">Activity log for {{ $user->name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Users
        </a>
        <a href="{{ route('users.show', $user) }}" class="btn btn-outline-info">
            <i class="fas fa-user me-1"></i> View User
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Activity Log</h5>
            </div>
            <div class="card-body">
                @forelse($activities as $activity)
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">{{ $activity->description ?? 'Activity' }}</h6>
                                    <p class="text-muted mb-0">{{ $activity->created_at?->format('M d, Y \a\t g:i A') ?? 'Unknown time' }}</p>
                                </div>
                                <span class="badge bg-secondary">{{ $activity->event ?? 'Unknown' }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No activity found</h5>
                        <p class="text-muted">This user hasn't performed any actions yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- User Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">User Information</h6>
            </div>
            <div class="card-body text-center">
                <div class="avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <h6 class="mb-1">{{ $user->name }}</h6>
                <p class="text-muted mb-0">{{ $user->email }}</p>
                <div class="mt-2">
                    @if($user->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Activity Summary -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Activity Summary</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-primary mb-0">{{ $activities->count() }}</h4>
                        <small class="text-muted">Total Activities</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success mb-0">{{ $activities->where('event', 'created')->count() }}</h4>
                        <small class="text-muted">Created</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
}

.avatar-lg {
    width: 80px;
    height: 80px;
    font-size: 24px;
    font-weight: 600;
}
</style>
@endsection
