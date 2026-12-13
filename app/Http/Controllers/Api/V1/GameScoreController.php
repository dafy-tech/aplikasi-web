<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreGameScoreRequest;
use App\Http\Resources\Api\V1\GameScoreResource;
use App\Models\GameScore;
use App\Models\User;
use App\Services\GameScoreService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class GameScoreController extends Controller
{
    public function __construct(
        private readonly GameScoreService $gameScoreService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $scores = $this->gameScoreService->listScores($user, $request->query());

        return ApiResponse::paginated(
            paginator: $scores,
            items: GameScoreResource::collection($scores->items()),
            message: 'Game scores retrieved successfully.',
        );
    }

    public function store(StoreGameScoreRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $score = $this->gameScoreService->recordScore($user, $request->validated());

        return ApiResponse::success(
            data: new GameScoreResource($score),
            message: 'Game score recorded successfully.',
            status: 201,
        );
    }

    public function destroy(Request $request, GameScore $score): Response
    {
        /** @var User $user */
        $user = $request->user();
        Gate::forUser($user)->authorize('delete', $score);

        $this->gameScoreService->deleteScore($score);

        return response()->noContent();
    }
}
