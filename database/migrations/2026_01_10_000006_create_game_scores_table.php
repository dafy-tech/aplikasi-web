<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_scores', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('game_title', 160);
            $table->unsignedInteger('score');
            $table->unsignedInteger('max_score');
            $table->unsignedInteger('completion_seconds');
            $table->timestamp('played_at')->useCurrent();
            $table->timestamps();

            $table->index(['course_id', 'score', 'completion_seconds']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_scores');
    }
};
