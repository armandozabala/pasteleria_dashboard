<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\GastoFijo;
use Illuminate\Http\Request;

class GastoFijoController extends Controller
{
    public function index(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);
        
        $gastos = GastoFijo::where('user_id', auth()->id())
            ->delMes($mes, $anio)
            ->orderBy('tipo')
            ->orderBy('nombre')
            ->get();
        
        $totalMensual = $gastos->where('activo', true)->sum('monto');
        $overheadPorProducto = GastoFijo::overheadPorProducto(auth()->id(), $mes, $anio);
        
        $mesesDisponibles = GastoFijo::where('user_id', auth()->id())
            ->selectRaw('DISTINCT mes, anio')
            ->orderByDesc('anio')
            ->orderByDesc('mes')
            ->get()
            ->map(fn($g) => ['mes' => $g->mes, 'anio' => $g->anio]);
        
        return view('gastos-fijos.index', compact(
            'gastos', 
            'mes', 
            'anio', 
            'totalMensual', 
            'overheadPorProducto',
            'mesesDisponibles'
        ));
    }

    public function create(Request $request)
    {
        $mes = $request->get('mes', now()->month);
        $anio = $request->get('anio', now()->year);
        
        return view('gastos-fijos.create', compact('mes', 'anio'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|in:servicio,alquiler,seguro,mantenimiento,otro',
            'monto' => 'required|numeric|min:0',
            'mes' => 'required|integer|min:1|max:12',
            'anio' => 'required|integer|min:2020|max:2100',
            'notas' => 'nullable|string',
        ]);
        
        $validated['user_id'] = auth()->id();
        $validated['activo'] = true;
        
        $existente = GastoFijo::where('user_id', auth()->id())
            ->where('nombre', $validated['nombre'])
            ->where('mes', $validated['mes'])
            ->where('anio', $validated['anio'])
            ->first();
            
        if ($existente) {
            return back()->withInput()->withErrors([
                'nombre' => 'Ya existe un gasto con este nombre para el período seleccionado.'
            ]);
        }
        
        GastoFijo::create($validated);
        
        return redirect()
            ->route('gastos-fijos.index', ['mes' => $validated['mes'], 'anio' => $validated['anio']])
            ->with('success', 'Gasto registrado correctamente');
    }

    public function edit(GastoFijo $gastos_fijo)
    {
        $this->authorize('update', $gastos_fijo);
        
        return view('gastos-fijos.edit', ['gasto' => $gastos_fijo]);
    }

    public function update(Request $request, GastoFijo $gastos_fijo)
    {
        $this->authorize('update', $gastos_fijo);
        
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|in:servicio,alquiler,seguro,mantenimiento,otro',
            'monto' => 'required|numeric|min:0',
            'notas' => 'nullable|string',
            'activo' => 'boolean',
        ]);
        
        $validated['activo'] = $request->has('activo');
        
        $gastos_fijo->update($validated);
        
        return redirect()
            ->route('gastos-fijos.index', ['mes' => $gastos_fijo->mes, 'anio' => $gastos_fijo->anio])
            ->with('success', 'Gasto actualizado correctamente');
    }

    public function destroy(GastoFijo $gastos_fijo)
    {
        $this->authorize('delete', $gastos_fijo);
        
        $mes = $gastos_fijo->mes;
        $anio = $gastos_fijo->anio;
        
        $gastos_fijo->delete();
        
        return redirect()
            ->route('gastos-fijos.index', ['mes' => $mes, 'anio' => $anio])
            ->with('success', 'Gasto eliminado correctamente');
    }

    public function copiarMes(Request $request)
    {
        $request->validate([
            'mes' => 'required|integer|min:1|max:12',
            'anio' => 'required|integer|min:2020|max:2100',
        ]);
        
        $copiados = GastoFijo::copiarMesAnterior(
            auth()->id(), 
            $request->mes, 
            $request->anio
        );
        
        if ($copiados > 0) {
            return redirect()
                ->route('gastos-fijos.index', ['mes' => $request->mes, 'anio' => $request->anio])
                ->with('success', "Se copiaron $copiados gastos del mes anterior");
        }
        
        return redirect()
            ->route('gastos-fijos.index', ['mes' => $request->mes, 'anio' => $request->anio])
            ->with('info', 'No hay gastos del mes anterior para copiar');
    }

    public function configuracion()
    {
        return view('gastos-fijos.configuracion');
    }

    public function guardarConfiguracion(Request $request)
    {
        $validated = $request->validate([
            'productos_mensuales_estimados' => 'required|integer|min:1|max:10000',
            'costo_hora_trabajo' => 'required|numeric|min:0',
        ]);
        
        auth()->user()->update($validated);
        
        return redirect()
            ->route('gastos-fijos.index')
            ->with('success', 'Configuración guardada correctamente');
    }
}
