<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\RolePermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    protected $rolePermissionService;

    public function __construct(RolePermissionService $rolePermissionService)
    {
        $this->rolePermissionService = $rolePermissionService;
    }

    public function index(Request $request)
    {
        $query = User::with('roles');

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $roleName = $request->string('role');
            $query->whereHas('roles', function($q) use ($roleName) {
                $q->where('name', $roleName);
            });
        }

        if ($request->filled('status')) {
            $status = $request->string('status');
            if ($status === 'active') $query->where('is_active', true);
            if ($status === 'inactive') $query->where('is_active', false);
        }

        $users = $query->paginate(20);
        $roles = Role::all();
        $roleStats = $this->rolePermissionService->getRoleStatistics();

        return view('users.index', compact('users', 'roles', 'roleStats'));
    }

    public function create()
    {
        $roles = Role::all();
        $permissions = $this->rolePermissionService->getPermissionsGrouped();
        return view('users.create', compact('roles', 'permissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:50',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
            'password' => 'required|string|min:8|confirmed',
            'is_active' => 'sometimes|boolean',
            'direct_permissions' => 'sometimes|array',
            'direct_permissions.*' => 'exists:permissions,id',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'password' => Hash::make($validated['password']),
        ]);

        // Assign roles
        $user->assignRole($validated['roles']);

        // Assign direct permissions if any (convert IDs to Permission models)
        if (!empty($validated['direct_permissions'])) {
            $directPermissions = Permission::whereIn('id', $validated['direct_permissions'])->get();
            if ($directPermissions->isNotEmpty()) {
                $user->syncPermissions($directPermissions);
            }
        }

        Log::info("User created", [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'roles' => $validated['roles'],
            'created_by' => auth()->id()
        ]);

        return redirect()->route('users.show', $user)->with('success', 'User created successfully');
    }

    public function show(User $user)
    {
        $userRolesAndPermissions = $this->rolePermissionService->getUserRolesAndPermissions($user->id);
        return view('users.show', compact('user', 'userRolesAndPermissions'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $permissions = $this->rolePermissionService->getPermissionsGrouped();
        $userRolesAndPermissions = $this->rolePermissionService->getUserRolesAndPermissions($user->id);
        
        return view('users.edit', compact('user', 'roles', 'permissions', 'userRolesAndPermissions'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:50',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
            'password' => 'nullable|string|min:8|confirmed',
            'is_active' => 'sometimes|boolean',
            'direct_permissions' => 'sometimes|array',
            'direct_permissions.*' => 'exists:permissions,id',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->is_active = $request->boolean('is_active');
        
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        
        $user->save();

        // Update roles
        $user->syncRoles($validated['roles']);

        // Update direct permissions (convert IDs to Permission models)
        if ($request->has('direct_permissions')) {
            $directPermissionIds = $validated['direct_permissions'] ?? [];
            $directPermissions = Permission::whereIn('id', $directPermissionIds)->get();
            $user->syncPermissions($directPermissions);
        }

        Log::info("User updated", [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'roles' => $validated['roles'],
            'updated_by' => auth()->id()
        ]);

        return redirect()->route('users.show', $user)->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account');
        }

        Log::info("User deleted", [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'deleted_by' => auth()->id()
        ]);

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully');
    }

    /**
     * Bulk operations for users
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:activate,deactivate,delete,assign_role',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'role' => 'required_if:action,assign_role|exists:roles,name'
        ]);

        $userIds = $validated['user_ids'];
        $action = $validated['action'];

        try {
            switch ($action) {
                case 'activate':
                    User::whereIn('id', $userIds)->update(['is_active' => true]);
                    $message = 'Users activated successfully';
                    break;
                case 'deactivate':
                    User::whereIn('id', $userIds)->update(['is_active' => false]);
                    $message = 'Users deactivated successfully';
                    break;
                case 'delete':
                    User::whereIn('id', $userIds)->where('id', '!=', auth()->id())->delete();
                    $message = 'Users deleted successfully';
                    break;
                case 'assign_role':
                    $users = User::whereIn('id', $userIds)->get();
                    foreach ($users as $user) {
                        $user->assignRole($validated['role']);
                    }
                    $message = 'Role assigned to users successfully';
                    break;
            }

            Log::info("Bulk user action performed", [
                'action' => $action,
                'user_count' => count($userIds),
                'performed_by' => auth()->id()
            ]);

            return redirect()->route('users.index')->with('success', $message);
        } catch (\Exception $e) {
            Log::error("Bulk user action failed", [
                'action' => $action,
                'error' => $e->getMessage(),
                'performed_by' => auth()->id()
            ]);
            return back()->with('error', 'Bulk action failed: ' . $e->getMessage());
        }
    }

    /**
     * Get user activity/audit log
     */
    public function activity(User $user)
    {
        // This would typically query an audit log table
        // For now, we'll return a placeholder
        $activities = collect(); // Placeholder for audit log data
        
        return view('users.activity', compact('user', 'activities'));
    }
}


