<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\V1;

use App\Models\GameScore;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin GameScore */
final class GameScoreResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'course_id' => $this->course_id,
            'game_title' => $this->game_title,
            'score' => $this->score,
            'max_score' => $this->max_score,
            'accuracy_percent' => $this->accuracyPercent(),
            'completion_seconds' => $this->completion_seconds,
            'played_at' => $this->played_at?->toIso8601String(),
            'player_name' => $this->whenLoaded('user', fn (): string => $this->user->name),
            'course' => $this->whenLoaded('course', fn (): array => [
                'id' => $this->course->id,
                'code' => $this->course->code,
                'title' => $this->course->title,
            ]),
        ];
    }
}
