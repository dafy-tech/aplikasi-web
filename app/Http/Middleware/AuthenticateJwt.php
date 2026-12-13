<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Exceptions\JwtException;
use App\Models\User;
use App\Services\JwtService;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class AuthenticateJwt
{
    public function __construct(
        private readonly JwtService $jwtService,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        if (! is_string($token) || $token === '') {
            return ApiResponse::error(
                code: 'UNAUTHENTICATED',
                message: 'Authorization Bearer JWT token is required.',
                status: 401,
            );
        }

        try {
            $payload = $this->jwtService->verifyToken($token);
        } catch (JwtException $exception) {
            return ApiResponse::error(
                code: 'UNAUTHENTICATED',
                message: $exception->getMessage(),
                status: 401,
            );
        }

        $user = User::query()->find((int) $payload['sub']);
        if (! $user instanceof User) {
            return ApiResponse::error(
                code: 'UNAUTHENTICATED',
                message: 'Authenticated user account no longer exists.',
                status: 401,
            );
        }

        Auth::setUser($user);
        $request->setUserResolver(static fn (): User => $user);
        $request->attributes->set('jwt_payload', $payload);

        return $next($request);
    }
}
