<?php

declare(strict_types=1);

return [
    'secret' => env('JWT_SECRET', ''),
    'ttl_minutes' => (int) env('JWT_TTL_MINUTES', 60),
    'issuer' => env('JWT_ISSUER', env('APP_URL', 'http://127.0.0.1:8000')),
    'algo' => 'HS256',
];
