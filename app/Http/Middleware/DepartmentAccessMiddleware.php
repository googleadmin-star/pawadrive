<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\PermissionService;

class DepartmentAccessMiddleware
{
    protected PermissionService $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    public function handle(Request $request, Closure $next, ?string $requiredLevel = 'view'): Response
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $departmentId = $request->route('department')
            ?? $request->route('departmentId')
            ?? $request->input('department_id');

        if (!$departmentId) {
            abort(403, 'Department not specified.');
        }

        if (!$this->permissionService->userHasDepartmentAccess($user, (int) $departmentId, $requiredLevel)) {
            abort(403, 'You do not have access to this department.');
        }

        return $next($request);
    }
}
