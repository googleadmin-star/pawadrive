<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Folder;
use App\Models\Department;
use App\Services\AuditService;
use App\Services\GoogleDriveSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FolderApiController extends Controller
{
    protected AuditService $auditService;
    protected GoogleDriveSyncService $driveSync;

    public function __construct(AuditService $auditService, GoogleDriveSyncService $driveSync)
    {
        $this->auditService = $auditService;
        $this->driveSync = $driveSync;
    }

    public function index(Department $department)
    {
        $folders = Folder::byDepartment($department->id)
            ->active()
            ->whereNull('parent_id')
            ->withCount(['children', 'files'])
            ->orderBy('name')
            ->get();

        return response()->json($folders);
    }

    public function show(Folder $folder)
    {
        $folder->load(['children' => function ($q) {
            $q->withCount('files');
        }, 'files']);

        $breadcrumbs = $folder->ancestors->push($folder);

        return response()->json([
            'folder' => $folder,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    public function store(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:folders,id',
        ]);

        $folder = Folder::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'department_id' => $department->id,
            'parent_id' => $request->parent_id,
            'created_by' => auth()->id(),
        ]);

        $this->driveSync->createFolder($folder);

        return response()->json($folder->load('children'), 201);
    }

    public function update(Request $request, Folder $folder)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $oldName = $folder->name;

        $folder->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        $this->driveSync->renameFolder($folder, $oldName);

        return response()->json($folder);
    }

    public function destroy(Folder $folder)
    {
        $folder->update([
            'is_archived' => true,
            'archived_at' => now(),
            'archived_by' => auth()->id(),
        ]);

        return response()->json(['message' => 'Folder archived successfully']);
    }

    public function tree(Department $department)
    {
        $folders = Folder::byDepartment($department->id)
            ->active()
            ->with(['children' => function ($q) {
                $q->withCount('files');
            }])
            ->whereNull('parent_id')
            ->get();

        return response()->json($folders);
    }
}
