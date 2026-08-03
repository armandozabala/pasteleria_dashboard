<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class EmpresaController extends Controller
{
    public function obtenerEmpresa(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => $user->empresa,
        ]);
    }

    public function actualizarEmpresa(Request $request)
    {
        $request->validate([
            'nombre' => 'nullable|string|max:255',
            'logo' => 'nullable|string',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:50',
        ]);

        $user = $request->user();

        if ($request->has('nombre')) {
            $user->empresa_nombre = $request->nombre;
        }
        if ($request->has('logo')) {
            $user->empresa_logo = $request->logo;
        }
        if ($request->has('direccion')) {
            $user->empresa_direccion = $request->direccion;
        }
        if ($request->has('telefono')) {
            $user->empresa_telefono = $request->telefono;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'data' => $user->empresa,
        ]);
    }

    public function subirLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        try {
            $result = $request->file('logo')->storeOnCloudinary('pasteleria/logos');

            $logoUrl = $result->getSecurePath();
            $user = $request->user();

            $user->empresa_logo = $logoUrl;
            $user->save();

            return response()->json([
                'success' => true,
                'data' => [
                    'logoUrl' => $logoUrl,
                    'empresa' => $user->empresa,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'mensaje' => 'Error al subir la imagen',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
