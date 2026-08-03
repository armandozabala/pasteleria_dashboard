<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'empresa' => 'nullable|array',
        ]);

        $user = User::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'empresa_nombre' => $request->empresa['nombre'] ?? null,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'mensaje' => 'Credenciales inválidas'
            ], 401);
        }

        if (!$user->activo) {
            return response()->json([
                'mensaje' => 'Usuario inactivo'
            ], 401);
        }

        $user->ultimo_acceso = now();
        $user->save();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user(),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'mensaje' => 'Sesión cerrada correctamente',
        ]);
    }

    public function updateDetails(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'empresa' => 'nullable|array',
        ]);

        $user->fill($request->only(['nombre', 'email']));

        if ($request->has('empresa')) {
            $user->empresa_nombre = $request->empresa['nombre'] ?? $user->empresa_nombre;
            $user->empresa_logo = $request->empresa['logo'] ?? $user->empresa_logo;
            $user->empresa_direccion = $request->empresa['direccion'] ?? $user->empresa_direccion;
            $user->empresa_telefono = $request->empresa['telefono'] ?? $user->empresa_telefono;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'data' => $user,
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:6',
        ]);

        $user = $request->user();

        if (!Hash::check($request->currentPassword, $user->password)) {
            return response()->json([
                'mensaje' => 'Contraseña actual incorrecta'
            ], 401);
        }

        $user->password = Hash::make($request->newPassword);
        $user->save();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => $user,
        ]);
    }
}
