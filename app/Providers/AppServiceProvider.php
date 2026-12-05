<?php

namespace App\Providers;

use App\View\Composers\SiteComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Catch lazy loading (N+1) and typos in attribute names while developing.
        Model::shouldBeStrict(! $this->app->isProduction());

        Password::defaults(fn () => Password::min(12));

        // A per-IP ceiling for the login form. A stricter per-account limit
        // lives in LoginController, where it can show a friendly message.
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(20)->by($request->ip()));

        // Shared data for every public page (menu, links, languages). Pages get it first,
        // because their sections render before the layout; the layout only fills in what is missing.
        View::composer(['landing', 'news.*', 'layouts.site'], SiteComposer::class);
    }
}
