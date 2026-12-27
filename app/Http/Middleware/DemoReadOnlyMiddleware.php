<?php

namespace App\Http\Middleware;

use App\Models\Docente;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoReadOnlyMiddleware
{
    private const READ_ONLY_MESSAGE = 'Modo Demo (Solo Lectura): los cambios están deshabilitados por seguridad';

    private const WRITE_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    private const ALLOWED_ROUTE_NAMES = [
        'login',
        'login.post',
        'demo.login',
        'logout',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (!config('app.demo_mode')) {
            return $next($request);
        }

        if (!in_array(strtoupper($request->method()), self::WRITE_METHODS, true)) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();
        if ($routeName && in_array($routeName, self::ALLOWED_ROUTE_NAMES, true)) {
            return $next($request);
        }

        if ($request->is('login', 'logout', 'demo-login/*')) {
            return $next($request);
        }

        if ($routeName === 'asistencia.registrar' || $request->is('asistencia/registrar')) {
            return $this->handleQrDemoScan($request);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => self::READ_ONLY_MESSAGE,
                'demo_mode' => true,
            ], 403);
        }

        return redirect()
            ->back(fallback: route('home'))
            ->with('demo_warning', self::READ_ONLY_MESSAGE);
    }

    private function handleQrDemoScan(Request $request): Response
    {
        $codigo = trim((string) $request->input('codigo_qr', ''));

        $docente = null;
        if ($codigo !== '') {
            try {
                $docente = Docente::where('codigo_qr', $codigo)->first()
                    ?? Docente::where('codigo_qr', 'ILIKE', "%{$codigo}%")->first();
            } catch (\Throwable) {
                $docente = null;
            }
        }

        $message = $docente
            ? "Modo Demo (Solo Lectura): escaneo validado para {$docente->nombre_completo}, escritura deshabilitada por seguridad"
            : 'Modo Demo (Solo Lectura): escaneo validado, escritura deshabilitada por seguridad';

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => $message,
                'demo_mode' => true,
                'validated' => true,
                'docente' => $docente?->nombre_completo,
            ], 200);
        }

        return redirect()
            ->route('asistencia.escanear')
            ->with('demo_warning', $message);
    }
}
