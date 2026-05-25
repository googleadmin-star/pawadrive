<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Activity;
use Illuminate\Support\Facades\Request;

class AuditService
{
    public function log(
        string $action,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $description = null,
        ?array $details = null,
        string $severity = 'info',
        ?int $userId = null
    ): AuditLog {
        $user = auth()->user();

        return AuditLog::create([
            'user_id' => $userId ?? $user?->id,
            'user_email' => $user?->email,
            'user_name' => $user?->name,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'details' => $details,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'severity' => $severity,
        ]);
    }

    public function logActivity(
        string $type,
        string $description,
        ?int $departmentId = null,
        ?int $folderId = null,
        ?int $fileId = null,
        ?array $metadata = null
    ): Activity {
        return Activity::create([
            'user_id' => auth()->id(),
            'department_id' => $departmentId,
            'folder_id' => $folderId,
            'file_id' => $fileId,
            'type' => $type,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }

    public function logLogin(int $userId): void
    {
        $this->log('login', 'user', $userId, 'User logged in', null, 'info', $userId);
    }

    public function logLogout(int $userId): void
    {
        $this->log('logout', 'user', $userId, 'User logged out', null, 'info', $userId);
    }

    public function logFileUpload(int $fileId, string $fileName, int $folderId): void
    {
        $this->log('upload', 'file', $fileId, "File uploaded: {$fileName}", [
            'file_name' => $fileName,
            'folder_id' => $folderId,
        ]);
    }

    public function logFileDownload(int $fileId, string $fileName): void
    {
        $this->log('download', 'file', $fileId, "File downloaded: {$fileName}", [
            'file_name' => $fileName,
        ]);
    }

    public function logFolderCreate(int $folderId, string $folderName, int $departmentId): void
    {
        $this->log('create_folder', 'folder', $folderId, "Folder created: {$folderName}", [
            'folder_name' => $folderName,
            'department_id' => $departmentId,
        ]);
    }

    public function logShare(string $entityType, int $entityId, string $sharedWith, string $permission): void
    {
        $this->log('share', $entityType, $entityId, "{$entityType} shared with {$sharedWith}", [
            'shared_with' => $sharedWith,
            'permission' => $permission,
        ], 'warning');
    }

    public function logPermissionChange(string $entityType, int $entityId, array $changes): void
    {
        $this->log('permission_change', $entityType, $entityId, "Permissions changed for {$entityType}", $changes, 'warning');
    }

    public function logExternalShare(string $entityType, int $entityId, string $email): void
    {
        $this->log('external_share', $entityType, $entityId, "External share to {$email}", [
            'email' => $email,
        ], 'critical');
    }
}
