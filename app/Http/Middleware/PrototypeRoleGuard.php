<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Structural route guard for the UI prototype.
 *
 * Protected prototype routes remain unavailable until real authentication,
 * eligibility, role and ownership checks are implemented and approved.
 */
final class PrototypeRoleGuard
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        abort(Response::HTTP_FORBIDDEN);
    }
}
