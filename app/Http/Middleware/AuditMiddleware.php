<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\AuditService;

class AuditMiddleware
{
    protected AuditService $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (auth()->check() && $request->isMethod('POST')) {
            $user = auth()->user();
            $path = $request->path();

            $this->auditService->log(
                'request',
                'http',
                null,
                "{$request->method()} {$path}",
                [
                    'path' => $path,
                    'method' => $request->method(),
                    'input' => $request->except(['password', 'password_confirmation', 'two_factor_secret']),
                ],
                'info'
            );
        }

        return $response;
    }
}
