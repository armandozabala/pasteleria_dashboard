<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ingrediente;
use App\Models\Receta;
use App\Models\Presupuesto;
use App\Models\Venta;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $stats = [
            'ingredientes' => Ingrediente::where('user_id', $userId)->activos()->count(),
            'recetas' => Receta::where('user_id', $userId)->activas()->count(),
            'presupuestos' => Presupuesto::where('user_id', $userId)->activos()->count(),
            'ventas' => Venta::where('user_id', $userId)->activas()->count(),
        ];

        $recentRecetas = Receta::where('user_id', $userId)
            ->activas()
            ->latest()
            ->take(5)
            ->get();

        $recentPresupuestos = Presupuesto::where('user_id', $userId)
            ->activos()
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentRecetas', 'recentPresupuestos'));
    }
}
