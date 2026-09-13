<?php

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath;
use Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'localize' => LaravelLocalizationRoutes::class,
            'localizationRedirect' => LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect' => LocaleSessionRedirect::class,
            'localeCookieRedirect' => LocaleCookieRedirect::class,
            'localeViewPath' => LaravelLocalizationViewPath::class,
            'setLocale' => \App\Http\Middleware\SetAppLocale::class,
        ]);

        $middleware->redirectTo(
            guests: function (Request $request) {
                if ($request->is('en') || $request->is('en/*')) {
                    return route('login.en');
                }
                if ($request->is('ar') || $request->is('ar/*')) {
                    return route('login.ar');
                }
                return route('login');
            },
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Custom branded error page rendering only in production mode (APP_ENV=production)
        // In local/testing/debug mode, allows Laravel's detailed developer debugger and stack traces to render
        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e, Request $request) {
            if (app()->isProduction() && !$request->expectsJson() && !$request->is('api/*')) {
                return response()->view('errors.404', ['exception' => $e], 404);
            }
            return null;
        });

        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, Request $request) {
            if (app()->isProduction() && !$request->expectsJson() && !$request->is('api/*')) {
                return response()->view('errors.404', ['exception' => $e], 404);
            }
            return null;
        });

        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, Request $request) {
            if (app()->isProduction() && !$request->expectsJson() && !$request->is('api/*')) {
                return response()->view('errors.419', ['exception' => $e], 419);
            }
            return null;
        });

        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e, Request $request) {
            if (app()->isProduction() && !$request->expectsJson() && !$request->is('api/*')) {
                $status = $e->getStatusCode();
                if (view()->exists("errors.{$status}")) {
                    return response()->view("errors.{$status}", ['exception' => $e], $status);
                }
            }
            return null;
        });

        $exceptions->render(function (\Throwable $e, Request $request) {
            if (app()->isProduction() && !$request->expectsJson() && !$request->is('api/*')) {
                return response()->view('errors.500', ['exception' => $e], 500);
            }
            return null;
        });
    })->create();
