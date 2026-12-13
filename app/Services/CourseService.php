<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\GameScore;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

final class CourseService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function listCourses(array $filters, ?User $viewer = null): LengthAwarePaginator
    {
        $perPage = min(50, max(1, (int) ($filters['per_page'] ?? 10)));

        $query = Course::query()
            ->with(['instructor:id,name'])
            ->withCount('modules');

        if (! $viewer instanceof User || $viewer->isStudent()) {
            $query->published();
        } elseif ($viewer->isInstructor()) {
            $query->where(function (Builder $builder) use ($viewer): void {
                $builder->where('status', CourseStatus::Published->value)
                    ->orWhere('instructor_id', $viewer->id);
            });
        }

        if (! empty($filters['category'])) {
            $query->where('category', (string) $filters['category']);
        }

        if (! empty($filters['level'])) {
            $query->where('level', (string) $filters['level']);
        }

        if (! empty($filters['status']) && $viewer instanceof User && ! $viewer->isStudent()) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['search'])) {
            $term = trim((string) $filters['search']);
            $query->where(function (Builder $builder) use ($term): void {
                $builder->where('title', 'like', "%{$term}%")
                    ->orWhere('code', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        $sort = (string) ($filters['sort'] ?? 'newest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at', 'asc'),
            'title' => $query->orderBy('title', 'asc'),
            'duration' => $query->orderBy('duration_minutes', 'desc'),
            default => $query->orderBy('created_at', 'desc'),
        };

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createCourse(User $instructor, array $data): Course
    {
        $course = Course::query()->create([
            'instructor_id' => $instructor->id,
            'code' => strtoupper(trim((string) $data['code'])),
            'title' => trim((string) $data['title']),
            'slug' => $this->generateUniqueSlug((string) $data['title']),
            'description' => trim((string) $data['description']),
            'category' => $data['category'],
            'level' => $data['level'],
            'status' => $data['status'] ?? CourseStatus::Draft->value,
            'duration_minutes' => (int) ($data['duration_minutes'] ?? 120),
        ]);

        return $course->load(['instructor:id,name'])->loadCount('modules');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateCourse(Course $course, array $data): Course
    {
        $updates = [];

        if (array_key_exists('code', $data)) {
            $updates['code'] = strtoupper(trim((string) $data['code']));
        }
        if (array_key_exists('title', $data)) {
            $title = trim((string) $data['title']);
            $updates['title'] = $title;
            if ($title !== $course->title) {
                $updates['slug'] = $this->generateUniqueSlug($title, $course->id);
            }
        }
        if (array_key_exists('description', $data)) {
            $updates['description'] = trim((string) $data['description']);
        }
        if (array_key_exists('category', $data)) {
            $updates['category'] = $data['category'];
        }
        if (array_key_exists('level', $data)) {
            $updates['level'] = $data['level'];
        }
        if (array_key_exists('status', $data)) {
            $updates['status'] = $data['status'];
        }
        if (array_key_exists('duration_minutes', $data)) {
            $updates['duration_minutes'] = (int) $data['duration_minutes'];
        }

        $course->update($updates);

        return $course->fresh(['instructor:id,name'])->loadCount('modules');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getLeaderboard(Course $course, int $limit = 10): array
    {
        $boundedLimit = min(25, max(1, $limit));
        $cacheKey = self::leaderboardCacheKey($course->id, $boundedLimit);

        /** @var list<array<string, mixed>> $entries */
        $entries = Cache::remember($cacheKey, now()->addSeconds(60), function () use ($course, $boundedLimit): array {
            $scores = GameScore::query()
                ->with('user:id,name')
                ->where('course_id', $course->id)
                ->orderByDesc('score')
                ->orderBy('completion_seconds')
                ->orderBy('played_at')
                ->limit($boundedLimit * 3)
                ->get();

            $bestPerUser = [];
            foreach ($scores as $entry) {
                if (isset($bestPerUser[$entry->user_id])) {
                    continue;
                }

                $bestPerUser[$entry->user_id] = [
                    'player_name' => $entry->user?->name ?? 'Anonymous',
                    'game_title' => $entry->game_title,
                    'best_score' => $entry->score,
                    'max_score' => $entry->max_score,
                    'accuracy_percent' => $entry->accuracyPercent(),
                    'completion_seconds' => $entry->completion_seconds,
                    'played_at' => $entry->played_at?->toIso8601String(),
                ];

                if (count($bestPerUser) >= $boundedLimit) {
                    break;
                }
            }

            $ranked = [];
            $rank = 1;
            foreach (array_values($bestPerUser) as $row) {
                $ranked[] = array_merge(['rank' => $rank++], $row);
            }

            return $ranked;
        });

        return $entries;
    }

    public static function invalidateLeaderboardCache(int $courseId): void
    {
        for ($limit = 1; $limit <= 25; $limit++) {
            Cache::forget(self::leaderboardCacheKey($courseId, $limit));
        }
    }

    private static function leaderboardCacheKey(int $courseId, int $limit): string
    {
        return "courses:{$courseId}:leaderboard:{$limit}";
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug !== '' ? $baseSlug : 'course';
        $suffix = 1;

        while (
            Course::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, static fn (Builder $query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
