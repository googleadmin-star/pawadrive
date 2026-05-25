<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use App\Models\Folder;
use App\Models\File;
use App\Models\AuditLog;
use App\Models\FilePermission;
use App\Models\Setting;
use App\Models\Collaborator;
use App\Services\AuditService;
use App\Services\GoogleWorkspaceService;
use App\Services\GoogleDriveSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    protected AuditService $auditService;
    protected GoogleWorkspaceService $googleWorkspace;
    protected GoogleDriveSyncService $driveSync;

    public function __construct(
        AuditService $auditService,
        GoogleWorkspaceService $googleWorkspace,
        GoogleDriveSyncService $driveSync
    ) {
        $this->auditService = $auditService;
        $this->googleWorkspace = $googleWorkspace;
        $this->driveSync = $driveSync;
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_departments' => Department::count(),
            'total_folders' => Folder::count(),
            'total_files' => File::count(),
            'total_storage' => File::sum('size'),
            'total_audit_logs' => AuditLog::count(),
            'total_shares' => FilePermission::whereNull('revoked_at')->count(),
            'external_shares' => Collaborator::where('is_external', true)->count(),
        ];

        $recentUsers = User::latest()->take(10)->get();
        $recentActivities = AuditLog::with('user')->latest()->take(20)->get();
        $storageByDepartment = Department::withCount('files')
            ->get()
            ->map(function ($dept) {
                $dept->storage_used = File::where('department_id', $dept->id)->sum('size');
                return $dept;
            });

        $loginActivity = AuditLog::where('action', 'login')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'recentUsers', 'recentActivities', 'storageByDepartment', 'loginActivity'
        ));
    }

    public function users()
    {
        $users = User::with('departments')->latest()->paginate(20);
        $departments = Department::all();
        return view('admin.users', compact('users', 'departments'));
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:staff,department_admin,super_admin',
            'department' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'department' => $request->department,
            'is_super_admin' => $request->role === 'super_admin',
        ]);

        if ($request->department_id) {
            $department = Department::find($request->department_id);
            if ($department) {
                $department->users()->attach($user->id, ['role' => $request->role === 'department_admin' ? 'department_admin' : 'staff']);
            }
        }

        $this->auditService->log('create_user', 'user', $user->id, "Created user: {$user->email}");

        return back()->with('success', 'User created successfully.');
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:staff,department_admin,super_admin',
            'is_active' => 'boolean',
        ]);

        $user->update([
            'name' => $request->name,
            'role' => $request->role,
            'is_super_admin' => $request->role === 'super_admin',
            'is_active' => $request->boolean('is_active', $user->is_active),
        ]);

        $this->auditService->log('update_user', 'user', $user->id, "Updated user: {$user->email}");

        return back()->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user)
    {
        if ($user->isSuperAdmin() && User::where('is_super_admin', true)->count() <= 1) {
            return back()->withErrors(['error' => 'Cannot delete the last super admin.']);
        }

        $user->delete();
        $this->auditService->log('delete_user', 'user', $user->id, "Deleted user: {$user->email}");

        return back()->with('success', 'User deleted successfully.');
    }

    public function departments()
    {
        $departments = Department::withCount(['users', 'folders', 'files'])->get();
        return view('admin.departments', compact('departments'));
    }

    public function createDepartment(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'google_group_email' => 'nullable|email',
        ]);

        $department = Department::create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'description' => $request->description,
            'color' => $request->color ?? '#6366f1',
            'google_group_email' => $request->google_group_email,
            'sort_order' => Department::max('sort_order') + 1,
        ]);

        $this->driveSync->syncDepartmentDrive($department);

        $this->auditService->log('create_department', 'department', $department->id, "Created department: {$department->name}");

        return back()->with('success', 'Department created successfully.');
    }

    public function updateDepartment(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'is_active' => 'boolean',
        ]);

        $department->update($request->only(['name', 'description', 'color', 'is_active']));

        $this->auditService->log('update_department', 'department', $department->id, "Updated department: {$department->name}");

        return back()->with('success', 'Department updated successfully.');
    }

    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->action) {
            $query->where('action', $request->action);
        }
        if ($request->severity) {
            $query->where('severity', $request->severity);
        }
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $logs = $query->latest()->paginate(50);
        $actions = AuditLog::select('action')->distinct()->pluck('action');

        return view('admin.audit-logs', compact('logs', 'actions'));
    }

    public function settings()
    {
        $settings = Setting::all()->groupBy('group');
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            Setting::setValue($key, $value);
        }

        $this->auditService->log('update_settings', 'settings', null, 'Settings updated');

        return back()->with('success', 'Settings updated successfully.');
    }

    public function workspaceIntegration()
    {
        $quota = $this->googleWorkspace->getDriveQuota();
        $syncedUsers = cache()->get('workspace_users_count', 0);
        $syncedGroups = cache()->get('workspace_groups_count', 0);

        return view('admin.workspace', compact('quota', 'syncedUsers', 'syncedGroups'));
    }

    public function syncWorkspaceUsers()
    {
        try {
            $users = $this->googleWorkspace->syncUsers();
            cache()->put('workspace_users_count', count($users), 3600);
            $this->auditService->log('sync_users', 'workspace', null, "Synced {$users} users from Google Workspace");
            return back()->with('success', "Synced {$users} users successfully.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to sync users: ' . $e->getMessage()]);
        }
    }

    public function syncWorkspaceGroups()
    {
        try {
            $groups = $this->googleWorkspace->syncGroups();
            cache()->put('workspace_groups_count', count($groups), 3600);
            $this->auditService->log('sync_groups', 'workspace', null, "Synced groups from Google Workspace");
            return back()->with('success', 'Groups synced successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to sync groups: ' . $e->getMessage()]);
        }
    }

    public function sharingApprovals()
    {
        $pendingApprovals = FilePermission::whereNull('revoked_at')
            ->where('access_type', 'external')
            ->with(['file', 'user', 'granter'])
            ->latest()
            ->paginate(20);

        return view('admin.sharing', compact('pendingApprovals'));
    }

    public function revokeShare(FilePermission $permission)
    {
        $permission->update([
            'revoked_at' => now(),
            'revoked_by' => auth()->id(),
        ]);

        $this->auditService->log('revoke_share', 'permission', $permission->id, 'Share revoked');

        return back()->with('success', 'Share access revoked successfully.');
    }

    public function security()
    {
        $failedLogins = AuditLog::where('action', 'login_failed')
            ->latest()
            ->take(50)
            ->get();

        $recentCritical = AuditLog::where('severity', 'critical')
            ->latest()
            ->take(20)
            ->get();

        return view('admin.security', compact('failedLogins', 'recentCritical'));
    }
}
