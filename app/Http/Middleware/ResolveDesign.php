<?php

namespace App\Http\Middleware;

use App\Support\Design;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the public design for this request (see App\Support\Design). In preview
 * mode ?design=<key> is remembered in a cookie so the choice sticks while browsing.
 */
class ResolveDesign
{
    public function handle(Request $request, Closure $next): Response
    {
        $design = Design::resolve($request);
        app()->instance('design.current', $design);

        if (Design::preview() && Design::exists($request->query('design'))) {
            Cookie::queue(Cookie::make(Design::COOKIE, $design, 60 * 24 * 30));
        }

        return $next($request);
    }
}
