<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Enums\CourseCategory;
use App\Models\Course;
use App\Models\Module;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CourseAndModuleApiTest extends TestCase
{
    use RefreshDatabase;

    private function jwtFor(User $user): string
    {
        return app(JwtService::class)->issueToken($user)['access_token'];
    }

    public function test_public_listing_filters_published_courses_and_hides_drafts(): void
    {
        Course::factory()->published()->create([
            'code' => 'GMD-101',
            'title' => 'Unity Game Edukasi',
            'category' => CourseCategory::GameDev,
        ]);
        Course::factory()->draft()->create([
            'code' => 'GMD-999',
            'title' => 'Hidden Draft Game',
            'category' => CourseCategory::GameDev,
        ]);

        $response = $this->getJson('/api/v1/courses?category=game_dev&search=Unity&per_page=5');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.code', 'GMD-101')
            ->assertJsonPath('meta.pagination.total', 1);
    }

    public function test_rbac_blocks_student_from_creating_course(): void
    {
        $student = User::factory()->student()->create();

        $this->withToken($this->jwtFor($student))
            ->postJson('/api/v1/courses', [
                'code' => 'HACK-01',
                'title' => 'Unauthorized Course',
                'description' => 'Student must not create courses.',
                'category' => 'game_dev',
                'level' => 'beginner',
            ])->assertForbidden()
            ->assertJsonPath('error.code', 'FORBIDDEN');
    }

    public function test_instructor_can_crud_own_course_but_cannot_modify_other_instructors_course(): void
    {
        $instructorA = User::factory()->instructor()->create();
        $instructorB = User::factory()->instructor()->create();
        $admin = User::factory()->admin()->create();

        $created = $this->withToken($this->jwtFor($instructorA))
            ->postJson('/api/v1/courses', [
                'code' => 'INF-301',
                'title' => 'Desain Media Interaktif',
                'description' => 'Belajar merancang media pembelajaran interaktif.',
                'category' => 'multimedia',
                'level' => 'intermediate',
                'status' => 'published',
                'duration_minutes' => 180,
            ])->assertCreated();

        $courseId = (int) $created->json('data.id');

        // Anti-BOLA: Instructor B cannot edit Instructor A's course
        $this->withToken($this->jwtFor($instructorB))
            ->patchJson("/api/v1/courses/{$courseId}", ['title' => 'Hijacked Title'])
            ->assertForbidden();

        // Owner updates successfully
        $this->withToken($this->jwtFor($instructorA))
            ->patchJson("/api/v1/courses/{$courseId}", ['title' => 'Desain Media Interaktif V2'])
            ->assertOk()
            ->assertJsonPath('data.title', 'Desain Media Interaktif V2');

        // Admin can delete any course
        $this->withToken($this->jwtFor($admin))
            ->deleteJson("/api/v1/courses/{$courseId}")
            ->assertNoContent();

        $this->getJson("/api/v1/courses/{$courseId}")
            ->assertNotFound()
            ->assertJsonPath('error.code', 'NOT_FOUND');
    }

    public function test_nested_modules_enforce_ownership_and_scoped_bindings(): void
    {
        $owner = User::factory()->instructor()->create();
        $otherInstructor = User::factory()->instructor()->create();
        $courseA = Course::factory()->published()->create(['instructor_id' => $owner->id]);
        $courseB = Course::factory()->published()->create(['instructor_id' => $owner->id]);

        // Other instructor cannot add module to courseA
        $this->withToken($this->jwtFor($otherInstructor))
            ->postJson("/api/v1/courses/{$courseA->id}/modules", [
                'title' => 'Unauthorized Module',
                'content_type' => 'article',
                'content_summary' => 'Should be blocked by ModulePolicy.',
                'order_index' => 1,
                'duration_minutes' => 25,
            ])->assertForbidden();

        // Owner creates module
        $created = $this->withToken($this->jwtFor($owner))
            ->postJson("/api/v1/courses/{$courseA->id}/modules", [
                'title' => 'Game Design Document',
                'content_type' => 'interactive',
                'content_summary' => 'Menyusun GDD untuk game edukasi.',
                'order_index' => 1,
                'duration_minutes' => 45,
                'is_preview' => true,
            ])->assertCreated();

        $moduleId = (int) $created->json('data.id');

        // Scoped route binding rejects mismatched courseB + courseA's module
        $this->withToken($this->jwtFor($owner))
            ->patchJson("/api/v1/courses/{$courseB->id}/modules/{$moduleId}", ['title' => 'Mismatch'])
            ->assertNotFound();

        $this->assertInstanceOf(Module::class, Module::query()->find($moduleId));
    }
}
