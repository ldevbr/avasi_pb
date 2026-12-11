<?php

use App\Http\Middleware\ApplySystemSettings;
use App\Http\Middleware\TrustProxies;
use App\Support\PlatformHosts;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\TrustProxies as LaravelTrustProxies;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->replace(LaravelTrustProxies::class, TrustProxies::class);
        $middleware->redirectGuestsTo(fn () => route('filament.painel.auth.login'));
        $middleware->web(append: [
            ApplySystemSettings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        /*
         * Customer site hosts get generic error pages that reveal nothing
         * (no exception, route or platform details). The panel host keeps
         * the default rendering; in debug mode real errors stay visible.
         */
        $exceptions->respond(function (Response $response, Throwable $exception, Request $request): Response {
            $status = $response->getStatusCode();

            if ($status < 400 || $request->expectsJson() || PlatformHosts::isPanelHost($request->getHost())) {
                return $response;
            }

            if (config('app.debug') && ! $exception instanceof HttpExceptionInterface) {
                return $response;
            }

            $reason = match (true) {
                $status === 401 => 'unauthorized',
                $status === 403 => 'forbidden',
                $status === 404 => 'not_found',
                $status >= 500 => 'server_error',
                default => 'generic',
            };

            return response()->view('delivery.error', ['status' => $status, 'reason' => $reason], $status);
        });
    })->create();
