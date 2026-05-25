<?php

namespace App\Services;

use App\Models\User;
use App\Models\Department;
use App\Models\Folder;
use App\Models\File;
use App\Models\FilePermission;

class PermissionService
{
    public function userHasAccess(User $user, string $entityType, int $entityId, string $requiredLevel = 'view'): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return match ($entityType) {
            'department' => $this->userHasDepartmentAccess($user, $entityId, $requiredLevel),
            'folder' => $this->userHasFolderAccess($user, $entityId, $requiredLevel),
            'file' => $this->userHasFileAccess($user, $entityId, $requiredLevel),
            default => false,
        };
    }

    public function userHasDepartmentAccess(User $user, int $departmentId, string $requiredLevel = 'view'): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        $membership = $user->departments()->where('department_id', $departmentId)->first();
        if (!$membership) {
            return false;
        }

        $roleLevels = [
            'view' => ['staff', 'department_admin'],
            'comment' => ['staff', 'department_admin'],
            'contribute' => ['staff', 'department_admin'],
            'edit' => ['staff', 'department_admin'],
            'admin' => ['department_admin'],
        ];

        $requiredRoles = $roleLevels[$requiredLevel] ?? ['staff'];
        return in_array($membership->pivot->role, $requiredRoles);
    }

    public function userHasFolderAccess(User $user, int $folderId, string $requiredLevel = 'view'): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        $folder = Folder::with('department')->find($folderId);
        if (!$folder) {
            return false;
        }

        if ($folder->department && $this->userHasDepartmentAccess($user, $folder->department_id, $requiredLevel)) {
            return true;
        }

        $directPermission = FilePermission::where('folder_id', $folderId)
            ->where('user_id', $user->id)
            ->whereNull('revoked_at')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();

        if ($directPermission) {
            return $this->levelSatisfies($directPermission->permission_level, $requiredLevel);
        }

        return false;
    }

    public function userHasFileAccess(User $user, int $fileId, string $requiredLevel = 'view'): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        $file = File::with('folder.department')->find($fileId);
        if (!$file) {
            return false;
        }

        if ($file->uploaded_by === $user->id) {
            return true;
        }

        if ($file->folder && $this->userHasFolderAccess($user, $file->folder_id, $requiredLevel)) {
            return true;
        }

        $directPermission = FilePermission::where('file_id', $fileId)
            ->where('user_id', $user->id)
            ->whereNull('revoked_at')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();

        if ($directPermission) {
            return $this->levelSatisfies($directPermission->permission_level, $requiredLevel);
        }

        return false;
    }

    public function getMaxPermissionLevel(User $user, $entity): string
    {
        if ($user->isSuperAdmin()) {
            return 'admin';
        }

        if ($entity instanceof Department) {
            $membership = $user->departments()->where('department_id', $entity->id)->first();
            if ($membership && $membership->pivot->role === 'department_admin') {
                return 'admin';
            }
            return $membership ? 'edit' : 'view';
        }

        if ($entity instanceof Folder) {
            if ($entity->department && $this->userHasDepartmentAccess($user, $entity->department_id, 'admin')) {
                return 'admin';
            }
            if ($this->userHasFolderAccess($user, $entity->id, 'edit')) {
                return 'edit';
            }
            return 'view';
        }

        if ($entity instanceof File) {
            if ($entity->uploaded_by === $user->id) {
                return 'admin';
            }
            if ($entity->folder && $this->userHasFolderAccess($user, $entity->folder_id, 'edit')) {
                return 'edit';
            }
            return 'view';
        }

        return 'view';
    }

    public function grantPermission(
        int $userId,
        string $entityType,
        int $entityId,
        string $level,
        ?string $shareToken = null,
        ?int $expiresInDays = null
    ): FilePermission {
        $data = [
            'user_id' => $userId,
            'granted_by' => auth()->id(),
            'permission_level' => $level,
            'share_token' => $shareToken ?? \Str::random(64),
            'can_share' => in_array($level, ['admin', 'edit']),
        ];

        if ($expiresInDays) {
            $data['expires_at'] = now()->addDays($expiresInDays);
        }

        return match ($entityType) {
            'file' => FilePermission::create(array_merge($data, ['file_id' => $entityId])),
            'folder' => FilePermission::create(array_merge($data, ['folder_id' => $entityId])),
            'department' => FilePermission::create(array_merge($data, ['department_id' => $entityId])),
        };
    }

    public function revokePermission(int $permissionId): bool
    {
        $permission = FilePermission::find($permissionId);
        if (!$permission) {
            return false;
        }

        return $permission->update([
            'revoked_at' => now(),
            'revoked_by' => auth()->id(),
        ]);
    }

    private function levelSatisfies(string $granted, string $required): bool
    {
        $levels = ['view' => 0, 'comment' => 1, 'contribute' => 2, 'edit' => 3, 'admin' => 4];
        $grantedLevel = $levels[$granted] ?? 0;
        $requiredLevel = $levels[$required] ?? 0;
        return $grantedLevel >= $requiredLevel;
    }
}
