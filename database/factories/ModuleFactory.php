<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ModuleContentType;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Module>
 */
class ModuleFactory extends Factory
{
    protected $model = Module::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => rtrim(fake()->sentence(4), '.'),
            'content_type' => fake()->randomElement(ModuleContentType::cases()),
            'content_summary' => fake()->paragraph(1),
            'order_index' => fake()->numberBetween(1, 10),
            'duration_minutes' => fake()->numberBetween(15, 90),
            'is_preview' => fake()->boolean(30),
        ];
    }
}
