<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!session()->has('nombre_rol')) {
            return redirect()->route('login');
        }

        $rolUsuario = strtolower(session('nombre_rol'));

        foreach ($roles as $r) {
            if ($rolUsuario === strtolower(trim($r))) {
                return $next($request);
            }
        }

        abort(403, 'No tienes permiso');
    }
}
