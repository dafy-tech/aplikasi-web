<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class GameScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'game_title',
        'score',
        'max_score',
        'completion_seconds',
        'played_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'max_score' => 'integer',
            'completion_seconds' => 'integer',
            'played_at' => 'immutable_datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function accuracyPercent(): float
    {
        if ($this->max_score <= 0) {
            return 0.0;
        }

        return round(($this->score / $this->max_score) * 100, 2);
    }
}
