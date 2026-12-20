<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\ResolveDesign;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // SetLocale must run after StartSession (so the session locale is available)
        // and before HandleInertiaRequests (so the shared locale prop is correct).
        $middleware->web(append: [
            SetLocale::class,
            ResolveDesign::class,
            HandleInertiaRequests::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        // Admin permission denied (`can:` middleware / abort(403)): show a friendly Inertia page inside
        // the admin layout instead of Inertia's raw error modal; fetch()/JSON callers get JSON.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            if ($response->getStatusCode() !== 403 || ! $request->is('admin', 'admin/*') || ! $request->user()?->isStaff()) {
                return $response;
            }

            $message = $e->getMessage();
            $message = ($message === '' || $message === 'This action is unauthorized.') ? null : $message;

            if ($request->expectsJson() && ! $request->header('X-Inertia')) {
                return response()->json(['message' => $message ?? 'You do not have permission to do this.'], 403);
            }

            return Inertia::render('Admin/Forbidden', [
                'message' => $message,
                'home' => $request->user()->adminHomeUrl(),
            ])->toResponse($request)->setStatusCode(403);
        });
    })->create();
