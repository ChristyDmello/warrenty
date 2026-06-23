<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ModulePermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $moduleSlug, string $ability = 'view'): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasModulePermission($moduleSlug, $ability)) {
            abort(403, 'You do not have permission to access this module.');
        }

        return $next($request);
    }
}
