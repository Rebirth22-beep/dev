<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Force every API request to be treated as a JSON request so Laravel
 * skips the redirect-to-login behavior on auth failures and instead
 * returns the standard JSON error envelope.
 *
 * Registered on the `api` route group in bootstrap/app.php.
 */
final class ForceJsonResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}
