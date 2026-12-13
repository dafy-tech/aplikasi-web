<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title', 160);
            $table->string('content_type', 24)->index();
            $table->text('content_summary');
            $table->unsignedInteger('order_index')->default(1);
            $table->unsignedInteger('duration_minutes')->default(30);
            $table->boolean('is_preview')->default(false);
            $table->timestamps();

            $table->index(['course_id', 'order_index']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
