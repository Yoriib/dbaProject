<?php

use App\Support\DatabaseErrors;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Any write that breaks a rule in schema/dbaProject.sql is shown on the form that sent it,
        // so controllers never need a try/catch around a save or a delete.
        $exceptions->render(function (QueryException $e, Request $request) {
            if ($request->isMethod('GET') || $request->expectsJson()) {
                return null;
            }

            return back()->withInput()->with('error', app(DatabaseErrors::class)->message($e));
        });
    })->create();
