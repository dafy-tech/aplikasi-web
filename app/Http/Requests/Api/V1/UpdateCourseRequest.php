<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Enums\CourseCategory;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateCourseRequest extends FormRequest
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
        /** @var Course|null $course */
        $course = $this->route('course');

        return [
            'code' => ['sometimes', 'string', 'min:3', 'max:32', Rule::unique('courses', 'code')->ignore($course?->id)],
            'title' => ['sometimes', 'string', 'min:3', 'max:160'],
            'description' => ['sometimes', 'string', 'min:10', 'max:5000'],
            'category' => ['sometimes', 'string', Rule::in(CourseCategory::values())],
            'level' => ['sometimes', 'string', Rule::in(CourseLevel::values())],
            'status' => ['sometimes', 'string', Rule::in(CourseStatus::values())],
            'duration_minutes' => ['sometimes', 'integer', 'min:15', 'max:10000'],
        ];
    }
}
