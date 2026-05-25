<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FilePermission extends Model
{
    use SoftDeletes;

    protected $table = 'file_permissions';

    protected $fillable = [
        'file_id',
        'folder_id',
        'department_id',
        'user_id',
        'granted_by',
        'permission_level',
        'is_inherited',
        'can_share',
        'expires_at',
        'revoked_at',
        'revoked_by',
        'access_type',
        'share_token',
    ];

    protected $casts = [
        'is_inherited' => 'boolean',
        'can_share' => 'boolean',
        'expires_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function file()
    {
        return $this->belongsTo(File::class);
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function granter()
    {
        return $this->belongsTo(User::class, 'granted_by');
    }
}
