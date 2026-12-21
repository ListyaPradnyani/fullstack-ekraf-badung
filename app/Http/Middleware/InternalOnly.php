<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InternalOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user && $user->isAdmin(), 403, 'Halaman kalender agenda hanya untuk Support Admin.');

        if ($user->isReadOnlyAdmin() && !in_array($request->method(), ['GET', 'HEAD'], true)) {
            abort(403, 'Akses terbatas: akun Admin hanya memiliki hak lihat (read-only) pada kalender agenda.');
        }

        return $next($request);
    }
}
