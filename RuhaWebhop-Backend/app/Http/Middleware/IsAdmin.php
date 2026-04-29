<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user || !str_ends_with($user->email, '@admin.hu')) {
            abort(403, 'Nincs admin hozzáférésed.');
        }

        return $next($request);
    }
}
