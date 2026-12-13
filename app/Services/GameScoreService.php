<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\GameScore;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

final class GameScoreService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function listScores(User $user, array $filters): LengthAwarePaginator
    {
        $perPage = min(50, max(1, (int) ($filters['per_page'] ?? 10)));

        $query = GameScore::query()
            ->with(['user:id,name', 'course:id,code,title'])
            ->latest('played_at');

        if ($user->isStudent()) {
            $query->where('user_id', $user->id);
        }

        if (! empty($filters['course_id'])) {
            $query->where('course_id', (int) $filters['course_id']);
        }

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function recordScore(User $user, array $data): GameScore
    {
        $course = Course::query()->findOrFail((int) $data['course_id']);
        if ($course->status !== CourseStatus::Published) {
            throw new UnprocessableEntityHttpException('Game scores can only be submitted for published courses.');
        }

        $score = GameScore::query()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'game_title' => trim((string) $data['game_title']),
            'score' => (int) $data['score'],
            'max_score' => (int) $data['max_score'],
            'completion_seconds' => (int) $data['completion_seconds'],
            'played_at' => CarbonImmutable::now(),
        ]);

        CourseService::invalidateLeaderboardCache($course->id);

        return $score->load(['user:id,name', 'course:id,code,title']);
    }

    public function deleteScore(GameScore $score): void
    {
        $courseId = $score->course_id;
        $score->delete();
        CourseService::invalidateLeaderboardCache($courseId);
    }
}
