<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\V1;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Course */
final class CourseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'category' => $this->category->value,
            'level' => $this->level->value,
            'status' => $this->status->value,
            'duration_minutes' => $this->duration_minutes,
            'modules_count' => $this->whenCounted('modules'),
            'instructor' => $this->whenLoaded('instructor', fn (): array => [
                'id' => $this->instructor->id,
                'name' => $this->instructor->name,
            ]),
            'modules' => ModuleResource::collection($this->whenLoaded('modules')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
