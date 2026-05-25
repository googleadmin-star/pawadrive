<?php

namespace App\Services;

use App\Models\Folder;
use App\Models\File;
use App\Models\Department;
use Illuminate\Support\Facades\Log;
use Exception;

class GoogleDriveSyncService
{
    protected GoogleWorkspaceService $googleService;
    protected AuditService $auditService;

    public function __construct(GoogleWorkspaceService $googleService, AuditService $auditService)
    {
        $this->googleService = $googleService;
        $this->auditService = $auditService;
    }

    public function createFolder(Folder $folder): bool
    {
        try {
            $parentDriveId = null;
            if ($folder->parent_id) {
                $parentFolder = Folder::find($folder->parent_id);
                $parentDriveId = $parentFolder?->google_drive_folder_id;
            } elseif ($folder->department_id) {
                $department = Department::find($folder->department_id);
                $parentDriveId = $department?->google_drive_folder_id;
            }

            $driveFolder = $this->googleService->createDriveFolder($folder->name, $parentDriveId);

            $folder->update([
                'google_drive_folder_id' => $driveFolder['id'],
                'google_drive_folder_url' => $driveFolder['url'],
            ]);

            $this->auditService->log('drive_sync', 'folder', $folder->id, 'Folder synced to Google Drive', [
                'drive_folder_id' => $driveFolder['id'],
            ]);

            return true;
        } catch (Exception $e) {
            Log::error("Failed to sync folder {$folder->id} to Google Drive: " . $e->getMessage());
            return false;
        }
    }

    public function renameFolder(Folder $folder, string $oldName): bool
    {
        if (!$folder->google_drive_folder_id) {
            return false;
        }

        try {
            return $this->googleService->renameDriveFolder($folder->google_drive_folder_id, $folder->name);
        } catch (Exception $e) {
            Log::error("Failed to rename Drive folder: " . $e->getMessage());
            return false;
        }
    }

    public function moveFolder(Folder $folder, ?string $newParentDriveId): bool
    {
        if (!$folder->google_drive_folder_id) {
            return false;
        }

        try {
            return $this->googleService->moveDriveFolder($folder->google_drive_folder_id, $newParentDriveId);
        } catch (Exception $e) {
            Log::error("Failed to move Drive folder: " . $e->getMessage());
            return false;
        }
    }

    public function uploadFile(File $file, string $localPath): bool
    {
        try {
            $parentDriveId = null;
            if ($file->folder_id) {
                $folder = Folder::find($file->folder_id);
                $parentDriveId = $folder?->google_drive_folder_id;
            } elseif ($file->department_id) {
                $department = Department::find($file->department_id);
                $parentDriveId = $department?->google_drive_folder_id;
            }

            $driveFile = $this->googleService->uploadFile(
                $localPath,
                $file->original_name,
                $file->mime_type,
                $parentDriveId
            );

            $file->update([
                'google_drive_file_id' => $driveFile['id'],
                'google_drive_file_url' => $driveFile['url'],
                'google_drive_download_link' => $driveFile['downloadUrl'],
                'thumbnail_url' => $driveFile['thumbnail'] ?? null,
                'size' => $driveFile['size'] ?? $file->size,
            ]);

            $this->auditService->log('drive_sync', 'file', $file->id, 'File synced to Google Drive', [
                'drive_file_id' => $driveFile['id'],
            ]);

            return true;
        } catch (Exception $e) {
            Log::error("Failed to sync file {$file->id} to Google Drive: " . $e->getMessage());
            return false;
        }
    }

    public function deleteFile(File $file): bool
    {
        if (!$file->google_drive_file_id) {
            return true;
        }

        try {
            return $this->googleService->deleteDriveFile($file->google_drive_file_id);
        } catch (Exception $e) {
            Log::error("Failed to delete Drive file: " . $e->getMessage());
            return false;
        }
    }

    public function syncDepartmentDrive(Department $department): bool
    {
        if (!$department->google_drive_folder_id) {
            try {
                $driveFolder = $this->googleService->createDriveFolder($department->name);
                $department->update([
                    'google_drive_folder_id' => $driveFolder['id'],
                    'google_drive_folder_url' => $driveFolder['url'],
                ]);
            } catch (Exception $e) {
                Log::error("Failed to create department Drive folder: " . $e->getMessage());
                return false;
            }
        }

        $folders = Folder::byDepartment($department->id)->whereNull('google_drive_folder_id')->get();
        foreach ($folders as $folder) {
            $this->createFolder($folder);
        }

        return true;
    }
}
