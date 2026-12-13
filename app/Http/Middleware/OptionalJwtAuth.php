<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Exceptions\JwtException;
use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class OptionalJwtAuth
{
    public function __construct(
        private readonly JwtService $jwtService,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        if (is_string($token) && $token !== '') {
            try {
                $payload = $this->jwtService->verifyToken($token);
                $user = User::query()->find((int) $payload['sub']);
                if ($user instanceof User) {
                    Auth::setUser($user);
                    $request->setUserResolver(static fn (): User => $user);
                    $request->attributes->set('jwt_payload', $payload);
                }
            } catch (JwtException) {
                // Public endpoints proceed as unauthenticated guest when optional token is invalid.
            }
        }

        return $next($request);
    }
}
