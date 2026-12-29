<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['locale' => SetLocale::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Page de contact restée ouverte trop longtemps : on garde le texte au lieu d'une page d'erreur.
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419 || ! $request->routeIs('*.contact.send')) {
                return null;
            }
            app()->setLocale($request->routeIs('en.*') ? 'en' : 'fr');

            return redirect()->to(route(app()->getLocale().'.contact').'#formulaire')
                ->withInput($request->only(['name', 'email', 'phone', 'subject', 'message']))
                ->with('failed', __('site.form.expired'));
        });
    })->create();
