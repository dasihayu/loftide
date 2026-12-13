<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyShortApiKey
{
    /**
     * Validate the incoming API key against SHORT_API_KEY using constant-time comparison.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $configuredKey = (string) config('services.short_api.key', '');

        if ($configuredKey === '') {
            return response()->json([
                'message' => 'Short API key is not configured on the server.',
            ], Response::HTTP_SERVICE_UNAVAILABLE);
        }

        $providedKey = (string) ($request->header('X-Loftide-Api-Key') ?: $request->bearerToken() ?: '');

        if ($providedKey === '' || ! hash_equals($configuredKey, $providedKey)) {
            return response()->json([
                'message' => 'Invalid or missing API key.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
