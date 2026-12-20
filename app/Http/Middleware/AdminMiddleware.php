<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * "Is staff": lets any user with an admin role (admin, manager, receptionist, specific user)
 * into the /admin area. What they may see and do there is checked per route with
 * `can:<permission>` middleware (routes/admin.php, config/permissions.php).
 *
 * The class keeps its historical name so existing references keep working.
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isStaff()) {
            return redirect('/')->with('error', 'You do not have access to this area.');
        }

        return $next($request);
    }
}
