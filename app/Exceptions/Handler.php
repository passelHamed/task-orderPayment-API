<?php

namespace App\Exceptions;

use App\Services\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Throwable;

class Handler extends \Illuminate\Foundation\Exceptions\Handler
{
    public function render($request, Throwable $e)
    {
        if ($request->expectsJson()) {
            if ($e instanceof AuthenticationException) {
                return ApiResponse::error('Unauthenticated', 401);
            }

            if ($e instanceof \App\Exceptions\OrderDeletionException) {
                return ApiResponse::error($e->getMessage(), 400);
            }

            if ($e instanceof ModelNotFoundException) {
                return ApiResponse::error('Resource not found', 404);
            }

            if ($e instanceof NotFoundHttpException) {
                return ApiResponse::error('Endpoint not found', 404);
            }

            if ($e instanceof MethodNotAllowedHttpException) {
                return ApiResponse::error('Method not allowed', 405);
            }

            return ApiResponse::error(
                'Server Error',
                500,
                config('app.debug') ? $e->getMessage() : null
            );
        }

        return parent::render($request, $e);
    }
}
