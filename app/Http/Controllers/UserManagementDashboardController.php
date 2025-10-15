<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\RolePermissionService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class UserManagementDashboardController extends Controller
{
    protected $rolePermissionService;

    public function __construct(RolePermissionService $rolePermissionService)
    {
        $this->rolePermissionService = $rolePermissionService;
    }

    /**
     * Display the user management dashboard
     */
    public function index()
    {
        // Get user statistics
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();
        $newUsersThisMonth = User::whereMonth('created_at', now()->month)->count();

        // Get role statistics
        $roleStats = $this->rolePermissionService->getRoleStatistics();
        $totalRoles = Role::count();
        $totalPermissions = Permission::count();

        // Get recent users
        $recentUsers = User::with('roles')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get users by role
        $usersByRole = [];
        foreach ($roleStats as $stat) {
            $usersByRole[] = [
                'role' => $stat['name'],
                'count' => $stat['user_count'],
                'percentage' => $totalUsers > 0 ? round(($stat['user_count'] / $totalUsers) * 100, 1) : 0
            ];
        }

        // Get permission statistics
        $permissionStats = Permission::withCount('roles')->get();
        $mostUsedPermissions = $permissionStats->sortByDesc('roles_count')->take(5);

        // Get user activity (placeholder - would need audit log implementation)
        $recentActivity = collect([
            (object)['user' => 'System', 'action' => 'User created', 'time' => now()->subMinutes(5)],
            (object)['user' => 'Admin', 'action' => 'Role updated', 'time' => now()->subMinutes(15)],
            (object)['user' => 'Manager', 'action' => 'Permission assigned', 'time' => now()->subMinutes(30)],
        ]);

        return view('user-management.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'newUsersThisMonth',
            'roleStats',
            'totalRoles',
            'totalPermissions',
            'recentUsers',
            'usersByRole',
            'mostUsedPermissions',
            'recentActivity'
        ));
    }

    /**
     * Get user management analytics data
     */
    public function analytics(Request $request)
    {
        $period = $request->get('period', '30'); // days

        // Get user creation data for the specified period
        $userCreationData = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', now()->subDays($period))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        // Get role distribution
        $roleDistribution = DB::table('model_has_roles')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->select('roles.name', DB::raw('COUNT(*) as count'))
            ->groupBy('roles.name')
            ->get();

        // Get permission usage
        $permissionUsage = DB::table('role_has_permissions')
            ->join('permissions', 'role_has_permissions.permission_id', '=', 'permissions.id')
            ->select('permissions.name', DB::raw('COUNT(*) as count'))
            ->groupBy('permissions.name')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'userCreationData' => $userCreationData,
            'roleDistribution' => $roleDistribution,
            'permissionUsage' => $permissionUsage,
        ]);
    }

    /**
     * Get user management summary
     */
    public function summary()
    {
        $summary = [
            'totalUsers' => User::count(),
            'activeUsers' => User::where('is_active', true)->count(),
            'totalRoles' => Role::count(),
            'totalPermissions' => Permission::count(),
            'usersWithMultipleRoles' => User::whereHas('roles', function($query) {
                $query->havingRaw('COUNT(*) > 1');
            })->count(),
            'usersWithDirectPermissions' => User::whereHas('permissions')->count(),
        ];

        return response()->json($summary);
    }
}
