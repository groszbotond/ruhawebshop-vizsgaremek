<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->is_admin) {
            abort(Response::HTTP_FORBIDDEN, 'Nincs jogosultságod ehhez a művelethez.');
        }

        return $next($request);
    }
}