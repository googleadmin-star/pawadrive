<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Folder;
use App\Models\Department;
use App\Services\AuditService;
use App\Services\GoogleDriveSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileApiController extends Controller
{
    protected AuditService $auditService;
    protected GoogleDriveSyncService $driveSync;

    public function __construct(AuditService $auditService, GoogleDriveSyncService $driveSync)
    {
        $this->auditService = $auditService;
        $this->driveSync = $driveSync;
    }

    public function index(Request $request)
    {
        $query = File::with(['folder', 'uploader', 'department']);

        if ($request->department_id) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->folder_id) {
            $query->where('folder_id', $request->folder_id);
        }
        if ($request->type) {
            $query->where('mime_type', 'like', "{$request->type}/%");
        }
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('original_name', 'like', "%{$request->search}%");
            });
        }

        $sort = $request->sort ?? 'created_at';
        $order = $request->order ?? 'desc';
        $files = $query->orderBy($sort, $order)->paginate($request->per_page ?? 50);

        return response()->json($files);
    }

    public function show(File $file)
    {
        $file->load(['folder', 'uploader', 'department', 'permissions']);
        return response()->json($file);
    }

    public function upload(Request $request, Department $department)
    {
        $request->validate([
            'file' => 'required|file|max:102400',
            'folder_id' => 'nullable|exists:folders,id',
        ]);

        $uploadedFile = $request->file('file');
        $file = File::create([
            'name' => pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME),
            'original_name' => $uploadedFile->getClientOriginalName(),
            'mime_type' => $uploadedFile->getMimeType(),
            'extension' => $uploadedFile->getClientOriginalExtension(),
            'size' => $uploadedFile->getSize(),
            'folder_id' => $request->folder_id,
            'department_id' => $department->id,
            'uploaded_by' => auth()->id(),
            'checksum' => md5_file($uploadedFile->getRealPath()),
        ]);

        $tempPath = $uploadedFile->storeAs('temp', $file->id . '.' . $file->extension, 'local');
        $this->driveSync->uploadFile($file, Storage::disk('local')->path($tempPath));
        Storage::disk('local')->delete($tempPath);

        return response()->json($file, 201);
    }

    public function destroy(File $file)
    {
        $this->driveSync->deleteFile($file);
        $file->delete();
        return response()->json(['message' => 'File deleted']);
    }

    public function toggleStar(File $file)
    {
        $file->update(['is_starred' => !$file->is_starred]);
        return response()->json(['is_starred' => $file->fresh()->is_starred]);
    }
}
