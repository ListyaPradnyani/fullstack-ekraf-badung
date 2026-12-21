<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user && $user->isAdmin(), 403, 'Halaman ini khusus admin.');

        // Jika read-only admin mencoba melakukan write method (POST, PUT, PATCH, DELETE)
        // kecuali route logout atau update profil sendiri jika diperlukan
        if ($user->isReadOnlyAdmin() && !in_array($request->method(), ['GET', 'HEAD'], true)) {
            // Izinkan jika route terkait logout atau update profil akun sendiri
            $routeName = $request->route()?->getName();
            $isProfileOrLogout = $routeName && (str_contains($routeName, 'profile') || str_contains($routeName, 'logout') || str_contains($routeName, 'password'));
            
            if (!$isProfileOrLogout) {
                abort(403, 'Akses terbatas: akun Admin hanya memiliki hak lihat (read-only).');
            }
        }

        return $next($request);
    }
}
