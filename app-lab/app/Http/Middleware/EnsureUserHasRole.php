<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Batasi akses route berdasarkan role yang diberikan.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        abort_unless(
            $request->user()?->hasRole($roles) === true,
            Response::HTTP_FORBIDDEN,
            'Anda tidak memiliki akses ke halaman ini.',
        );

        return $next($request);
    }
}
