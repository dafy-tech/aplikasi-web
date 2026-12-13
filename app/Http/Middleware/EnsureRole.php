<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return ApiResponse::error(
                code: 'UNAUTHENTICATED',
                message: 'Authentication is required.',
                status: 401,
            );
        }

        if (! in_array($user->role->value, $roles, true)) {
            return ApiResponse::error(
                code: 'FORBIDDEN',
                message: 'You do not have permission to perform this action.',
                status: 403,
            );
        }

        return $next($request);
    }
}
