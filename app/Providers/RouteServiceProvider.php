<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Route model bindings for custom primary keys
        Route::bind('admin', function ($value) {
            return \App\Models\SystemAdmin::where('admin_id', $value)->firstOrFail();
        });

        Route::bind('student', function ($value) {
            return \App\Models\Student::where('studentID', $value)->firstOrFail();
        });

        Route::bind('teacher', function ($value) {
            return \App\Models\Teacher::where('teacher_id', $value)->firstOrFail();
        });

        Route::bind('quiz', function ($value) {
            return \App\Models\Quiz::where('quiz_id', $value)->firstOrFail();
        });

        Route::bind('question', function ($value) {
            return \App\Models\Question::where('question_id', $value)->firstOrFail();
        });

        Route::bind('submission', function ($value) {
            return \App\Models\Submission::where('submission_id', $value)->firstOrFail();
        });

        Route::bind('answer', function ($value) {
            return \App\Models\Answer::where('answer_id', $value)->firstOrFail();
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
