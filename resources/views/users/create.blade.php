@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="fas fa-user-plus me-2"></i>Create New User</h2>
        <p class="text-muted mb-0">Add a new user to the system</p>
    </div>
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Users
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">User Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf
                    
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Basic Information</h6>
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Account Settings -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">Account Settings</h6>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Minimum 8 characters</div>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                           value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Active User
                                    </label>
                                </div>
                                <div class="form-text">Inactive users cannot log in</div>
                            </div>
                        </div>
                    </div>

                    <!-- Roles Section -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">Assign Roles</h6>
                            <div class="row">
                                @foreach($roles as $role)
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="role_{{ $role->id }}" name="roles[]" 
                                                   value="{{ $role->name }}" 
                                                   {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="role_{{ $role->id }}">
                                                <strong>{{ ucfirst($role->name) }}</strong>
                                                @if($role->description)
                                                    <br><small class="text-muted">{{ $role->description }}</small>
                                                @endif
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('roles')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Direct Permissions Section -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">Direct Permissions (Optional)</h6>
                            <p class="text-muted small">Assign specific permissions directly to this user, in addition to role permissions.</p>
                            
                            @foreach($permissions as $category => $categoryPermissions)
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">{{ ucfirst($category) }} Permissions</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            @foreach($categoryPermissions as $permission)
                                                <div class="col-md-6 mb-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" 
                                                               id="permission_{{ $permission->id }}" name="direct_permissions[]" 
                                                               value="{{ $permission->id }}" 
                                                               {{ in_array($permission->id, old('direct_permissions', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                            {{ ucfirst(str_replace(['.', '_'], [' ', ' '], $permission->name)) }}
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Create User
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Help Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Creating Users</h6>
            </div>
            <div class="card-body">
                <h6 class="text-primary">Required Fields</h6>
                <ul class="list-unstyled small">
                    <li><i class="fas fa-check text-success me-1"></i> Full Name</li>
                    <li><i class="fas fa-check text-success me-1"></i> Email Address</li>
                    <li><i class="fas fa-check text-success me-1"></i> Password</li>
                    <li><i class="fas fa-check text-success me-1"></i> At least one role</li>
                </ul>

                <h6 class="text-primary mt-3">Role Assignment</h6>
                <p class="small text-muted">
                    Users can have multiple roles. Each role comes with its own set of permissions.
                </p>

                <h6 class="text-primary mt-3">Direct Permissions</h6>
                <p class="small text-muted">
                    You can assign specific permissions directly to users, in addition to their role permissions.
                </p>
            </div>
        </div>

        <!-- Role Information -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Available Roles</h6>
            </div>
            <div class="card-body">
                @forelse($roles as $role)
                    <div class="mb-3">
                        <h6 class="mb-1">{{ ucfirst($role->name) }}</h6>
                        @if($role->description)
                            <p class="small text-muted mb-1">{{ $role->description }}</p>
                        @endif
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            {{ $role->permissions()->count() }} permissions
                        </small>
                    </div>
                @empty
                    <p class="text-muted">No roles available</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password strength indicator
    const passwordInput = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    
    function checkPasswordMatch() {
        if (passwordConfirmation.value && passwordInput.value !== passwordConfirmation.value) {
            passwordConfirmation.setCustomValidity('Passwords do not match');
        } else {
            passwordConfirmation.setCustomValidity('');
        }
    }
    
    passwordInput.addEventListener('input', checkPasswordMatch);
    passwordConfirmation.addEventListener('input', checkPasswordMatch);
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const roleCheckboxes = document.querySelectorAll('input[name="roles[]"]:checked');
        if (roleCheckboxes.length === 0) {
            e.preventDefault();
            alert('Please select at least one role for the user.');
            return false;
        }
    });
});
</script>

<style>
.form-check-label {
    cursor: pointer;
}

.card-header h6 {
    color: #495057;
}

.text-primary {
    color: #0d6efd !important;
}

hr {
    border-color: #dee2e6;
}
</style>
@endsection