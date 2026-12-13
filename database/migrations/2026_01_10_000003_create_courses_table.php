<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->string('code', 32)->unique();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->text('description');
            $table->string('category', 32)->index();
            $table->string('level', 24)->index();
            $table->string('status', 24)->default('draft')->index();
            $table->unsignedInteger('duration_minutes')->default(120);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
