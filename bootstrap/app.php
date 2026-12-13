<?php

declare(strict_types=1);

use App\Http\Middleware\AuthenticateJwt;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\OptionalJwtAuth;
use App\Support\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'jwt.auth' => AuthenticateJwt::class,
            'jwt.optional' => OptionalJwtAuth::class,
            'role' => EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $isApi = static fn (Request $request): bool => $request->is('api/*') || $request->expectsJson();

        $exceptions->shouldRenderJsonWhen($isApi);

        $exceptions->render(function (ValidationException $e, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return ApiResponse::error(
                code: 'VALIDATION_ERROR',
                message: 'The submitted data is invalid.',
                status: 422,
                details: $e->errors(),
            );
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return ApiResponse::error(
                code: 'UNAUTHENTICATED',
                message: 'Authentication is required.',
                status: 401,
            );
        });

        $exceptions->render(function (AuthorizationException|AccessDeniedHttpException $e, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return ApiResponse::error(
                code: 'FORBIDDEN',
                message: 'You do not have permission to access or modify this resource.',
                status: 403,
            );
        });

        $exceptions->render(function (ModelNotFoundException|NotFoundHttpException $e, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return ApiResponse::error(
                code: 'NOT_FOUND',
                message: 'The requested resource was not found.',
                status: 404,
            );
        });

        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return ApiResponse::error(
                code: 'METHOD_NOT_ALLOWED',
                message: 'HTTP method is not allowed for this endpoint.',
                status: 405,
            );
        });

        $exceptions->render(function (ConflictHttpException $e, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return ApiResponse::error(
                code: 'CONFLICT',
                message: $e->getMessage() !== '' ? $e->getMessage() : 'Resource conflict detected.',
                status: 409,
            );
        });

        $exceptions->render(function (UnprocessableEntityHttpException $e, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            return ApiResponse::error(
                code: 'UNPROCESSABLE_ENTITY',
                message: $e->getMessage() !== '' ? $e->getMessage() : 'The request cannot be processed.',
                status: 422,
            );
        });

        $exceptions->render(function (ThrottleRequestsException $e, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            $headers = $e->getHeaders();
            $retryAfter = (int) ($headers['Retry-After'] ?? 60);

            return ApiResponse::error(
                code: 'RATE_LIMIT_EXCEEDED',
                message: 'Too many requests. Please slow down and try again later.',
                status: 429,
                details: ['retry_after_seconds' => $retryAfter],
            )->withHeaders($headers);
        });

        $exceptions->render(function (Throwable $e, Request $request) use ($isApi) {
            if (! $isApi($request)) {
                return null;
            }

            $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
            $message = $status >= 500
                ? 'An unexpected server error occurred.'
                : ($e->getMessage() !== '' ? $e->getMessage() : 'Request failed.');

            return ApiResponse::error(
                code: $status >= 500 ? 'INTERNAL_SERVER_ERROR' : 'HTTP_ERROR',
                message: $message,
                status: $status,
            );
        });
    })->create();
