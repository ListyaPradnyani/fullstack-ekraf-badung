<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InternalOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->canManageAgenda(), 403, 'Halaman kalender agenda hanya untuk sekretaris, tim, dan admin.');

        return $next($request);
    }
}
