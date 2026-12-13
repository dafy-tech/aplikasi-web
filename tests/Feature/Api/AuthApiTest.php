<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

final class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_and_cannot_escalate_role_to_admin(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Alya Putri',
            'email' => 'alya@edulearn.test',
            'password' => 'SecretPass123',
            'password_confirmation' => 'SecretPass123',
            'role' => 'admin',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.email', 'alya@edulearn.test')
            ->assertJsonPath('data.user.role', UserRole::Student->value);

        $this->assertDatabaseHas('users', [
            'email' => 'alya@edulearn.test',
            'role' => UserRole::Student->value,
        ]);
    }

    public function test_register_validation_returns_422_envelope(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'A',
            'email' => 'not-an-email',
            'password' => 'short',
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('error.code', 'VALIDATION_ERROR')
            ->assertJsonStructure(['error' => ['details' => ['name', 'email', 'password']]]);
    }

    public function test_login_me_refresh_and_logout_revocation_flow(): void
    {
        $user = User::factory()->student()->create([
            'email' => 'dinta@edulearn.test',
            'password' => Hash::make('Password123!'),
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'dinta@edulearn.test',
            'password' => 'Password123!',
        ]);

        $login->assertOk()
            ->assertJsonPath('data.user.id', $user->id);

        $token = (string) $login->json('data.access_token');

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'dinta@edulearn.test');

        $refresh = $this->withToken($token)
            ->postJson('/api/v1/auth/refresh')
            ->assertOk();

        $newToken = (string) $refresh->json('data.access_token');
        $this->assertNotSame($token, $newToken);

        // Old rotated token must be rejected
        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();

        // Logout revokes the active token
        $this->withToken($newToken)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        $this->withToken($newToken)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }

    public function test_invalid_credentials_return_401(): void
    {
        User::factory()->student()->create([
            'email' => 'valid@edulearn.test',
            'password' => Hash::make('Password123!'),
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'valid@edulearn.test',
            'password' => 'WrongPassword!',
        ])->assertUnauthorized()
            ->assertJsonPath('error.code', 'INVALID_CREDENTIALS');
    }

    public function test_auth_login_enforces_rate_limiting(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/api/v1/auth/login', [
                'email' => 'rate@edulearn.test',
                'password' => 'WrongPassword!',
            ])->assertUnauthorized();
        }

        $this->postJson('/api/v1/auth/login', [
            'email' => 'rate@edulearn.test',
            'password' => 'WrongPassword!',
        ])->assertStatus(429)
            ->assertJsonPath('error.code', 'RATE_LIMIT_EXCEEDED');
    }
}
