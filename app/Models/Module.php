<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ModuleContentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'content_type',
        'content_summary',
        'order_index',
        'duration_minutes',
        'is_preview',
    ];

    protected function casts(): array
    {
        return [
            'content_type' => ModuleContentType::class,
            'order_index' => 'integer',
            'duration_minutes' => 'integer',
            'is_preview' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
