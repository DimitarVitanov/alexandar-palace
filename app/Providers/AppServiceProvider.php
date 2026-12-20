<?php

namespace App\Providers;

use App\Mail\Concerns\SendQueuedMailableDeletingWhenMissing;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Mail\SendQueuedMailable;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Honour `public $deleteWhenMissingModels = true` declared on mailables (see the job class).
        $this->app->bind(SendQueuedMailable::class, function ($app, array $parameters) {
            $mailable = $parameters['mailable'];

            return ($mailable->deleteWhenMissingModels ?? false) === true
                ? new SendQueuedMailableDeletingWhenMissing($mailable)
                : new SendQueuedMailable($mailable);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Public form submissions (bookings, inquiries, newsletter): per IP and per form.
        RateLimiter::for('public-forms', function (Request $request) {
            $key = $request->ip() . '|' . ($request->route()?->getName() ?? $request->path());

            return [
                Limit::perMinute(10)->by('minute:' . $key),
                Limit::perHour(60)->by('hour:' . $key),
            ];
        });
    }
}
