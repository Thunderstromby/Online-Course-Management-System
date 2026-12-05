<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Structural route guard for the UI prototype.
 *
 * This is NOT authorization. Real authentication, role checks and ownership
 * enforcement are implemented on the server in the feature milestones. The
 * guard records the intended role boundary so prototype navigation cannot
 * silently drift; when no prototype role has been set it allows UI review.
 */
final class PrototypeRoleGuard
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $prototypeRole = $request->session()->get('prototype_role');

        if ($prototypeRole !== null && $prototypeRole !== $role) {
            abort(Response::HTTP_FORBIDDEN, 'Prototype role guard: wrong role.');
        }

        $request->attributes->set('prototype_required_role', $role);

        return $next($request);
    }
}
