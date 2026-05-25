<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Folder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'department_id',
        'parent_id',
        'google_drive_folder_id',
        'google_drive_folder_url',
        'path',
        'color',
        'is_archived',
        'archived_at',
        'archived_by',
        'created_by',
        'updated_by',
        'permission_inheritance',
    ];

    protected $casts = [
        'is_archived' => 'boolean',
        'archived_at' => 'datetime',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function parent()
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Folder::class, 'parent_id');
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function permissions()
    {
        return $this->hasMany(FilePermission::class);
    }

    public function isRoot(): bool
    {
        return is_null($this->parent_id);
    }

    public function getAncestorsAttribute()
    {
        $ancestors = collect();
        $folder = $this;
        while ($folder->parent) {
            $ancestors->prepend($folder->parent);
            $folder = $folder->parent;
        }
        return $ancestors;
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_archived', false);
    }

    public function scopeArchived($query)
    {
        return $query->where('is_archived', true);
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }
}
