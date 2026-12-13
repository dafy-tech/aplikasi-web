<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreEnrollmentRequest;
use App\Http\Requests\Api\V1\UpdateEnrollmentRequest;
use App\Http\Resources\Api\V1\EnrollmentResource;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\EnrollmentService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class EnrollmentController extends Controller
{
    public function __construct(
        private readonly EnrollmentService $enrollmentService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $enrollments = $this->enrollmentService->listEnrollments($user, $request->query());

        return ApiResponse::paginated(
            paginator: $enrollments,
            items: EnrollmentResource::collection($enrollments->items()),
            message: 'Enrollments retrieved successfully.',
        );
    }

    public function store(StoreEnrollmentRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $course = Course::query()->findOrFail((int) $request->validated('course_id'));

        $enrollment = $this->enrollmentService->enroll($user, $course);

        return ApiResponse::success(
            data: new EnrollmentResource($enrollment),
            message: 'Enrolled in course successfully.',
            status: 201,
        );
    }

    public function show(Request $request, Enrollment $enrollment): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        Gate::forUser($user)->authorize('view', $enrollment);

        $enrollment->load(['course.instructor:id,name', 'user:id,name']);

        return ApiResponse::success(
            data: new EnrollmentResource($enrollment),
            message: 'Enrollment detail retrieved successfully.',
        );
    }

    public function update(UpdateEnrollmentRequest $request, Enrollment $enrollment): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        Gate::forUser($user)->authorize('update', $enrollment);

        $updated = $this->enrollmentService->updateProgress($enrollment, $request->validated());

        return ApiResponse::success(
            data: new EnrollmentResource($updated),
            message: 'Enrollment progress updated successfully.',
        );
    }

    public function destroy(Request $request, Enrollment $enrollment): Response
    {
        /** @var User $user */
        $user = $request->user();
        Gate::forUser($user)->authorize('delete', $enrollment);

        $enrollment->delete();

        return response()->noContent();
    }
}
