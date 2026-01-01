<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
{
    $user = Auth::user();

    if (!$user) {
        return redirect('/')->with('error', 'Silakan login terlebih dahulu');
    }

    // cek berdasarkan role
    if (!in_array($user->role, $roles)) {
        return redirect('/dashboard')->with('error', 'Akses ditolak');
    }

    return $next($request);
}

}
