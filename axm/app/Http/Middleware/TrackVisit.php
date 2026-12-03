<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Usa VARIABLES GLOBALES de PHP ($_SERVER, $_GET) para guardar en la sesión
 * el historial de páginas visitadas y un contador de visitas.
 */
class TrackVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && ! $request->expectsJson() && ! $request->ajax()) {
            $uri = $_SERVER['REQUEST_URI'] ?? '/';
            $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'desconocido';
            $hasFilters = count($_GET) > 0;

            $recent = $request->session()->get('recent_pages', []);
            array_unshift($recent, ['uri' => $uri, 'filtered' => $hasFilters, 'time' => date('H:i:s')]);
            $recent = array_slice($recent, 0, 5);

            $request->session()->put('recent_pages', $recent);
            $request->session()->put('visits', $request->session()->get('visits', 0) + 1);
            $request->session()->put('agent', substr($agent, 0, 80));
        }

        return $next($request);
    }
}
