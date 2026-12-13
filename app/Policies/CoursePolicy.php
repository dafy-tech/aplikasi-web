<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\User;

final class CoursePolicy
{
    public function view(?User $user, Course $course): bool
    {
        if ($course->status === CourseStatus::Published) {
            return true;
        }

        if (! $user instanceof User) {
            return false;
        }

        return $user->isAdmin() || $course->instructor_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isInstructor();
    }

    public function update(User $user, Course $course): bool
    {
        return $user->isAdmin() || $course->instructor_id === $user->id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->isAdmin() || $course->instructor_id === $user->id;
    }
}
