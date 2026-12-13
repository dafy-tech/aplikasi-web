<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CourseStatus;
use App\Enums\EnrollmentStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

final class EnrollmentService
{
    /**
     * @param  array<string, mixed>  $filters
     */
    public function listEnrollments(User $user, array $filters): LengthAwarePaginator
    {
        $perPage = min(50, max(1, (int) ($filters['per_page'] ?? 10)));

        $query = Enrollment::query()
            ->with(['course.instructor:id,name', 'user:id,name'])
            ->latest('enrolled_at');

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        return $query->paginate($perPage);
    }

    public function enroll(User $user, Course $course): Enrollment
    {
        if ($course->status !== CourseStatus::Published) {
            throw new UnprocessableEntityHttpException('Only published courses can be enrolled.');
        }

        $exists = Enrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($exists) {
            throw new ConflictHttpException('You are already enrolled in this course.');
        }

        $enrollment = Enrollment::query()->create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'status' => EnrollmentStatus::Active,
            'progress_percent' => 0,
            'enrolled_at' => CarbonImmutable::now(),
        ]);

        return $enrollment->load(['course.instructor:id,name', 'user:id,name']);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateProgress(Enrollment $enrollment, array $data): Enrollment
    {
        $updates = [];

        if (array_key_exists('progress_percent', $data)) {
            $progress = (int) $data['progress_percent'];
            $updates['progress_percent'] = $progress;

            if ($progress === 100) {
                $updates['status'] = EnrollmentStatus::Completed;
                $updates['completed_at'] = $enrollment->completed_at ?? CarbonImmutable::now();
            }
        }

        if (array_key_exists('status', $data)) {
            $status = EnrollmentStatus::from((string) $data['status']);
            $updates['status'] = $status;

            if ($status === EnrollmentStatus::Completed) {
                $updates['progress_percent'] = 100;
                $updates['completed_at'] = $enrollment->completed_at ?? CarbonImmutable::now();
            } elseif ($status === EnrollmentStatus::Active && ($updates['progress_percent'] ?? $enrollment->progress_percent) < 100) {
                $updates['completed_at'] = null;
            }
        }

        $enrollment->update($updates);

        return $enrollment->fresh(['course.instructor:id,name', 'user:id,name']);
    }
}
