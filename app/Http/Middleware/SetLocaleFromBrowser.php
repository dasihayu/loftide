<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleFromBrowser
{
    /**
     * Set the locale from the browser's preferred languages.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $preferredLocale = $request->getPreferredLanguage(['id', 'en']) ?? 'id';

        app()->setLocale($preferredLocale);

        return $next($request);
    }
}
