<?php

namespace App\Http\Controllers;

use App\Models\Collaborator;
use App\Models\File;
use App\Models\FilePermission;
use Illuminate\Http\Request;

class SharedController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $sharedWithMe = FilePermission::where('user_id', $user->id)
            ->whereNull('revoked_at')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->with(['file', 'granter'])
            ->latest()
            ->get();

        $sharedByMe = FilePermission::where('granted_by', $user->id)
            ->whereNull('revoked_at')
            ->with(['file', 'user'])
            ->latest()
            ->get();

        $externalShares = Collaborator::where('created_by', $user->id)
            ->with(['file', 'folder'])
            ->latest()
            ->get();

        return view('shared.index', compact('sharedWithMe', 'sharedByMe', 'externalShares'));
    }

    public function accessByToken($token)
    {
        $collaborator = Collaborator::where('share_token', $token)
            ->whereNull('deleted_at')
            ->firstOrFail();

        if ($collaborator->expires_at && $collaborator->expires_at->isPast()) {
            abort(410, 'This share link has expired.');
        }

        $collaborator->update(['last_accessed_at' => now()]);

        if ($collaborator->file_id) {
            $file = File::findOrFail($collaborator->file_id);
            return view('shared.access', compact('file', 'collaborator'));
        }

        abort(404);
    }
}
