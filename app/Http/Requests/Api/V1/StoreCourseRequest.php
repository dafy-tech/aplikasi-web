<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Enums\CourseCategory;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreCourseRequest extends FormRequest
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
            'code' => ['required', 'string', 'min:3', 'max:32', 'unique:courses,code'],
            'title' => ['required', 'string', 'min:3', 'max:160'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'category' => ['required', 'string', Rule::in(CourseCategory::values())],
            'level' => ['required', 'string', Rule::in(CourseLevel::values())],
            'status' => ['sometimes', 'string', Rule::in(CourseStatus::values())],
            'duration_minutes' => ['sometimes', 'integer', 'min:15', 'max:10000'],
        ];
    }
}
