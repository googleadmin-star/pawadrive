<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        if ($this->isHttpException($e)) {
            $status = $e->getStatusCode();
            if (in_array($status, [403, 404, 429, 500, 503])) {
                return response()->view("errors.{$status}", [], $status);
            }
        }

        return parent::render($request, $e);
    }
}
