<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Course;
use App\Models\GameScore;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameScore>
 */
class GameScoreFactory extends Factory
{
    protected $model = GameScore::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $maxScore = 1000;

        return [
            'user_id' => User::factory()->student(),
            'course_id' => Course::factory()->published(),
            'game_title' => 'EduQuest Challenge',
            'score' => fake()->numberBetween(450, $maxScore),
            'max_score' => $maxScore,
            'completion_seconds' => fake()->numberBetween(45, 360),
            'played_at' => now(),
        ];
    }
}
