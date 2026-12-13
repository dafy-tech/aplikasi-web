<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\JwtException;
use App\Models\RevokedToken;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use RuntimeException;

final class JwtService
{
    /**
     * Issue a signed RFC 7519 HS256 JWT access token.
     *
     * @return array{access_token: string, token_type: string, expires_in: int, jti: string}
     */
    public function issueToken(User $user): array
    {
        $now = time();
        $ttlSeconds = max(60, ((int) config('jwt.ttl_minutes', 60)) * 60);
        $exp = $now + $ttlSeconds;
        $jti = (string) Str::uuid();

        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];

        $payload = [
            'iss' => (string) config('jwt.issuer', config('app.url')),
            'sub' => (string) $user->id,
            'role' => $user->role->value,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $exp,
            'jti' => $jti,
        ];

        $encodedHeader = $this->base64UrlEncode((string) json_encode($header, JSON_THROW_ON_ERROR));
        $encodedPayload = $this->base64UrlEncode((string) json_encode($payload, JSON_THROW_ON_ERROR));
        $signature = $this->sign("{$encodedHeader}.{$encodedPayload}");

        return [
            'access_token' => "{$encodedHeader}.{$encodedPayload}.{$signature}",
            'token_type' => 'Bearer',
            'expires_in' => $ttlSeconds,
            'jti' => $jti,
        ];
    }

    /**
     * Verify signature, algorithm pinning, claims, expiry, and revocation status.
     *
     * @return array{iss: string, sub: string, role: string, iat: int, nbf: int, exp: int, jti: string}
     */
    public function verifyToken(string $token): array
    {
        $segments = explode('.', trim($token));
        if (count($segments) !== 3) {
            throw new JwtException('Malformed JWT token.');
        }

        [$encodedHeader, $encodedPayload, $providedSignature] = $segments;

        $header = $this->decodeJsonSegment($encodedHeader, 'Invalid JWT header.');
        if (($header['alg'] ?? null) !== 'HS256' || ($header['typ'] ?? null) !== 'JWT') {
            throw new JwtException('Unsupported JWT algorithm or type.');
        }

        $expectedSignature = $this->sign("{$encodedHeader}.{$encodedPayload}");
        if (! hash_equals($expectedSignature, $providedSignature)) {
            throw new JwtException('Invalid JWT signature.');
        }

        $payload = $this->decodeJsonSegment($encodedPayload, 'Invalid JWT payload.');

        $now = time();
        if (! isset($payload['sub'], $payload['jti'], $payload['exp'], $payload['iat'], $payload['iss'])) {
            throw new JwtException('JWT missing required claims.');
        }

        $expectedIssuer = (string) config('jwt.issuer', config('app.url'));
        if (! hash_equals($expectedIssuer, (string) $payload['iss'])) {
            throw new JwtException('Invalid JWT issuer.');
        }

        if ((int) $payload['exp'] <= $now) {
            throw new JwtException('JWT token has expired.');
        }

        if (isset($payload['nbf']) && (int) $payload['nbf'] > $now) {
            throw new JwtException('JWT token is not active yet.');
        }

        if ($this->isRevoked((string) $payload['jti'])) {
            throw new JwtException('JWT token has been revoked.');
        }

        /** @var array{iss: string, sub: string, role: string, iat: int, nbf: int, exp: int, jti: string} $payload */
        return $payload;
    }

    public function revokeToken(string $jti, int $userId, int $expiresAtTimestamp): void
    {
        RevokedToken::query()->firstOrCreate(
            ['jti' => $jti],
            [
                'user_id' => $userId,
                'expires_at' => CarbonImmutable::createFromTimestamp($expiresAtTimestamp),
                'created_at' => CarbonImmutable::now(),
            ],
        );
    }

    public function isRevoked(string $jti): bool
    {
        return RevokedToken::query()->where('jti', $jti)->exists();
    }

    private function sign(string $signingInput): string
    {
        $secret = $this->resolveSecret();

        return $this->base64UrlEncode(hash_hmac('sha256', $signingInput, $secret, true));
    }

    private function resolveSecret(): string
    {
        $secret = trim((string) config('jwt.secret', ''));
        if ($secret === '') {
            $secret = trim((string) config('app.key', ''));
        }

        if ($secret === '') {
            throw new RuntimeException('JWT_SECRET or APP_KEY must be configured.');
        }

        return $secret;
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeJsonSegment(string $segment, string $errorMessage): array
    {
        $decoded = $this->base64UrlDecode($segment);
        $data = json_decode($decoded, true);

        if (! is_array($data)) {
            throw new JwtException($errorMessage);
        }

        return $data;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder > 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        $decoded = base64_decode(strtr($data, '-_', '+/'), true);
        if ($decoded === false) {
            throw new JwtException('Invalid Base64Url encoding in JWT.');
        }

        return $decoded;
    }
}
