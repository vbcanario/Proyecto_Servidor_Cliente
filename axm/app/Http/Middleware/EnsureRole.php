<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Control de acceso por rol:  ->middleware('role:empleado,administrador')
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Inicia sesión para continuar.');
        }
        if (! $user->hasRole(...$roles)) {
            abort(403, 'Tu rol (' . $user->role . ') no tiene permiso para esta acción.');
        }
        return $next($request);
    }
}
