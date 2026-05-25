<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\SharedController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\AdminController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::get('/login/password', [LoginController::class, 'showPasswordForm'])->name('login.password');
    Route::post('/login/password', [LoginController::class, 'passwordLogin'])->name('login.password.submit');

    Route::get('/auth/google', [LoginController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [LoginController::class, 'handleGoogleCallback']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/analytics', [DashboardController::class, 'getStorageAnalytics'])->name('dashboard.analytics');

    /*
    | Departments
    */
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('/departments/{department}', [DepartmentController::class, 'show'])->name('departments.show');

    Route::post('/departments/{department}/folders', [DepartmentController::class, 'createFolder'])->name('departments.folders.create');
    Route::put('/folders/{folder}/rename', [DepartmentController::class, 'renameFolder'])->name('folders.rename');
    Route::put('/folders/{folder}/move', [DepartmentController::class, 'moveFolder'])->name('folders.move');
    Route::post('/folders/{folder}/archive', [DepartmentController::class, 'archiveFolder'])->name('folders.archive');
    Route::get('/folders/{folder}/contents', [DepartmentController::class, 'getFolderContents'])->name('folders.contents');
    Route::get('/departments/{department}/folder-tree', [DepartmentController::class, 'getFolderTree'])->name('departments.folder-tree');

    Route::post('/departments/{department}/members', [DepartmentController::class, 'addMember'])->name('departments.members.add');
    Route::delete('/departments/{department}/members/{user}', [DepartmentController::class, 'removeMember'])->name('departments.members.remove');
    Route::put('/departments/{department}/members/{user}/role', [DepartmentController::class, 'updateMemberRole'])->name('departments.members.role');

    /*
    | Files
    */
    Route::post('/files/upload', [FileController::class, 'upload'])->name('files.upload');
    Route::get('/files/{file}', [FileController::class, 'show'])->name('files.show');
    Route::get('/files/{file}/preview', [FileController::class, 'preview'])->name('files.preview');
    Route::get('/files/{file}/download', [FileController::class, 'download'])->name('files.download');
    Route::post('/files/{file}/star', [FileController::class, 'toggleStar'])->name('files.star');
    Route::delete('/files/{file}', [FileController::class, 'delete'])->name('files.delete');
    Route::post('/files/{file}/share', [FileController::class, 'share'])->name('files.share');

    Route::get('/starred', [FileController::class, 'starred'])->name('files.starred');

    /*
    | Shared
    */
    Route::get('/shared', [SharedController::class, 'index'])->name('shared.index');
    Route::get('/shared/access/{token}', [SharedController::class, 'accessByToken'])->name('shared.access');

    /*
    | Search
    */
    Route::get('/search', [SearchController::class, 'search'])->name('search');

    /*
    | Notifications
    */
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');

    /*
    | Admin Routes (Super Admin only)
    */
    Route::middleware(['role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'createUser'])->name('users.create');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

        Route::get('/departments', [AdminController::class, 'departments'])->name('departments');
        Route::post('/departments', [AdminController::class, 'createDepartment'])->name('departments.create');
        Route::put('/departments/{department}', [AdminController::class, 'updateDepartment'])->name('departments.update');

        Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs');

        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

        Route::get('/workspace', [AdminController::class, 'workspaceIntegration'])->name('workspace');
        Route::post('/workspace/sync-users', [AdminController::class, 'syncWorkspaceUsers'])->name('workspace.sync-users');
        Route::post('/workspace/sync-groups', [AdminController::class, 'syncWorkspaceGroups'])->name('workspace.sync-groups');

        Route::get('/sharing', [AdminController::class, 'sharingApprovals'])->name('sharing');
        Route::post('/sharing/{permission}/revoke', [AdminController::class, 'revokeShare'])->name('sharing.revoke');

        Route::get('/security', [AdminController::class, 'security'])->name('security');
    });
});
