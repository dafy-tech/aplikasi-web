<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Enums\ModuleContentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateModuleRequest extends FormRequest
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
            'title' => ['sometimes', 'string', 'min:3', 'max:160'],
            'content_type' => ['sometimes', 'string', Rule::in(ModuleContentType::values())],
            'content_summary' => ['sometimes', 'string', 'min:5', 'max:3000'],
            'order_index' => ['sometimes', 'integer', 'min:1', 'max:500'],
            'duration_minutes' => ['sometimes', 'integer', 'min:1', 'max:600'],
            'is_preview' => ['sometimes', 'boolean'],
        ];
    }
}
