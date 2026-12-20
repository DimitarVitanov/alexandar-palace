<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Rejects public form submissions whose hidden honeypot field ("website") was filled in.
 * Real visitors never see the field, so any value means an automated submission.
 */
class RejectHoneypot
{
    public const FIELD = 'website';

    public function handle(Request $request, Closure $next): Response
    {
        if (filled($request->input(self::FIELD))) {
            throw ValidationException::withMessages([
                self::FIELD => 'Your submission could not be processed.',
            ]);
        }

        // Never let the honeypot value reach validation/mass assignment.
        $request->request->remove(self::FIELD);

        return $next($request);
    }
}
