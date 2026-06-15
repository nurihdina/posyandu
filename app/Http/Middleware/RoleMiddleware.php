<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
   public function handle(Request $request, Closure $next, $role)
{
    if (!auth::check()) {
        return redirect('/login');
    }
    // 🔥 Pisahkan role (dan hapus spasi)
    $roles = array_map('trim', explode('|', $role));

    if (!in_array(auth::user()->role, $roles)) {
        abort(403);
    }

    return $next($request);
}
}