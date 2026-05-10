<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lightweight role gate for routes that only need a coarse role check.
 *
 * Fine-grained authorization still belongs in Policies (see docs/02 §9).
 * This middleware exists so route-table reading stays simple for an
 * absolute beginner, e.g. `->middleware('role:Admin,Accountant')`.
 *
 * Registered as alias `role` in bootstrap/app.php once Sanctum/install:api
 * has wired the API middleware stack.
 */
final class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$allowedRoles): Response
    {
        $user = $request->user();

        if ($user === null) {
            return ApiResponse::unauthenticated();
        }

        $userRoleSlug = $user->role?->slug ?? $user->role?->name ?? null;

        if ($userRoleSlug === null || ! in_array($userRoleSlug, $allowedRoles, true)) {
            return ApiResponse::forbidden();
        }

        return $next($request);
    }
}
