<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Enums\ModuleContentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreModuleRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:3', 'max:160'],
            'content_type' => ['required', 'string', Rule::in(ModuleContentType::values())],
            'content_summary' => ['required', 'string', 'min:5', 'max:3000'],
            'order_index' => ['required', 'integer', 'min:1', 'max:500'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'is_preview' => ['sometimes', 'boolean'],
        ];
    }
}
