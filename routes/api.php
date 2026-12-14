<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\EnrollmentController;
use App\Http\Controllers\Api\V1\GameScoreController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\ModuleController;
use Illuminate\Support\Facades\Route;

Route::get('/openapi.yaml', function () {
    $path = base_path('docs/openapi.yaml');
    abort_unless(file_exists($path), 404, 'OpenAPI specification not found.');

    return response()->file($path, [
        'Content-Type' => 'application/yaml; charset=UTF-8',
        'Cache-Control' => 'no-cache, must-revalidate',
    ]);
})->name('api.openapi');

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/health', HealthController::class)->name('health');

    Route::prefix('auth')->name('auth.')->group(function (): void {
        Route::middleware('throttle:api-auth')->group(function (): void {
            Route::post('/register', [AuthController::class, 'register'])->name('register');
            Route::post('/login', [AuthController::class, 'login'])->name('login');
        });

        Route::middleware(['throttle:api', 'jwt.auth'])->group(function (): void {
            Route::get('/me', [AuthController::class, 'me'])->name('me');
            Route::post('/refresh', [AuthController::class, 'refresh'])->name('refresh');
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        });
    });

    Route::middleware('throttle:api')->group(function (): void {
        Route::middleware('jwt.optional')->group(function (): void {
            Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
            Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
            Route::get('/courses/{course}/modules', [ModuleController::class, 'index'])->name('courses.modules.index');
            Route::get('/courses/{course}/leaderboard', [CourseController::class, 'leaderboard'])->name('courses.leaderboard');
        });

        Route::middleware('jwt.auth')->group(function (): void {
            Route::middleware('role:admin,instructor')->group(function (): void {
                Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
                Route::match(['put', 'patch'], '/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
                Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

                Route::post('/courses/{course}/modules', [ModuleController::class, 'store'])->name('courses.modules.store');
                Route::scopeBindings()->group(function (): void {
                    Route::match(['put', 'patch'], '/courses/{course}/modules/{module}', [ModuleController::class, 'update'])->name('courses.modules.update');
                    Route::delete('/courses/{course}/modules/{module}', [ModuleController::class, 'destroy'])->name('courses.modules.destroy');
                });
            });

            Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
            Route::post('/enrollments', [EnrollmentController::class, 'store'])->middleware('role:student,admin')->name('enrollments.store');
            Route::get('/enrollments/{enrollment}', [EnrollmentController::class, 'show'])->name('enrollments.show');
            Route::match(['put', 'patch'], '/enrollments/{enrollment}', [EnrollmentController::class, 'update'])->name('enrollments.update');
            Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

            Route::get('/scores', [GameScoreController::class, 'index'])->name('scores.index');
            Route::post('/scores', [GameScoreController::class, 'store'])->name('scores.store');
            Route::delete('/scores/{score}', [GameScoreController::class, 'destroy'])->name('scores.destroy');
        });
    });
});
