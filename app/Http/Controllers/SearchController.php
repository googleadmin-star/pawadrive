<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $request->validate(['q' => 'required|string|min:2']);
        $query = $request->q;
        $user = auth()->user();

        $files = File::where(function ($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
                ->orWhere('original_name', 'like', "%{$query}%");
        });

        $folders = Folder::where('name', 'like', "%{$query}%");

        if (!$user->isSuperAdmin()) {
            $departmentIds = $user->departments()->pluck('departments.id');
            $files->whereIn('department_id', $departmentIds);
            $folders->whereIn('department_id', $departmentIds);
        }

        $files = $files->with(['department', 'folder', 'uploader'])->latest()->take(20)->get();
        $folders = $folders->with(['department', 'parent'])->latest()->take(20)->get();

        if ($request->ajax()) {
            return response()->json(compact('files', 'folders'));
        }

        return view('search.results', compact('files', 'folders', 'query'));
    }
}
