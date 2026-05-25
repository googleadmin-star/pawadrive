<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Folder;
use App\Models\Department;
use App\Models\FilePermission;
use App\Services\AuditService;
use App\Services\GoogleDriveSyncService;
use App\Services\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileController extends Controller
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

    public function upload(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'required|file|max:102400',
            'folder_id' => 'nullable|exists:folders,id',
            'department_id' => 'required|exists:departments,id',
        ]);

        $user = auth()->user();
        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $mimeType = $file->getMimeType();
            $size = $file->getSize();
            $checksum = md5_file($file->getRealPath());

            $tempPath = $file->storeAs('temp', Str::uuid() . '.' . $extension, 'local');

            $fileRecord = File::create([
                'name' => pathinfo($originalName, PATHINFO_FILENAME),
                'original_name' => $originalName,
                'mime_type' => $mimeType,
                'extension' => $extension,
                'size' => $size,
                'folder_id' => $request->folder_id,
                'department_id' => $request->department_id,
                'uploaded_by' => $user->id,
                'checksum' => $checksum,
            ]);

            $fullPath = Storage::disk('local')->path($tempPath);
            $synced = $this->driveSync->uploadFile($fileRecord, $fullPath);

            Storage::disk('local')->delete($tempPath);

            $this->auditService->logFileUpload($fileRecord->id, $originalName, $request->folder_id);
            $this->auditService->logActivity('upload', "Uploaded file: {$originalName}", $request->department_id, $request->folder_id, $fileRecord->id);

            $uploaded[] = $fileRecord->fresh();
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'files' => $uploaded]);
        }

        return back()->with('success', count($uploaded) . ' file(s) uploaded successfully.');
    }

    public function show(File $file)
    {
        $user = auth()->user();

        if (!$this->permissionService->userHasFileAccess($user, $file->id, 'view')) {
            abort(403);
        }

        $file->increment('view_count');
        $file->update(['last_viewed_at' => now()]);

        $this->auditService->logActivity('view', "Viewed file: {$file->original_name}", $file->department_id, $file->folder_id, $file->id);

        return view('files.show', compact('file'));
    }

    public function preview(File $file)
    {
        if (!auth()->user()->isSuperAdmin() && !$this->permissionService->userHasFileAccess(auth()->user(), $file->id, 'view')) {
            abort(403);
        }

        $file->increment('view_count');
        $file->update(['last_viewed_at' => now()]);

        if ($file->google_drive_view_link) {
            return redirect()->away($file->google_drive_view_link);
        }

        if ($file->google_drive_file_url) {
            return redirect()->away($file->google_drive_file_url);
        }

        abort(404, 'File not found in Google Drive.');
    }

    public function download(File $file)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && !$this->permissionService->userHasFileAccess($user, $file->id, 'view')) {
            abort(403);
        }

        $file->increment('download_count');
        $file->update(['last_downloaded_at' => now()]);

        $this->auditService->logFileDownload($file->id, $file->original_name);
        $this->auditService->logActivity('download', "Downloaded file: {$file->original_name}", $file->department_id, $file->folder_id, $file->id);

        if ($file->google_drive_download_link) {
            return redirect()->away($file->google_drive_download_link);
        }

        abort(404, 'Download link not available.');
    }

    public function toggleStar(File $file)
    {
        $file->update(['is_starred' => !$file->is_starred]);
        return response()->json(['success' => true, 'is_starred' => $file->fresh()->is_starred]);
    }

    public function delete(Request $request, File $file)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $file->uploaded_by !== $user->id) {
            abort(403);
        }

        $fileName = $file->original_name;

        $this->driveSync->deleteFile($file);

        $file->delete();

        $this->auditService->log('delete', 'file', $file->id, "Deleted file: {$fileName}", [], 'warning');
        $this->auditService->logActivity('delete', "Deleted file: {$fileName}", $file->department_id, $file->folder_id, $file->id);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'File deleted successfully.');
    }

    public function share(Request $request, File $file)
    {
        $request->validate([
            'email' => 'required|email',
            'permission_level' => 'required|in:view,comment,contribute,edit',
            'expires_in_days' => 'nullable|integer|min:1|max:365',
        ]);

        $user = auth()->user();

        if (!$user->isSuperAdmin() && $file->uploaded_by !== $user->id) {
            abort(403);
        }

        $targetUser = \App\Models\User::where('email', $request->email)->first();

        if ($targetUser) {
            $this->permissionService->grantPermission(
                $targetUser->id,
                'file',
                $file->id,
                $request->permission_level,
                null,
                $request->expires_in_days
            );

            $this->auditService->logShare('file', $file->id, $targetUser->email, $request->permission_level);
        } else {
            $shareToken = Str::random(64);
            \App\Models\Collaborator::create([
                'email' => $request->email,
                'file_id' => $file->id,
                'share_token' => $shareToken,
                'permission_level' => $request->permission_level,
                'is_external' => !str_ends_with($request->email, '@bowdi.org'),
                'expires_at' => $request->expires_in_days ? now()->addDays($request->expires_in_days) : null,
                'created_by' => $user->id,
            ]);

            $this->auditService->logExternalShare('file', $file->id, $request->email);
        }

        return back()->with('success', 'File shared successfully.');
    }

    public function starred()
    {
        $files = File::where('uploaded_by', auth()->id())
            ->where('is_starred', true)
            ->latest()
            ->paginate(20);

        return view('files.starred', compact('files'));
    }
}
