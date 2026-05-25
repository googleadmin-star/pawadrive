<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Google\Service\Drive;
use Google\Service\Directory;
use Google\Service\Groupssettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use App\Models\Department;
use Exception;

class GoogleWorkspaceService
{
    protected GoogleClient $client;
    protected ?Drive $drive = null;
    protected ?Directory $directory = null;
    protected ?string $adminEmail = null;

    public function __construct()
    {
        $this->adminEmail = config('services.google.admin_email');
        $this->client = new GoogleClient();
        $credentials = config('services.google.service_account_credentials');
        if ($credentials && file_exists($credentials)) {
            $this->client->setAuthConfig($credentials);
        }
        $this->client->setScopes([
            Drive::DRIVE,
            Drive::DRIVE_FILE,
            Drive::DRIVE_METADATA,
            Directory::ADMIN_DIRECTORY_USER_READONLY,
            Directory::ADMIN_DIRECTORY_GROUP_READONLY,
            Directory::ADMIN_DIRECTORY_ORGUNIT_READONLY,
        ]);
        if ($this->adminEmail) {
            $this->client->setSubject($this->adminEmail);
        }
    }

    public function getDriveService(): Drive
    {
        if (!$this->drive) {
            $this->drive = new Drive($this->client);
        }
        return $this->drive;
    }

    public function getDirectoryService(): Directory
    {
        if (!$this->directory) {
            $this->directory = new Directory($this->client);
        }
        return $this->directory;
    }

    public function createDriveFolder(string $name, ?string $parentId = null): array
    {
        $drive = $this->getDriveService();
        $folder = new Drive\DriveFile([
            'name' => $name,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents' => $parentId ? [$parentId] : [],
        ]);

        try {
            $createdFolder = $drive->files->create($folder, [
                'fields' => 'id, name, webViewLink, createdTime',
            ]);
            return [
                'id' => $createdFolder->id,
                'name' => $createdFolder->name,
                'url' => $createdFolder->webViewLink,
            ];
        } catch (Exception $e) {
            Log::error('Google Drive folder creation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function renameDriveFolder(string $folderId, string $newName): bool
    {
        $drive = $this->getDriveService();
        try {
            $folder = new Drive\DriveFile();
            $folder->setName($newName);
            $drive->files->update($folderId, $folder, ['fields' => 'id']);
            return true;
        } catch (Exception $e) {
            Log::error('Google Drive folder rename failed: ' . $e->getMessage());
            return false;
        }
    }

    public function moveDriveFolder(string $folderId, string $newParentId): bool
    {
        $drive = $this->getDriveService();
        try {
            $file = $drive->files->get($folderId, ['fields' => 'parents']);
            $previousParents = implode(',', $file->parents);
            $drive->files->update($folderId, new Drive\DriveFile(), [
                'addParents' => $newParentId,
                'removeParents' => $previousParents,
                'fields' => 'id, parents',
            ]);
            return true;
        } catch (Exception $e) {
            Log::error('Google Drive folder move failed: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteDriveFile(string $fileId): bool
    {
        $drive = $this->getDriveService();
        try {
            $drive->files->delete($fileId);
            return true;
        } catch (Exception $e) {
            Log::error('Google Drive file deletion failed: ' . $e->getMessage());
            return false;
        }
    }

    public function uploadFile(string $filePath, string $name, string $mimeType, ?string $parentId = null): array
    {
        $drive = $this->getDriveService();
        $file = new Drive\DriveFile([
            'name' => $name,
            'parents' => $parentId ? [$parentId] : [],
        ]);

        try {
            $uploadedFile = $drive->files->create($file, [
                'data' => file_get_contents($filePath),
                'mimeType' => $mimeType,
                'uploadType' => 'multipart',
                'fields' => 'id, name, webViewLink, webContentLink, size, mimeType, thumbnailLink',
            ]);
            return [
                'id' => $uploadedFile->id,
                'name' => $uploadedFile->name,
                'url' => $uploadedFile->webViewLink,
                'downloadUrl' => $uploadedFile->webContentLink,
                'size' => $uploadedFile->size,
                'thumbnail' => $uploadedFile->thumbnailLink,
            ];
        } catch (Exception $e) {
            Log::error('Google Drive file upload failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function setFilePermission(string $fileId, string $email, string $role = 'reader', bool $sendNotification = false): bool
    {
        $drive = $this->getDriveService();
        try {
            $permission = new Drive\Permission([
                'type' => 'user',
                'role' => $role,
                'emailAddress' => $email,
                'sendNotificationEmails' => $sendNotification,
            ]);
            $drive->permissions->create($fileId, $permission);
            return true;
        } catch (Exception $e) {
            Log::error('Google Drive permission setting failed: ' . $e->getMessage());
            return false;
        }
    }

    public function removeFilePermission(string $fileId, string $permissionId): bool
    {
        $drive = $this->getDriveService();
        try {
            $drive->permissions->delete($fileId, $permissionId);
            return true;
        } catch (Exception $e) {
            Log::error('Google Drive permission removal failed: ' . $e->getMessage());
            return false;
        }
    }

    public function syncUsers(): array
    {
        $directory = $this->getDirectoryService();
        $synced = [];
        $pageToken = null;

        try {
            do {
                $optParams = [
                    'domain' => 'bowdi.org',
                    'maxResults' => 100,
                    'orderBy' => 'email',
                ];
                if ($pageToken) {
                    $optParams['pageToken'] = $pageToken;
                }

                $users = $directory->users->listUsers($optParams);
                foreach ($users->getUsers() ?? [] as $dirUser) {
                    $user = User::updateOrCreate(
                        ['email' => $dirUser->getPrimaryEmail()],
                        [
                            'name' => $dirUser->getName()->getFullName() ?? $dirUser->getPrimaryEmail(),
                            'google_id' => $dirUser->getId(),
                            'job_title' => $dirUser->getOrganizations()[0]['title'] ?? null,
                            'avatar' => $dirUser->getThumbnailPhotoUrl(),
                            'is_active' => !$dirUser->getSuspended(),
                        ]
                    );
                    $synced[] = $user;
                }
                $pageToken = $users->getNextPageToken();
            } while ($pageToken);

            return $synced;
        } catch (Exception $e) {
            Log::error('Google Workspace user sync failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function syncGroups(): array
    {
        $directory = $this->getDirectoryService();
        $synced = [];

        try {
            $groups = $directory->groups->listGroups(['domain' => 'bowdi.org']);
            foreach ($groups->getGroups() ?? [] as $group) {
                $email = $group->getEmail();
                $name = str_replace('@bowdi.org', '', $email);

                $department = Department::where('slug', strtolower($name))->first();
                if ($department) {
                    $department->update([
                        'google_group_email' => $email,
                    ]);

                    $members = $directory->members->listMembers($group->getEmail());
                    foreach ($members->getMembers() ?? [] as $member) {
                        $user = User::where('email', $member->getEmail())->first();
                        if ($user) {
                            $department->users()->syncWithoutDetaching([
                                $user->id => ['role' => 'staff']
                            ]);
                        }
                    }
                    $synced[] = $department;
                }
            }
            return $synced;
        } catch (Exception $e) {
            Log::error('Google Groups sync failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function verifyDomainUser(string $email): bool
    {
        if (!str_ends_with($email, '@bowdi.org')) {
            return false;
        }
        return true;
    }

    public function getDriveQuota(): array
    {
        try {
            $drive = $this->getDriveService();
            $about = $drive->about->get(['fields' => 'storageQuota']);
            $quota = $about->getStorageQuota();
            return [
                'limit' => $quota->getLimit(),
                'usage' => $quota->getUsage(),
                'usageInDrive' => $quota->getUsageInDrive(),
                'usageInDriveTrash' => $quota->getUsageInDriveTrash(),
            ];
        } catch (Exception $e) {
            Log::error('Failed to get Drive quota: ' . $e->getMessage());
            return [
                'limit' => 0,
                'usage' => 0,
                'usageInDrive' => 0,
                'usageInDriveTrash' => 0,
            ];
        }
    }
}
