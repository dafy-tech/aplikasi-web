<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

final class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return ApiResponse::success(
            data: [
                'status' => 'ok',
                'service' => 'EduLearn Service API',
                'version' => '1.0.0',
                'timestamp' => now()->toIso8601String(),
            ],
            message: 'EduLearn Service API is operational.',
        );
    }
}
