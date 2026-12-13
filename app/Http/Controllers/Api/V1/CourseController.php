<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreCourseRequest;
use App\Http\Requests\Api\V1\UpdateCourseRequest;
use App\Http\Resources\Api\V1\CourseResource;
use App\Models\Course;
use App\Models\User;
use App\Services\CourseService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class CourseController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $courses = $this->courseService->listCourses($request->query(), $request->user());

        return ApiResponse::paginated(
            paginator: $courses,
            items: CourseResource::collection($courses->items()),
            message: 'Courses retrieved successfully.',
        );
    }

    public function show(Request $request, Course $course): JsonResponse
    {
        if (! Gate::forUser($request->user())->allows('view', $course)) {
            return ApiResponse::error(
                code: 'FORBIDDEN',
                message: 'You do not have permission to view this course.',
                status: 403,
            );
        }

        $course->load(['instructor:id,name', 'modules'])->loadCount('modules');

        return ApiResponse::success(
            data: new CourseResource($course),
            message: 'Course detail retrieved successfully.',
        );
    }

    public function store(StoreCourseRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        Gate::forUser($user)->authorize('create', Course::class);

        $course = $this->courseService->createCourse($user, $request->validated());

        return ApiResponse::success(
            data: new CourseResource($course),
            message: 'Course created successfully.',
            status: 201,
        );
    }

    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        Gate::forUser($user)->authorize('update', $course);

        $updated = $this->courseService->updateCourse($course, $request->validated());

        return ApiResponse::success(
            data: new CourseResource($updated),
            message: 'Course updated successfully.',
        );
    }

    public function destroy(Request $request, Course $course): Response
    {
        /** @var User $user */
        $user = $request->user();
        Gate::forUser($user)->authorize('delete', $course);

        $course->delete();
        CourseService::invalidateLeaderboardCache($course->id);

        return response()->noContent();
    }

    public function leaderboard(Request $request, Course $course): JsonResponse
    {
        if (! Gate::forUser($request->user())->allows('view', $course)) {
            return ApiResponse::error(
                code: 'FORBIDDEN',
                message: 'Leaderboard is only available for accessible courses.',
                status: 403,
            );
        }

        $limit = (int) $request->query('limit', 10);
        $entries = $this->courseService->getLeaderboard($course, $limit);

        return ApiResponse::success(
            data: $entries,
            message: 'Course game leaderboard retrieved successfully.',
            meta: [
                'course_id' => $course->id,
                'course_code' => $course->code,
                'total_entries' => count($entries),
            ],
        );
    }
}
