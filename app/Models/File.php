<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'original_name',
        'mime_type',
        'extension',
        'size',
        'google_drive_file_id',
        'google_drive_file_url',
        'google_drive_view_link',
        'google_drive_download_link',
        'google_drive_web_content_link',
        'thumbnail_url',
        'folder_id',
        'department_id',
        'uploaded_by',
        'updated_by',
        'description',
        'checksum',
        'is_starred',
        'is_archived',
        'archived_at',
        'archived_by',
        'last_viewed_at',
        'last_downloaded_at',
        'download_count',
        'view_count',
        'version',
    ];

    protected $casts = [
        'size' => 'integer',
        'is_starred' => 'boolean',
        'is_archived' => 'boolean',
        'download_count' => 'integer',
        'view_count' => 'integer',
        'last_viewed_at' => 'datetime',
        'last_downloaded_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function permissions()
    {
        return $this->hasMany(FilePermission::class);
    }

    public function getSizeForHumansAttribute(): string
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getIconAttribute(): string
    {
        $icons = [
            'pdf' => 'fa-file-pdf',
            'doc' => 'fa-file-word',
            'docx' => 'fa-file-word',
            'xls' => 'fa-file-excel',
            'xlsx' => 'fa-file-excel',
            'ppt' => 'fa-file-powerpoint',
            'pptx' => 'fa-file-powerpoint',
            'jpg' => 'fa-file-image',
            'jpeg' => 'fa-file-image',
            'png' => 'fa-file-image',
            'gif' => 'fa-file-image',
            'svg' => 'fa-file-image',
            'mp4' => 'fa-file-video',
            'avi' => 'fa-file-video',
            'mov' => 'fa-file-video',
            'mp3' => 'fa-file-audio',
            'wav' => 'fa-file-audio',
            'zip' => 'fa-file-archive',
            'rar' => 'fa-file-archive',
            'tar' => 'fa-file-archive',
            'gz' => 'fa-file-archive',
            'txt' => 'fa-file-alt',
            'csv' => 'fa-file-csv',
        ];

        return $icons[strtolower($this->extension)] ?? 'fa-file';
    }

    public function scopeActive($query)
    {
        return $query->where('is_archived', false);
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeByFolder($query, $folderId)
    {
        return $query->where('folder_id', $folderId);
    }
}
