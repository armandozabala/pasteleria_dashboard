<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CloudinaryImage;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'folder' => 'nullable|string',
        ]);

        try {
            $folder = $request->folder ?? 'pasteleria/general';
            $result = $request->file('image')->storeOnCloudinary($folder);

            $cloudinaryImage = CloudinaryImage::create([
                'user_id' => $request->user()->id,
                'public_id' => $result->getPublicId(),
                'image_url' => $result->getSecurePath(),
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'url' => $result->getSecurePath(),
                    'publicId' => $result->getPublicId(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'mensaje' => 'Error al subir la imagen',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function uploadRecetaImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        try {
            $result = $request->file('image')->storeOnCloudinary('pasteleria/recetas');

            $cloudinaryImage = CloudinaryImage::create([
                'user_id' => $request->user()->id,
                'public_id' => $result->getPublicId(),
                'image_url' => $result->getSecurePath(),
                'modelo' => 'Receta',
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'url' => $result->getSecurePath(),
                    'publicId' => $result->getPublicId(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'mensaje' => 'Error al subir la imagen de receta',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
