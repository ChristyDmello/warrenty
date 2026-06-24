<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\DealerMiddleware;
use App\Http\Middleware\EmployeeMiddleware;
use App\Http\Middleware\ModulePermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'dealer' => DealerMiddleware::class,
            'employee' => EmployeeMiddleware::class,
            'module.permission' => ModulePermissionMiddleware::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request): string {
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }

            if ($request->is('dealer') || $request->is('dealer/*')) {
                return route('dealer.login');
            }

            if ($request->is('employee') || $request->is('employee/*')) {
                return route('employee.login');
            }

            return '/';
        });

        $middleware->redirectUsersTo(function (Request $request): string {
            $user = Auth::user();

            if (! $user) {
                return '/';
            }

            return match ((int) $user->group_id) {
                1 => route('admin.dashboard'),
                2 => route('employee.dashboard'),
                3 => route('dealer.dashboard'),
                default => '/',
            };
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
