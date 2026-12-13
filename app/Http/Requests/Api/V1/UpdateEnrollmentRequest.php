<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Enums\EnrollmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateEnrollmentRequest extends FormRequest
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
            'progress_percent' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'status' => ['sometimes', 'string', Rule::in(EnrollmentStatus::values())],
        ];
    }
}
