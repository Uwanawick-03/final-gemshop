<?php

namespace App\Services;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class RolePermissionService
{
    /**
     * Get all roles with their permissions
     */
    public function getAllRolesWithPermissions()
    {
        return Role::with('permissions')->get();
    }

    /**
     * Get all permissions grouped by category
     */
    public function getPermissionsGrouped()
    {
        $permissions = Permission::all();
        
        $grouped = [];
        foreach ($permissions as $permission) {
            $parts = explode('.', $permission->name);
            $category = $parts[0] ?? 'General';
            
            if (!isset($grouped[$category])) {
                $grouped[$category] = [];
            }
            
            $grouped[$category][] = $permission;
        }
        
        return $grouped;
    }

    /**
     * Create a new role with permissions
     */
    public function createRole($name, $permissions = [], $description = null)
    {
        DB::beginTransaction();
        try {
            $role = Role::create([
                'name' => $name,
                'guard_name' => 'web',
                'description' => $description
            ]);

            if (!empty($permissions)) {
                $role->syncPermissions($permissions);
            }

            Log::info("Role created: {$name}", [
                'role_id' => $role->id,
                'permissions' => $permissions,
                'created_by' => auth()->id()
            ]);

            DB::commit();
            return $role;
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Failed to create role: {$name}", [
                'error' => $e->getMessage(),
                'created_by' => auth()->id()
            ]);
            throw $e;
        }
    }

    /**
     * Update role permissions
     */
    public function updateRolePermissions($roleId, $permissions = [])
    {
        DB::beginTransaction();
        try {
            $role = Role::findOrFail($roleId);
            $role->syncPermissions($permissions);

            Log::info("Role permissions updated", [
                'role_id' => $roleId,
                'role_name' => $role->name,
                'permissions' => $permissions,
                'updated_by' => auth()->id()
            ]);

            DB::commit();
            return $role;
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Failed to update role permissions", [
                'role_id' => $roleId,
                'error' => $e->getMessage(),
                'updated_by' => auth()->id()
            ]);
            throw $e;
        }
    }

    /**
     * Assign role to user
     */
    public function assignRoleToUser($userId, $roleName)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($userId);
            $user->assignRole($roleName);

            Log::info("Role assigned to user", [
                'user_id' => $userId,
                'user_name' => $user->name,
                'role' => $roleName,
                'assigned_by' => auth()->id()
            ]);

            DB::commit();
            return $user;
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Failed to assign role to user", [
                'user_id' => $userId,
                'role' => $roleName,
                'error' => $e->getMessage(),
                'assigned_by' => auth()->id()
            ]);
            throw $e;
        }
    }

    /**
     * Remove role from user
     */
    public function removeRoleFromUser($userId, $roleName)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($userId);
            $user->removeRole($roleName);

            Log::info("Role removed from user", [
                'user_id' => $userId,
                'user_name' => $user->name,
                'role' => $roleName,
                'removed_by' => auth()->id()
            ]);

            DB::commit();
            return $user;
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Failed to remove role from user", [
                'user_id' => $userId,
                'role' => $roleName,
                'error' => $e->getMessage(),
                'removed_by' => auth()->id()
            ]);
            throw $e;
        }
    }

    /**
     * Get user's roles and permissions
     */
    public function getUserRolesAndPermissions($userId)
    {
        $user = User::findOrFail($userId);
        
        return [
            'roles' => $user->roles,
            'permissions' => $user->getAllPermissions(),
            'direct_permissions' => $user->getDirectPermissions()
        ];
    }

    /**
     * Check if user has permission
     */
    public function userHasPermission($userId, $permission)
    {
        $user = User::findOrFail($userId);
        return $user->hasPermissionTo($permission);
    }

    /**
     * Get users by role
     */
    public function getUsersByRole($roleName)
    {
        return User::role($roleName)->get();
    }

    /**
     * Get role statistics
     */
    public function getRoleStatistics()
    {
        $roles = Role::withCount('users')->get();
        
        return $roles->map(function ($role) {
            return [
                'name' => $role->name,
                'user_count' => $role->users_count,
                'permission_count' => $role->permissions()->count()
            ];
        });
    }

    /**
     * Create default roles and permissions
     */
    public function createDefaultRolesAndPermissions()
    {
        $defaultRoles = [
            'super-admin' => [
                'description' => 'Full system access',
                'permissions' => ['*']
            ],
            'admin' => [
                'description' => 'Administrative access',
                'permissions' => [
                    'users.view', 'users.create', 'users.edit', 'users.delete',
                    'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
                    'permissions.view', 'permissions.create', 'permissions.edit', 'permissions.delete',
                    'reports.view', 'settings.manage'
                ]
            ],
            'manager' => [
                'description' => 'Management access',
                'permissions' => [
                    'users.view', 'users.edit',
                    'reports.view',
                    'inventory.manage', 'sales.manage', 'customers.manage'
                ]
            ],
            'user' => [
                'description' => 'Basic user access',
                'permissions' => [
                    'dashboard.view',
                    'inventory.view', 'sales.view', 'customers.view'
                ]
            ]
        ];

        foreach ($defaultRoles as $roleName => $config) {
            if (!Role::where('name', $roleName)->exists()) {
                $this->createRole($roleName, $config['permissions'], $config['description']);
            }
        }
    }
}
