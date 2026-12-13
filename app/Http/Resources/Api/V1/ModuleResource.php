<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\V1;

use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Module */
final class ModuleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_id' => $this->course_id,
            'title' => $this->title,
            'content_type' => $this->content_type->value,
            'content_summary' => $this->content_summary,
            'order_index' => $this->order_index,
            'duration_minutes' => $this->duration_minutes,
            'is_preview' => $this->is_preview,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
