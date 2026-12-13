<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use App\Services\JwtService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

final class AuthController extends Controller
{
    public function __construct(
        private readonly JwtService $jwtService,
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => trim((string) $validated['name']),
            'email' => strtolower(trim((string) $validated['email'])),
            'password' => $validated['password'],
            'role' => UserRole::Student,
        ]);

        $token = $this->jwtService->issueToken($user);

        return ApiResponse::success(
            data: [
                'token_type' => $token['token_type'],
                'access_token' => $token['access_token'],
                'expires_in' => $token['expires_in'],
                'user' => new UserResource($user),
            ],
            message: 'Account registered successfully.',
            status: 201,
        );
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $email = strtolower(trim((string) $validated['email']));

        $user = User::query()->where('email', $email)->first();
        if (! $user instanceof User || ! Hash::check((string) $validated['password'], $user->password)) {
            return ApiResponse::error(
                code: 'INVALID_CREDENTIALS',
                message: 'Invalid email or password.',
                status: 401,
            );
        }

        $token = $this->jwtService->issueToken($user);

        return ApiResponse::success(
            data: [
                'token_type' => $token['token_type'],
                'access_token' => $token['access_token'],
                'expires_in' => $token['expires_in'],
                'user' => new UserResource($user),
            ],
            message: 'Login successful.',
        );
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return ApiResponse::success(
            data: new UserResource($user),
            message: 'Authenticated profile retrieved.',
        );
    }

    public function refresh(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        /** @var array{jti: string, exp: int} $payload */
        $payload = $request->attributes->get('jwt_payload');

        $this->jwtService->revokeToken($payload['jti'], $user->id, (int) $payload['exp']);
        $newToken = $this->jwtService->issueToken($user);

        return ApiResponse::success(
            data: [
                'token_type' => $newToken['token_type'],
                'access_token' => $newToken['access_token'],
                'expires_in' => $newToken['expires_in'],
                'user' => new UserResource($user),
            ],
            message: 'Token refreshed successfully.',
        );
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        /** @var array{jti: string, exp: int} $payload */
        $payload = $request->attributes->get('jwt_payload');

        $this->jwtService->revokeToken($payload['jti'], $user->id, (int) $payload['exp']);

        return ApiResponse::success(
            data: null,
            message: 'Logged out successfully. Token has been revoked.',
        );
    }
}
