<x-app-layout>
    <x-slot name="title">{{ $preparacion->nombre }}</x-slot>

    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('preparaciones.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="page-title">{{ $preparacion->nombre }}</h1>
                <p class="page-subtitle">Rendimiento: {{ (float) $preparacion->rendimiento_cantidad }} {{ $preparacion->rendimiento_unidad }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('preparaciones.edit', $preparacion) }}" class="btn btn-secondary">Editar</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            @if($preparacion->descripcion)
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-2">Descripción</h3>
                    <p class="text-gray-600">{{ $preparacion->descripcion }}</p>
                </div>
            @endif

            {{-- Ingredientes --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="font-semibold text-pastry-dark">Ingredientes del lote</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Ingrediente</th>
                                <th>Cantidad</th>
                                <th>Unidad</th>
                                <th class="text-right">Costo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($preparacion->ingredientes as $ing)
                                <tr>
                                    <td class="font-medium">{{ $ing->nombre }}</td>
                                    <td>{{ (float) $ing->pivot->cantidad }}</td>
                                    <td>{{ $ing->pivot->unidad }}</td>
                                    <td class="text-right font-mono">${{ number_format($ing->pivot->costo, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            @php
                                // Factores de conversión a gramos
                                $aGramos = [
                                    'g' => 1, 'gr' => 1, 'gramo' => 1, 'gramos' => 1,
                                    'kg' => 1000, 'kilo' => 1000, 'kilos' => 1000, 'kilogramo' => 1000, 'kilogramos' => 1000,
                                    'mg' => 0.001,
                                    'ml' => 1, 'cc' => 1,
                                    'l' => 1000, 'lt' => 1000, 'litro' => 1000, 'litros' => 1000,
                                ];
                                $totalGramos = 0;
                                $sinConversion = [];
                                foreach ($preparacion->ingredientes as $ing) {
                                    $u = strtolower(trim($ing->pivot->unidad));
                                    if (isset($aGramos[$u])) {
                                        $totalGramos += (float) $ing->pivot->cantidad * $aGramos[$u];
                                    } else {
                                        $sinConversion[$ing->pivot->unidad] = ($sinConversion[$ing->pivot->unidad] ?? 0) + (float) $ing->pivot->cantidad;
                                    }
                                }
                            @endphp

                            {{-- Total en gramos (unidades convertibles) --}}
                            @if($totalGramos > 0)
                                <tr class="bg-fuchsia-50 text-sm">
                                    <td colspan="2" class="text-right font-semibold text-fuchsia-700">Total del lote (en gramos):</td>
                                    <td class="font-bold text-fuchsia-700">{{ number_format($totalGramos, 0, ',', '.') }} g</td>
                                    <td></td>
                                </tr>
                            @endif

                            {{-- Unidades no convertibles (por separado) --}}
                            @foreach($sinConversion as $unidad => $total)
                                <tr class="bg-cream-50 text-xs text-gray-500">
                                    <td colspan="2" class="text-right italic">Total {{ $unidad }}:</td>
                                    <td class="font-medium">{{ (float) $total }} {{ $unidad }}</td>
                                    <td></td>
                                </tr>
                            @endforeach

                            <tr class="bg-amber-50">
                                <td colspan="3" class="font-semibold text-right">Costo total del lote:</td>
                                <td class="text-right font-mono font-bold text-amber-700">${{ number_format($preparacion->costo_total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Recetas que la usan --}}
            @if($preparacion->recetas->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h3 class="font-semibold text-pastry-dark">Usada en estas recetas</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Receta</th>
                                    <th>Cantidad usada</th>
                                    <th class="text-right">Costo asignado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($preparacion->recetas as $receta)
                                    <tr>
                                        <td>
                                            <a href="{{ route('recetas.show', $receta) }}" class="font-medium text-pastry-dark hover:text-brand-600">
                                                {{ $receta->nombre }}
                                            </a>
                                        </td>
                                        <td>{{ (float) $receta->pivot->cantidad }} {{ $receta->pivot->unidad }}</td>
                                        <td class="text-right font-mono">${{ number_format($receta->pivot->costo, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar de costos --}}
        <div class="space-y-4">
            <div class="card overflow-hidden border-0 shadow-lg">
                <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 p-5 text-white">
                    <p class="text-white/80 text-sm font-medium">Costo Total del Lote</p>
                    <p class="text-3xl font-bold font-mono mt-1">${{ number_format($preparacion->costo_total, 2) }}</p>
                    <p class="text-white/70 text-xs mt-1">{{ (float) $preparacion->rendimiento_cantidad }} {{ $preparacion->rendimiento_unidad }}</p>
                </div>
                <div class="card-body space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-cream-100">
                        <span class="text-sm text-gray-600">Costo por {{ $preparacion->rendimiento_unidad }}</span>
                        <span class="font-mono font-semibold text-pastry-dark">${{ number_format($preparacion->costo_por_unidad, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-sm text-gray-600">Ingredientes</span>
                        <span class="font-mono text-sm">{{ $preparacion->ingredientes->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
