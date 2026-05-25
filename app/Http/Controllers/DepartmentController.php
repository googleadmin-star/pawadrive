<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Folder;
use App\Models\File;
use App\Models\Activity;
use App\Models\User;
use App\Services\AuditService;
use App\Services\GoogleDriveSyncService;
use App\Services\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DepartmentController extends Controller
{
    protected AuditService $auditService;
    protected GoogleDriveSyncService $driveSync;
    protected PermissionService $permissionService;

    public function __construct(
        AuditService $auditService,
        GoogleDriveSyncService $driveSync,
        PermissionService $permissionService
    ) {
        $this->auditService = $auditService;
        $this->driveSync = $driveSync;
        $this->permissionService = $permissionService;
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $departments = Department::withCount(['folders', 'files', 'users'])->orderBy('sort_order')->get();
        } else {
            $departmentIds = $user->departments()->pluck('departments.id');
            $departments = Department::whereIn('id', $departmentIds)
                ->withCount(['folders', 'files', 'users'])
                ->orderBy('sort_order')
                ->get();
        }

        return view('departments.index', compact('departments'));
    }

    public function show(Department $department, Request $request)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && !$user->departments->contains($department->id)) {
            abort(403);
        }

        $folderId = $request->input('folder');
        $search = $request->input('search');
        $sort = $request->input('sort', 'name');
        $order = $request->input('order', 'asc');
        $viewMode = $request->input('view', 'grid');

        $currentFolder = null;
        if ($folderId) {
            $currentFolder = Folder::with('ancestors')->findOrFail($folderId);
        }

        $foldersQuery = Folder::byDepartment($department->id)->active();
        $filesQuery = File::byDepartment($department->id)->active();

        if ($currentFolder) {
            $foldersQuery->where('parent_id', $currentFolder->id);
            $filesQuery->where('folder_id', $currentFolder->id);
        } else {
            $foldersQuery->whereNull('parent_id');
            $filesQuery->whereNull('folder_id');
        }

        if ($search) {
            $foldersQuery->where('name', 'like', "%{$search}%");
            $filesQuery->where('name', 'like', "%{$search}%");
        }

        $folders = $foldersQuery->orderBy($sort, $order)->get();
        $files = $filesQuery->orderBy($sort, $order)->get();

        $teamMembers = $department->users()->active()->get();
        $recentActivities = Activity::where('department_id', $department->id)
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        $department->loadCount(['folders', 'files']);
        $folderTree = $this->buildFolderTree($department->id);

        $userPermission = $this->permissionService->getMaxPermissionLevel($user, $department);

        return view('departments.show', compact(
            'department',
            'folders',
            'files',
            'currentFolder',
            'search',
            'sort',
            'order',
            'viewMode',
            'folderTree',
            'teamMembers',
            'recentActivities',
            'userPermission'
        ));
    }

    public function createFolder(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:folders,id',
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|string|max:7',
        ]);

        $folder = Folder::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'department_id' => $department->id,
            'parent_id' => $request->parent_id,
            'color' => $request->color,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        $this->driveSync->createFolder($folder);

        $this->auditService->logFolderCreate($folder->id, $folder->name, $department->id);
        $this->auditService->logActivity('create_folder', "Created folder: {$folder->name}", $department->id, $folder->id);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'folder' => $folder->load('children')]);
        }

        return back()->with('success', "Folder '{$folder->name}' created successfully.");
    }

    public function renameFolder(Request $request, Folder $folder)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $oldName = $folder->name;

        $folder->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'updated_by' => auth()->id(),
        ]);

        $this->driveSync->renameFolder($folder, $oldName);

        $this->auditService->log('rename_folder', 'folder', $folder->id, "Renamed folder from '{$oldName}' to '{$folder->name}'");

        if ($request->ajax()) {
            return response()->json(['success' => true, 'folder' => $folder]);
        }

        return back()->with('success', 'Folder renamed successfully.');
    }

    public function moveFolder(Request $request, Folder $folder)
    {
        $request->validate([
            'parent_id' => 'nullable|exists:folders,id',
        ]);

        $oldParentId = $folder->parent_id;
        $folder->update(['parent_id' => $request->parent_id, 'updated_by' => auth()->id()]);

        if ($folder->google_drive_folder_id) {
            $newParentDriveId = null;
            if ($request->parent_id) {
                $parent = Folder::find($request->parent_id);
                $newParentDriveId = $parent?->google_drive_folder_id;
            }
            $this->driveSync->moveFolder($folder, $newParentDriveId);
        }

        $this->auditService->log('move_folder', 'folder', $folder->id, "Moved folder '{$folder->name}'");

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Folder moved successfully.');
    }

    public function archiveFolder(Request $request, Folder $folder)
    {
        $folder->update([
            'is_archived' => true,
            'archived_at' => now(),
            'archived_by' => auth()->id(),
        ]);

        $this->auditService->log('archive_folder', 'folder', $folder->id, "Archived folder: {$folder->name}");

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Folder archived successfully.');
    }

    public function getFolderContents(Folder $folder)
    {
        $subfolders = $folder->children()->active()->get();
        $files = $folder->files()->active()->get();

        return response()->json([
            'folder' => $folder,
            'subfolders' => $subfolders,
            'files' => $files,
            'breadcrumbs' => $folder->ancestors->push($folder),
        ]);
    }

    public function getFolderTree(Department $department)
    {
        $tree = $this->buildFolderTree($department->id);
        return response()->json($tree);
    }

    public function addMember(Request $request, Department $department)
    {
        $request->validate([
            'email' => 'required|email',
            'role' => 'required|in:staff,department_admin',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        $department->users()->syncWithoutDetaching([$user->id => ['role' => $request->role]]);

        $this->auditService->log('add_member', 'department', $department->id, "Added {$user->email} to {$department->name}");

        return back()->with('success', 'Member added successfully.');
    }

    public function removeMember(Request $request, Department $department, User $user)
    {
        $department->users()->detach($user->id);

        $this->auditService->log('remove_member', 'department', $department->id, "Removed {$user->email} from {$department->name}");

        return back()->with('success', 'Member removed successfully.');
    }

    public function updateMemberRole(Request $request, Department $department, User $user)
    {
        $request->validate(['role' => 'required|in:staff,department_admin']);
        $department->users()->updateExistingPivot($user->id, ['role' => $request->role]);

        return back()->with('success', 'Member role updated.');
    }

    private function buildFolderTree(int $departmentId, ?int $parentId = null): array
    {
        $folders = Folder::byDepartment($departmentId)
            ->active()
            ->where('parent_id', $parentId)
            ->withCount(['children', 'files'])
            ->get();

        return $folders->map(function ($folder) use ($departmentId) {
            return [
                'id' => $folder->id,
                'name' => $folder->name,
                'slug' => $folder->slug,
                'color' => $folder->color,
                'children_count' => $folder->children_count,
                'files_count' => $folder->files_count,
                'children' => $this->buildFolderTree($departmentId, $folder->id),
                'created_at' => $folder->created_at,
            ];
        })->toArray();
    }
}
