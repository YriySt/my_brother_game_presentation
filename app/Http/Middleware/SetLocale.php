<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the {locale} URL prefix (/en, /ru) to the request.
 * The route pattern already guarantees it is one of the configured locales.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');

        app()->setLocale($locale);

        // route('landing') can now be called without passing the locale every time.
        URL::defaults(['locale' => $locale]);

        // Controllers don't need to accept the locale as an argument.
        $request->route()->forgetParameter('locale');

        return $next($request);
    }
}
