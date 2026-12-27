<?php

namespace App\Http\Controllers;

use App\Models\LogSesion;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthWebController extends Controller
{
    public function showLogin()
    {
        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'password' => 'required|string',
        ]);

        $usuario = Usuario::with('rol')
            ->where('nombre', $request->nombre)
            ->whereRaw('activo IS TRUE')
            ->first();

        if (!$usuario || !Hash::check($request->password, $usuario->contrasenia_hash)) {
            return back()->withInput($request->only('nombre'))->withErrors([
                'nombre' => 'Credenciales incorrectas o usuario inactivo',
            ]);
        }

        return $this->establishSessionAndRedirect($request, $usuario);
    }

    public function demoLogin(Request $request, string $role)
    {
        if (!config('app.demo_mode')) {
            abort(404);
        }

        $allowedRoles = ['director', 'auxiliar'];
        $targetRole = strtolower(trim($role));

        if (!in_array($targetRole, $allowedRoles, true)) {
            abort(404);
        }

        $usuario = Usuario::with('rol')
            ->whereRaw('activo IS TRUE')
            ->whereHas('rol', function ($query) use ($targetRole) {
                $query->whereRaw('LOWER(nombre_rol) = ?', [$targetRole]);
            })
            ->orderBy('id_usuario')
            ->first();

        if (!$usuario) {
            return redirect()->route('login')->withErrors([
                'nombre' => 'No hay un usuario demo configurado para el rol seleccionado.',
            ]);
        }

        return $this->establishSessionAndRedirect($request, $usuario, true);
    }

    public function logout(Request $request)
    {
        if (!config('app.demo_mode') && session()->has('token_sesion')) {
            LogSesion::where('token', session('token_sesion'))
                ->where('estado', 'ACTIVO')
                ->update([
                    'fecha_fin' => now(),
                    'hora_salida' => now()->format('H:i:s'),
                    'estado' => 'CERRADO',
                ]);
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function establishSessionAndRedirect(Request $request, Usuario $usuario, bool $isQuickDemo = false)
    {
        $request->session()->regenerate();
        $token = Str::uuid()->toString();

        // Skip DB writes (session log and ult_acceso) when APP_DEMO_MODE=true.
        if (!config('app.demo_mode')) {
            LogSesion::create([
                'id_usuario' => $usuario->id_usuario,
                'fecha_ingreso' => now(),
                'hora_ingreso' => now()->format('H:i:s'),
                'estado' => 'ACTIVO',
                'direccion_ip' => $request->ip(),
                'dispositivo' => $request->userAgent(),
                'token' => $token,
            ]);

            $usuario->update([
                'ult_acceso' => now(),
            ]);
        }

        session([
            'usuario_id' => $usuario->id_usuario,
            'id_rol' => $usuario->id_rol,
            'nombre_usuario' => $usuario->nombre,
            'nombre_rol' => $usuario->rol->nombre_rol,
            'token_sesion' => $token,
            'is_demo_session' => $isQuickDemo || (bool) config('app.demo_mode'),
        ]);

        $rol = strtolower($usuario->rol->nombre_rol);

        if ($rol === 'estacion_escaneo') {
            return redirect()->route('asistencia.escanear');
        }

        if ($rol === 'auxiliar' && $isQuickDemo) {
            return redirect()->route('asistencia.escanear');
        }

        if (in_array($rol, ['administrador', 'director'], true)) {
            return redirect()->route('dashboard.tesis');
        }

        if (in_array($rol, ['auxiliar', 'docente'], true)) {
            return redirect()->route('asistencias.personal');
        }

        return redirect()->route('home');
    }
}
