<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!$request->user()->isRoot()) {
                abort(403, 'No autorizado');
            }
            return $next($request);
        });
    }

    public function usuarios()
    {
        $usuarios = User::latest()->paginate(20);
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function editarUsuario(User $usuario)
    {
        return view('admin.usuarios.edit', compact('usuario'));
    }

    public function actualizarUsuario(Request $request, User $usuario)
    {
        if ($usuario->rol === 'root') {
            return back()->with('error', 'No se puede modificar un usuario root');
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'rol' => 'required|in:admin,usuario',
            'activo' => 'boolean',
        ]);

        $usuario->update([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'rol' => $request->rol,
            'activo' => $request->boolean('activo'),
        ]);

        // Actualizar permisos
        $usuario->permiso_ingredientes = $request->boolean('permiso_ingredientes');
        $usuario->permiso_recetas = $request->boolean('permiso_recetas');
        $usuario->permiso_presupuestos = $request->boolean('permiso_presupuestos');
        $usuario->permiso_ventas = $request->boolean('permiso_ventas');
        $usuario->permiso_reportes = $request->boolean('permiso_reportes');
        $usuario->save();

        return redirect()->route('admin.usuarios')
            ->with('success', 'Usuario actualizado correctamente');
    }

    public function toggleEstado(User $usuario)
    {
        if ($usuario->rol === 'root') {
            return back()->with('error', 'No se puede modificar un usuario root');
        }

        $usuario->update(['activo' => !$usuario->activo]);

        return back()->with('success', 'Estado del usuario actualizado');
    }

    public function eliminarUsuario(User $usuario)
    {
        if ($usuario->rol === 'root') {
            return back()->with('error', 'No se puede eliminar un usuario root');
        }

        // No permitir que el usuario se elimine a sí mismo
        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminarte a ti mismo');
        }

        $nombre = $usuario->nombre;
        $usuario->delete();

        return redirect()->route('admin.usuarios')
            ->with('success', "Usuario '{$nombre}' eliminado correctamente");
    }
}
