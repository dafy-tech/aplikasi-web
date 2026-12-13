<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\GameScore;
use App\Models\User;

final class GameScorePolicy
{
    public function view(User $user, GameScore $score): bool
    {
        return $user->isAdmin() || $user->isInstructor() || $score->user_id === $user->id;
    }

    public function delete(User $user, GameScore $score): bool
    {
        return $user->isAdmin() || $score->user_id === $user->id;
    }
}
