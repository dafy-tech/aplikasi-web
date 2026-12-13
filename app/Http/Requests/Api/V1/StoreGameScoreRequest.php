<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

final class StoreGameScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'game_title' => ['required', 'string', 'min:3', 'max:160'],
            'max_score' => ['required', 'integer', 'min:1', 'max:100000'],
            'score' => ['required', 'integer', 'min:0', 'lte:max_score'],
            'completion_seconds' => ['required', 'integer', 'min:1', 'max:86400'],
        ];
    }
}
