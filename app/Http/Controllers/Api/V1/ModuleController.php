<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreModuleRequest;
use App\Http\Requests\Api\V1\UpdateModuleRequest;
use App\Http\Resources\Api\V1\ModuleResource;
use App\Models\Course;
use App\Models\Module;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class ModuleController extends Controller
{
    public function index(Request $request, Course $course): JsonResponse
    {
        if (! Gate::forUser($request->user())->allows('view', $course)) {
            return ApiResponse::error(
                code: 'FORBIDDEN',
                message: 'You do not have permission to view modules for this course.',
                status: 403,
            );
        }

        $modules = $course->modules()->get();

        return ApiResponse::success(
            data: ModuleResource::collection($modules),
            message: 'Course modules retrieved successfully.',
        );
    }

    public function store(StoreModuleRequest $request, Course $course): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        Gate::forUser($user)->authorize('create', [Module::class, $course]);

        $module = $course->modules()->create($request->validated());

        return ApiResponse::success(
            data: new ModuleResource($module),
            message: 'Module added successfully.',
            status: 201,
        );
    }

    public function update(UpdateModuleRequest $request, Course $course, Module $module): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $module->setRelation('course', $course);
        Gate::forUser($user)->authorize('update', $module);

        $module->update($request->validated());

        return ApiResponse::success(
            data: new ModuleResource($module->fresh()),
            message: 'Module updated successfully.',
        );
    }

    public function destroy(Request $request, Course $course, Module $module): Response
    {
        /** @var User $user */
        $user = $request->user();
        $module->setRelation('course', $course);
        Gate::forUser($user)->authorize('delete', $module);

        $module->delete();

        return response()->noContent();
    }
}
