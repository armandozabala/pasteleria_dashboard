<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function index()
    {
        return view('perfil.index');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user->nombre = $request->nombre;
        $user->email = $request->email;

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'uploads');
            $user->avatar = '/uploads/' . $avatarPath;
        }

        $user->save();

        return back()->with('success', 'Perfil actualizado correctamente');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual es incorrecta']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Contraseña actualizada correctamente');
    }

    public function empresa()
    {
        return view('perfil.empresa');
    }

    public function updateEmpresa(Request $request)
    {
        $request->validate([
            'empresa_nombre' => 'nullable|string|max:255',
            'empresa_direccion' => 'nullable|string',
            'empresa_telefono' => 'nullable|string|max:50',
            'empresa_logo' => 'nullable|image|max:5120',
            'costo_hora_cocina' => 'nullable|numeric|min:0',
        ]);

        $user = $request->user();

        $user->empresa_nombre = $request->empresa_nombre;
        $user->empresa_direccion = $request->empresa_direccion;
        $user->empresa_telefono = $request->empresa_telefono;
        $user->costo_hora_cocina = $request->costo_hora_cocina ?? 0;

        if ($request->hasFile('empresa_logo')) {
            $logoUrl = $request->file('empresa_logo')->store('logos', 'uploads');
            $user->empresa_logo = '/uploads/' . $logoUrl;
        }

        $user->save();

        return back()->with('success', 'Información de empresa actualizada');
    }
}
