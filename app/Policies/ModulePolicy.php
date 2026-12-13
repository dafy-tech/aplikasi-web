<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Course;
use App\Models\Module;
use App\Models\User;

final class ModulePolicy
{
    public function create(User $user, Course $course): bool
    {
        return $user->isAdmin() || $course->instructor_id === $user->id;
    }

    public function update(User $user, Module $module): bool
    {
        return $user->isAdmin() || $module->course->instructor_id === $user->id;
    }

    public function delete(User $user, Module $module): bool
    {
        return $user->isAdmin() || $module->course->instructor_id === $user->id;
    }
}
