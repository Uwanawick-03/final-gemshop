<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // User Management
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.manage',
            
            // Role Management
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            'roles.manage',
            
            // Permission Management
            'permissions.view',
            'permissions.create',
            'permissions.edit',
            'permissions.delete',
            'permissions.manage',
            
            // Dashboard
            'dashboard.view',
            
            // Inventory Management
            'inventory.view',
            'inventory.manage',
            'inventory.create',
            'inventory.edit',
            'inventory.delete',
            
            // Sales Management
            'sales.view',
            'sales.manage',
            'sales.create',
            'sales.edit',
            'sales.delete',
            
            // Customer Management
            'customers.view',
            'customers.manage',
            'customers.create',
            'customers.edit',
            'customers.delete',
            
            // Supplier Management
            'suppliers.view',
            'suppliers.manage',
            'suppliers.create',
            'suppliers.edit',
            'suppliers.delete',
            
            // Reports
            'reports.view',
            'reports.export',
            
            // Settings
            'settings.manage',
            'settings.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $user = Role::firstOrCreate(['name' => 'user']);

        // Assign permissions to roles
        $superAdmin->syncPermissions(Permission::all());

        $admin->syncPermissions([
            'users.view', 'users.create', 'users.edit', 'users.delete', 'users.manage',
            'roles.view', 'roles.create', 'roles.edit', 'roles.delete', 'roles.manage',
            'permissions.view', 'permissions.create', 'permissions.edit', 'permissions.delete', 'permissions.manage',
            'dashboard.view',
            'inventory.view', 'inventory.manage', 'inventory.create', 'inventory.edit', 'inventory.delete',
            'sales.view', 'sales.manage', 'sales.create', 'sales.edit', 'sales.delete',
            'customers.view', 'customers.manage', 'customers.create', 'customers.edit', 'customers.delete',
            'suppliers.view', 'suppliers.manage', 'suppliers.create', 'suppliers.edit', 'suppliers.delete',
            'reports.view', 'reports.export',
            'settings.manage', 'settings.view',
        ]);

        $manager->syncPermissions([
            'users.view', 'users.edit',
            'dashboard.view',
            'inventory.view', 'inventory.manage', 'inventory.create', 'inventory.edit',
            'sales.view', 'sales.manage', 'sales.create', 'sales.edit',
            'customers.view', 'customers.manage', 'customers.create', 'customers.edit',
            'suppliers.view', 'suppliers.manage', 'suppliers.create', 'suppliers.edit',
            'reports.view', 'reports.export',
            'settings.view',
        ]);

        $user->syncPermissions([
            'dashboard.view',
            'inventory.view',
            'sales.view',
            'customers.view',
            'suppliers.view',
        ]);

        // Create a super admin user if it doesn't exist
        $superAdminUser = User::where('email', 'admin@example.com')->first();
        if (!$superAdminUser) {
            $superAdminUser = User::create([
                'name' => 'Super Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]);
        }

        // Assign super admin role
        if (!$superAdminUser->hasRole('super-admin')) {
            $superAdminUser->assignRole('super-admin');
        }
    }
}
