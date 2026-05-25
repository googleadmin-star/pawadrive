<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Folder;
use App\Models\File;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\FilePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $recentFiles = File::with(['folder', 'uploader', 'department'])
                ->latest()
                ->take(10)
                ->get();

            $recentActivities = Activity::with('user')
                ->latest()
                ->take(10)
                ->get();

            $departmentStats = Department::withCount(['folders', 'files', 'users'])->get();

            $totalStorage = File::sum('size');
            $totalFiles = File::count();
            $totalFolders = Folder::count();
            $totalUsers = \App\Models\User::count();

            $pendingShares = FilePermission::whereNull('revoked_at')
                ->where('access_type', 'external')
                ->count();

            $recentAuditLogs = AuditLog::latest()->take(5)->get();
        } else {
            $departmentIds = $user->departments()->pluck('departments.id');

            $recentFiles = File::whereIn('department_id', $departmentIds)
                ->orWhere('uploaded_by', $user->id)
                ->with(['folder', 'uploader', 'department'])
                ->latest()
                ->take(10)
                ->get();

            $recentActivities = Activity::whereIn('department_id', $departmentIds)
                ->orWhere('user_id', $user->id)
                ->with('user')
                ->latest()
                ->take(10)
                ->get();

            $departmentStats = Department::whereIn('id', $departmentIds)
                ->withCount(['folders', 'files', 'users'])
                ->get();

            $totalStorage = File::whereIn('department_id', $departmentIds)->sum('size');
            $totalFiles = File::whereIn('department_id', $departmentIds)->count();
            $totalFolders = Folder::whereIn('department_id', $departmentIds)->count();
            $totalUsers = DB::table('department_user')
                ->whereIn('department_id', $departmentIds)
                ->distinct('user_id')
                ->count();

            $pendingShares = 0;
            $recentAuditLogs = collect();
        }

        $myFiles = File::where('uploaded_by', $user->id)->latest()->take(5)->get();
        $sharedWithMe = FilePermission::where('user_id', $user->id)
            ->whereNull('revoked_at')
            ->with('file')
            ->latest()
            ->take(5)
            ->get();

        $starredFiles = File::where('uploaded_by', $user->id)
            ->where('is_starred', true)
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'recentFiles',
            'recentActivities',
            'departmentStats',
            'totalStorage',
            'totalFiles',
            'totalFolders',
            'totalUsers',
            'pendingShares',
            'recentAuditLogs',
            'myFiles',
            'sharedWithMe',
            'starredFiles',
        ));
    }

    public function getStorageAnalytics()
    {
        $user = auth()->user();

        $query = File::query();
        if (!$user->isSuperAdmin()) {
            $departmentIds = $user->departments()->pluck('departments.id');
            $query->whereIn('department_id', $departmentIds);
        }

        $storageByType = (clone $query)
            ->select('mime_type', DB::raw('SUM(size) as total_size'), DB::raw('COUNT(*) as count'))
            ->groupBy('mime_type')
            ->get()
            ->map(function ($item) {
                $category = match (true) {
                    str_contains($item->mime_type, 'pdf') => 'PDF',
                    str_contains($item->mime_type, 'word') => 'Word',
                    str_contains($item->mime_type, 'spreadsheet') || str_contains($item->mime_type, 'excel') => 'Spreadsheet',
                    str_contains($item->mime_type, 'presentation') || str_contains($item->mime_type, 'powerpoint') => 'Presentation',
                    str_contains($item->mime_type, 'image') => 'Images',
                    str_contains($item->mime_type, 'video') => 'Videos',
                    str_contains($item->mime_type, 'zip') || str_contains($item->mime_type, 'rar') => 'Archives',
                    default => 'Other',
                };
                return [
                    'category' => $category,
                    'size' => (int) $item->total_size,
                    'count' => $item->count,
                ];
            })
            ->groupBy('category')
            ->map(function ($items) {
                return [
                    'size' => $items->sum('size'),
                    'count' => $items->sum('count'),
                ];
            })
            ->values();

        $activityOverTime = Activity::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d') as date"),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'storageByType' => $storageByType,
            'activityOverTime' => $activityOverTime,
            'totalFiles' => (clone $query)->count(),
            'totalStorage' => (clone $query)->sum('size'),
        ]);
    }
}
