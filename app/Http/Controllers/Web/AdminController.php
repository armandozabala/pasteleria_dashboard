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
        })->except('desimpersonar');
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

    public function negocios()
    {
        $negocios = User::whereIn('rol', ['admin', 'usuario'])
            ->withCount(['recetas', 'ventas', 'clientes'])
            ->orderByDesc('activo')
            ->orderByDesc('ultimo_acceso')
            ->get();

        return view('admin.negocios.index', compact('negocios'));
    }

    public function updateNegocio(Request $request, User $usuario)
    {
        if ($usuario->rol === 'root') {
            return back()->with('error', 'No se puede modificar un usuario root');
        }

        $validated = $request->validate([
            'empresa_nombre'    => 'nullable|string|max:255',
            'nombre'            => 'required|string|max:255',
            'email'             => 'required|email|max:255|unique:users,email,' . $usuario->id,
            'empresa_telefono'  => 'nullable|string|max:50',
            'empresa_direccion' => 'nullable|string|max:255',
            'activo'            => 'nullable|boolean',
        ]);

        $usuario->update([
            'empresa_nombre'    => $validated['empresa_nombre'] ?? null,
            'nombre'            => $validated['nombre'],
            'email'             => $validated['email'],
            'empresa_telefono'  => $validated['empresa_telefono'] ?? null,
            'empresa_direccion' => $validated['empresa_direccion'] ?? null,
            'activo'            => $request->boolean('activo'),
        ]);

        $etiqueta = $usuario->empresa_nombre ?: $usuario->nombre;
        return redirect()->route('admin.negocios')
            ->with('success', "Negocio '{$etiqueta}' actualizado correctamente");
    }

    public function toggleNegocio(Request $request, User $usuario)
    {
        if ($usuario->rol === 'root') {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => 'No se puede desactivar un usuario root'], 403);
            }
            return back()->with('error', 'No se puede desactivar un usuario root');
        }

        $usuario->activo = !$usuario->activo;
        $usuario->save();

        $etiqueta = $usuario->empresa_nombre ?: $usuario->nombre;
        $estado = $usuario->activo ? 'activado' : 'desactivado';
        $msg = "Negocio '{$etiqueta}' {$estado} correctamente";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'activo' => (bool) $usuario->activo,
                'message' => $msg,
            ]);
        }

        return redirect()->route('admin.negocios')->with('success', $msg);
    }

    public function destroyNegocio(User $usuario)
    {
        if ($usuario->rol === 'root' || $usuario->id === auth()->id()) {
            return back()->with('error', 'No se puede eliminar este usuario');
        }

        $etiqueta = $usuario->empresa_nombre ?: $usuario->nombre;
        $usuario->delete();

        return redirect()->route('admin.negocios')
            ->with('success', "Negocio '{$etiqueta}' eliminado correctamente");
    }

    public function impersonar(User $usuario)
    {
        if ($usuario->rol === 'root') {
            return back()->with('error', 'No se puede impersonar a un usuario root');
        }

        session(['impersonating_user_id' => auth()->id()]);
        \Illuminate\Support\Facades\Auth::login($usuario);

        $nombreNegocio = $usuario->empresa_nombre ?? $usuario->nombre;
        return redirect()->route('dashboard')
            ->with('success', "Ahora estás viendo como {$nombreNegocio}");
    }

    public function desimpersonar()
    {
        $rootId = session('impersonating_user_id');

        if (!$rootId) {
            return redirect()->route('dashboard');
        }

        session()->forget('impersonating_user_id');

        if (!\Illuminate\Support\Facades\Auth::loginUsingId($rootId)) {
            return redirect()->route('login')
                ->with('error', 'No se pudo restaurar la sesión. Iniciá sesión nuevamente.');
        }

        return redirect()->route('admin.negocios')
            ->with('success', 'Volviste a tu cuenta root');
    }
}
