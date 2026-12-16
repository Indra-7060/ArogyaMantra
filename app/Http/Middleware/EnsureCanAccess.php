<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Role-based module access: e.g. ->middleware('can.access:orders') */
class EnsureCanAccess
{
    public function handle(Request $request, Closure $next, string $module): Response
    {
        abort_unless($request->user()?->canAccess($module), 403, 'Your role does not have access to this section.');

        return $next($request);
    }
}
