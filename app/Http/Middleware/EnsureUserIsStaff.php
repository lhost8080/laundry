<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStaff
{
    /**
     * Allow only back-office staff roles into the admin panel. An optional
     * role list restricts access further (e.g. 'staff:super_admin').
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isStaff()) {
            abort(403, 'You do not have access to the X-Laundry admin panel.');
        }

        if (! empty($roles) && ! $user->hasRole(...$roles) && ! $user->isSuperAdmin()) {
            abort(403, 'You do not have permission for this section.');
        }

        return $next($request);
    }
}
