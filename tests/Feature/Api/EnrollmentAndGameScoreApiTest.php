<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\GameScore;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class EnrollmentAndGameScoreApiTest extends TestCase
{
    use RefreshDatabase;

    private function jwtFor(User $user): string
    {
        return app(JwtService::class)->issueToken($user)['access_token'];
    }

    public function test_enrollment_lifecycle_duplicate_conflict_and_anti_bola(): void
    {
        $studentA = User::factory()->student()->create();
        $studentB = User::factory()->student()->create();
        $publishedCourse = Course::factory()->published()->create();
        $draftCourse = Course::factory()->draft()->create();

        // Cannot enroll in draft course
        $this->withToken($this->jwtFor($studentA))
            ->postJson('/api/v1/enrollments', ['course_id' => $draftCourse->id])
            ->assertUnprocessable();

        // Enroll in published course
        $created = $this->withToken($this->jwtFor($studentA))
            ->postJson('/api/v1/enrollments', ['course_id' => $publishedCourse->id])
            ->assertCreated();

        $enrollmentId = (int) $created->json('data.id');

        // Duplicate enrollment returns 409 Conflict
        $this->withToken($this->jwtFor($studentA))
            ->postJson('/api/v1/enrollments', ['course_id' => $publishedCourse->id])
            ->assertConflict()
            ->assertJsonPath('error.code', 'CONFLICT');

        // Anti-BOLA: Student B cannot view, update, or delete Student A's enrollment
        $tokenB = $this->jwtFor($studentB);
        $this->withToken($tokenB)->getJson("/api/v1/enrollments/{$enrollmentId}")->assertForbidden();
        $this->withToken($tokenB)->patchJson("/api/v1/enrollments/{$enrollmentId}", ['progress_percent' => 90])->assertForbidden();
        $this->withToken($tokenB)->deleteJson("/api/v1/enrollments/{$enrollmentId}")->assertForbidden();

        // Student A updates progress to 100 -> auto-completes
        $this->withToken($this->jwtFor($studentA))
            ->patchJson("/api/v1/enrollments/{$enrollmentId}", ['progress_percent' => 100])
            ->assertOk()
            ->assertJsonPath('data.status', 'completed')
            ->assertJsonPath('data.progress_percent', 100);

        $this->assertNotNull(Enrollment::query()->find($enrollmentId)?->completed_at);
    }

    public function test_game_scores_validation_anti_bola_and_cached_leaderboard_without_pii(): void
    {
        $studentA = User::factory()->student()->create(['name' => 'Dinta Ayu', 'email' => 'dinta@private.test']);
        $studentB = User::factory()->student()->create(['name' => 'Raka Pratama', 'email' => 'raka@private.test']);
        $course = Course::factory()->published()->create();

        // Tampered score > max_score rejected
        $this->withToken($this->jwtFor($studentA))
            ->postJson('/api/v1/scores', [
                'course_id' => $course->id,
                'game_title' => 'Finding Treasure',
                'score' => 1500,
                'max_score' => 1000,
                'completion_seconds' => 120,
            ])->assertUnprocessable();

        // Valid score submitted
        $scoreRes = $this->withToken($this->jwtFor($studentA))
            ->postJson('/api/v1/scores', [
                'course_id' => $course->id,
                'game_title' => 'Finding Treasure',
                'score' => 900,
                'max_score' => 1000,
                'completion_seconds' => 150,
            ])->assertCreated();

        $scoreId = (int) $scoreRes->json('data.id');

        // Public leaderboard works and hides private emails
        $lb1 = $this->getJson("/api/v1/courses/{$course->id}/leaderboard")
            ->assertOk()
            ->assertJsonPath('data.0.rank', 1)
            ->assertJsonPath('data.0.player_name', 'Dinta Ayu')
            ->assertJsonPath('data.0.best_score', 900);

        $this->assertArrayNotHasKey('email', $lb1->json('data.0'));

        // Student B beats the score -> leaderboard cache must invalidate immediately
        $this->withToken($this->jwtFor($studentB))
            ->postJson('/api/v1/scores', [
                'course_id' => $course->id,
                'game_title' => 'Finding Treasure',
                'score' => 980,
                'max_score' => 1000,
                'completion_seconds' => 110,
            ])->assertCreated();

        $this->getJson("/api/v1/courses/{$course->id}/leaderboard")
            ->assertOk()
            ->assertJsonPath('data.0.player_name', 'Raka Pratama')
            ->assertJsonPath('data.0.best_score', 980);

        // Anti-BOLA: Student B cannot delete Student A's score
        $this->withToken($this->jwtFor($studentB))
            ->deleteJson("/api/v1/scores/{$scoreId}")
            ->assertForbidden();

        // Student A can delete own score
        $this->withToken($this->jwtFor($studentA))
            ->deleteJson("/api/v1/scores/{$scoreId}")
            ->assertNoContent();

        $this->assertNull(GameScore::query()->find($scoreId));
    }

    public function test_health_docs_openapi_and_demo_client_endpoints_work(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('data.status', 'ok');

        $this->get('/')->assertOk()->assertSee('EduLearn')->assertSee('/css/edulearn.css')->assertSee('/js/edulearn.js');
        $this->get('/edulearn')->assertOk()->assertSee('Katalog kursus');
        $this->get('/api/openapi.yaml')->assertOk();
        $this->get('/api/docs')->assertOk()->assertSee('SwaggerUIBundle');
        $this->get('/api-demo')->assertOk()->assertSee('EduLearn API Studio');
        $this->get('/awal')->assertOk()->assertSee('Aplikasi Web Pertama');
        $this->assertFileExists(public_path('images/edulearn-hero.jpg'));
    }
}
