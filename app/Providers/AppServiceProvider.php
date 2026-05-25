<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\App\Services\GoogleWorkspaceService::class, function ($app) {
            return new \App\Services\GoogleWorkspaceService();
        });

        $this->app->singleton(\App\Services\AuditService::class, function ($app) {
            return new \App\Services\AuditService();
        });

        $this->app->singleton(\App\Services\PermissionService::class, function ($app) {
            return new \App\Services\PermissionService();
        });

        $this->app->singleton(\App\Services\GoogleDriveSyncService::class, function ($app) {
            return new \App\Services\GoogleDriveSyncService(
                $app->make(\App\Services\GoogleWorkspaceService::class),
                $app->make(\App\Services\AuditService::class)
            );
        });
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
    }
}
