<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\GameScore;
use App\Models\Module;
use App\Policies\CoursePolicy;
use App\Policies\EnrollmentPolicy;
use App\Policies\GameScorePolicy;
use App\Policies\ModulePolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(Module::class, ModulePolicy::class);
        Gate::policy(Enrollment::class, EnrollmentPolicy::class);
        Gate::policy(GameScore::class, GameScorePolicy::class);

        RateLimiter::for('api', static function (Request $request): Limit {
            $key = $request->user()
                ? 'user:'.$request->user()->id
                : 'ip:'.$request->ip();

            return Limit::perMinute(60)->by($key);
        });

        RateLimiter::for('api-auth', static function (Request $request): Limit {
            $email = strtolower(trim((string) $request->input('email', '')));
            $key = 'auth:'.$request->ip().'|'.$email;

            return Limit::perMinute(10)->by($key);
        });
    }
}
