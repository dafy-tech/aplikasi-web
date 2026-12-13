<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exceptions\JwtException;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class JwtServiceTest extends TestCase
{
    use RefreshDatabase;

    private JwtService $jwt;

    protected function setUp(): void
    {
        parent::setUp();
        $this->jwt = app(JwtService::class);
    }

    public function test_it_issues_and_verifies_hs256_jwt(): void
    {
        $user = User::factory()->student()->create();
        $issued = $this->jwt->issueToken($user);

        $payload = $this->jwt->verifyToken($issued['access_token']);

        $this->assertSame((string) $user->id, $payload['sub']);
        $this->assertSame('student', $payload['role']);
        $this->assertSame($issued['jti'], $payload['jti']);
    }

    public function test_it_rejects_tampered_signature(): void
    {
        $user = User::factory()->student()->create();
        $issued = $this->jwt->issueToken($user);
        [$h, $p] = explode('.', $issued['access_token']);

        $this->expectException(JwtException::class);
        $this->jwt->verifyToken("{$h}.{$p}.invalid_signature");
    }

    public function test_it_rejects_alg_none_forgery(): void
    {
        $header = rtrim(strtr(base64_encode('{"alg":"none","typ":"JWT"}'), '+/', '-_'), '=');
        $payload = rtrim(strtr(base64_encode(json_encode([
            'iss' => config('jwt.issuer'),
            'sub' => '1',
            'role' => 'admin',
            'iat' => time(),
            'exp' => time() + 3600,
            'jti' => 'forged-jti',
        ], JSON_THROW_ON_ERROR)), '+/', '-_'), '=');

        $this->expectException(JwtException::class);
        $this->jwt->verifyToken("{$header}.{$payload}.");
    }

    public function test_it_rejects_revoked_token(): void
    {
        $user = User::factory()->student()->create();
        $issued = $this->jwt->issueToken($user);
        $payload = $this->jwt->verifyToken($issued['access_token']);

        $this->jwt->revokeToken($payload['jti'], $user->id, $payload['exp']);

        $this->expectException(JwtException::class);
        $this->jwt->verifyToken($issued['access_token']);
    }
}
