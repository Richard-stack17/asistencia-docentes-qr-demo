<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $usuarios = Usuario::with('rol')->orderBy('id_usuario')->paginate($perPage)->withQueryString();
        return view('usuarios.index', compact('usuarios'));
    }

    public function show($id)
    {
        $usuario = Usuario::with('rol')->findOrFail($id);
        return view('usuarios.show', compact('usuario'));
    }

    public function create()
    {
        $roles = Rol::orderBy('id_rol')->get();
        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:120',
            'correo' => 'required|email|unique:usuarios,correo',
            'password' => 'required|min:6',
            'id_rol' => 'required|integer|exists:roles,id_rol',
        ]);

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'contrasenia_hash' => Hash::make($request->password),
            'id_rol' => $request->id_rol,
            'activo' => true,
            'fecha_registro' => now(),
        ]);

        Auditoria::create([
            'id_usuario' => session('usuario_id'),
            'tabla_afectada' => 'usuarios',
            'registro_id' => $usuario->id_usuario,
            'accion' => 'CREAR',
            'cambios' => [
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
                'id_rol' => $usuario->id_rol,
                'activo' => $usuario->activo,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente');
    }

    public function edit($id)
    {
        $usuario = Usuario::findOrFail($id);
        $roles = Rol::orderBy('id_rol')->get();
        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:120',
            'correo' => 'required|email|unique:usuarios,correo,' . $id . ',id_usuario',
            'id_rol' => 'required|integer|exists:roles,id_rol',
            'activo' => 'required|boolean',
        ]);

        $usuario->update([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'id_rol' => $request->id_rol,
            'activo' => $request->boolean('activo'),
        ]);

        Auditoria::create([
            'id_usuario' => session('usuario_id'),
            'tabla_afectada' => 'usuarios',
            'registro_id' => $usuario->id_usuario,
            'accion' => 'ACTUALIZAR',
            'cambios' => [
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
                'id_rol' => $usuario->id_rol,
                'activo' => $usuario->activo,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
    }

    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        Auditoria::create([
            'id_usuario' => session('usuario_id'),
            'tabla_afectada' => 'usuarios',
            'registro_id' => $usuario->id_usuario,
            'accion' => 'ELIMINAR',
            'cambios' => [
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
                'id_rol' => $usuario->id_rol,
                'activo' => $usuario->activo,
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente');
    }
}
