<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if ($request->user()->rol !== 'root') {
                return response()->json([
                    'mensaje' => 'No tienes autorización para acceder a esta ruta'
                ], 403);
            }
            return $next($request);
        });
    }

    public function getUsuarios(Request $request)
    {
        $usuarios = User::all();

        return response()->json([
            'success' => true,
            'count' => $usuarios->count(),
            'data' => $usuarios,
        ]);
    }

    public function getUsuario(Request $request, $id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'mensaje' => "No se encontró un usuario con el id {$id}"
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $usuario,
        ]);
    }

    public function actualizarPermisos(Request $request, $id)
    {
        $request->validate([
            'permisos' => 'required|array',
        ]);

        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'mensaje' => "No se encontró un usuario con el id {$id}"
            ], 404);
        }

        if ($usuario->rol === 'root') {
            return response()->json([
                'mensaje' => 'No se pueden modificar los permisos de un usuario root'
            ], 400);
        }

        $permisos = $request->permisos;
        $usuario->permiso_ingredientes = $permisos['ingredientes'] ?? $usuario->permiso_ingredientes;
        $usuario->permiso_recetas = $permisos['recetas'] ?? $usuario->permiso_recetas;
        $usuario->permiso_presupuestos = $permisos['presupuestos'] ?? $usuario->permiso_presupuestos;
        $usuario->permiso_ventas = $permisos['ventas'] ?? $usuario->permiso_ventas;
        $usuario->permiso_reportes = $permisos['reportes'] ?? $usuario->permiso_reportes;
        $usuario->save();

        return response()->json([
            'success' => true,
            'data' => $usuario,
        ]);
    }

    public function actualizarRol(Request $request, $id)
    {
        $request->validate([
            'rol' => 'required|in:admin,usuario',
        ]);

        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'mensaje' => "No se encontró un usuario con el id {$id}"
            ], 404);
        }

        if ($usuario->rol === 'root') {
            return response()->json([
                'mensaje' => 'No se puede cambiar el rol de un usuario root'
            ], 400);
        }

        $usuario->rol = $request->rol;

        if ($request->rol === 'admin') {
            $usuario->permiso_ingredientes = true;
            $usuario->permiso_recetas = true;
            $usuario->permiso_presupuestos = true;
            $usuario->permiso_ventas = true;
            $usuario->permiso_reportes = true;
        }

        $usuario->save();

        return response()->json([
            'success' => true,
            'data' => $usuario,
        ]);
    }

    public function cambiarEstadoUsuario(Request $request, $id)
    {
        $request->validate([
            'activo' => 'required|boolean',
        ]);

        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'mensaje' => "No se encontró un usuario con el id {$id}"
            ], 404);
        }

        if ($usuario->rol === 'root' && !$request->activo) {
            return response()->json([
                'mensaje' => 'No se puede desactivar un usuario root'
            ], 400);
        }

        $usuario->activo = $request->activo;
        $usuario->save();

        return response()->json([
            'success' => true,
            'data' => $usuario,
        ]);
    }
}
