<x-app-layout>
    <x-slot name="title">{{ $receta->nombre }}</x-slot>
    
    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('recetas.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="page-title">{{ $receta->nombre }}</h1>
                <p class="page-subtitle">Detalles de la receta</p>
            </div>
            <div class="flex gap-2" x-data="{ showDeleteModal: false }">
                <a href="{{ route('recetas.pdf', $receta) }}" target="_blank" class="btn btn-success">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    PDF
                </a>
                <a href="{{ route('recetas.edit', $receta) }}" class="btn btn-secondary">Editar</a>
                <button type="button" @click="showDeleteModal = true" class="btn btn-danger">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Eliminar
                </button>
                
                {{-- Modal de confirmación --}}
                <template x-teleport="body">
                    <div x-show="showDeleteModal" 
                         x-cloak
                         class="fixed inset-0 z-[9999] overflow-y-auto"
                         @keydown.escape.window="showDeleteModal = false">
                        
                        {{-- Overlay --}}
                        <div x-show="showDeleteModal"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             class="fixed inset-0 bg-black/60 backdrop-blur-sm" 
                             @click="showDeleteModal = false"></div>
                        
                        {{-- Modal --}}
                        <div class="fixed inset-0 z-10 overflow-y-auto">
                            <div class="flex min-h-full items-center justify-center p-4">
                                <div x-show="showDeleteModal"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden"
                                     @click.stop>
                                    
                                    {{-- Header --}}
                                    <div class="p-6 text-center">
                                        <div class="w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
                                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-2">¿Eliminar receta?</h3>
                                        <p class="text-gray-600 mb-2">Estás a punto de eliminar:</p>
                                        <p class="font-semibold text-pastry-dark text-lg">"{{ $receta->nombre }}"</p>
                                        <p class="text-sm text-gray-500 mt-3">Esta acción no se puede deshacer.</p>
                                    </div>
                                    
                                    {{-- Acciones --}}
                                    <div class="px-6 py-4 bg-gray-50 flex gap-3">
                                        <button type="button" @click="showDeleteModal = false" class="btn btn-secondary flex-1">
                                            Cancelar
                                        </button>
                                        <form action="{{ route('recetas.destroy', $receta) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger w-full">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Sí, eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Info --}}
        <div class="lg:col-span-2 space-y-6 order-2 lg:order-1">
            @if($receta->imagen_url)
                <div class="card">
                    <img src="{{ $receta->imagen_url }}" alt="{{ $receta->nombre }}" class="w-full h-64 object-cover rounded-t-2xl">
                </div>
            @endif
            
            @if($receta->descripcion)
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-2">Descripción</h3>
                    <p class="text-gray-600">{{ $receta->descripcion }}</p>
                </div>
            @endif
            
            {{-- Ingredientes --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="font-semibold text-pastry-dark">Ingredientes</h3>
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
                            @foreach($receta->ingredientes as $ing)
                                <tr>
                                    <td class="font-medium">{{ $ing->nombre }}</td>
                                    <td>{{ (float) $ing->pivot->cantidad }}</td>
                                    <td>{{ $ing->pivot->unidad }}</td>
                                    <td class="text-right font-mono">${{ number_format($ing->pivot->costo, 2) }}</td>
                                </tr>
                            @endforeach
                            {{-- Filas de preparaciones con badge PREP --}}
                            @foreach($receta->preparaciones as $prep)
                                <tr class="bg-violet-50/50">
                                    <td class="font-medium">
                                        <div class="flex items-center gap-2">
                                            <span class="px-1.5 py-0.5 bg-violet-100 text-violet-700 text-xs font-bold rounded">PREP</span>
                                            <a href="{{ route('preparaciones.show', $prep) }}" class="hover:text-brand-600">{{ $prep->nombre }}</a>
                                        </div>
                                    </td>
                                    <td>{{ (float) $prep->pivot->cantidad }}</td>
                                    <td>{{ $prep->pivot->unidad }}</td>
                                    <td class="text-right font-mono text-violet-700">${{ number_format($prep->pivot->costo, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        @if($receta->preparaciones->count() > 0)
                        <tfoot>
                            <tr class="bg-violet-50">
                                <td colspan="3" class="font-semibold text-right text-violet-700">Total preparaciones:</td>
                                <td class="text-right font-mono font-bold text-violet-700">${{ number_format($receta->preparaciones->sum('pivot.costo'), 2) }}</td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
            
            {{-- Materiales de Empaque --}}
            @if($receta->materiales->count() > 0)
            <div class="card">
                <div class="card-header flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <h3 class="font-semibold text-pastry-dark">Materiales de Empaque</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Material</th>
                                <th>Categoría</th>
                                <th>Cantidad</th>
                                <th class="text-right">Costo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($receta->materiales as $mat)
                                <tr>
                                    <td class="font-medium">{{ $mat->nombre }}</td>
                                    <td><span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">{{ $mat->categoria }}</span></td>
                                    <td>{{ $mat->pivot->cantidad }} {{ $mat->unidad }}</td>
                                    <td class="text-right font-mono text-blue-600">${{ number_format($mat->pivot->cantidad * $mat->pivot->costo_unitario, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-blue-50">
                                <td colspan="3" class="font-semibold text-right">Total Materiales:</td>
                                <td class="text-right font-mono font-bold text-blue-700">${{ number_format($receta->costo_materiales, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            @endif
            
            {{-- Pasos --}}
            @if($receta->pasos->count() > 0)
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-4">Pasos de Preparación</h3>
                    <ol class="space-y-4">
                        @foreach($receta->pasos as $paso)
                            <li class="flex gap-4">
                                <div class="w-8 h-8 bg-brand-600 text-white rounded-full flex items-center justify-center flex-shrink-0 font-bold">
                                    {{ $paso->numero }}
                                </div>
                                <div class="flex-1">
                                    <p class="text-gray-700">{{ $paso->descripcion }}</p>
                                    @if($paso->tiempo_estimado)
                                        <p class="text-sm text-gray-500 mt-1">⏱️ {{ $paso->tiempo_estimado }} min</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </div>
        
        {{-- Sidebar --}}
        <div class="space-y-6 order-1 lg:order-2" x-data="costCalculator()">
            @php
                $costoIngredientes = $receta->ingredientes->sum('pivot.costo');
                $costoPreparaciones = $receta->preparaciones->sum('pivot.costo');
                $costoMateriales = $receta->costo_materiales;
                $costoTotal = $receta->costo_total_con_overhead;
                $rendimiento = $receta->rendimiento_cantidad ?: 1;
                $costoPorUnidad = $costoTotal / $rendimiento;
                $precioPorUnidad = $receta->precio_venta / $rendimiento;

                $totalParaGrafico = $costoIngredientes + $costoPreparaciones + $costoMateriales + $receta->costo_mano_obra + $receta->costo_servicios + $receta->costo_otros + $receta->overhead;
                $pctIngredientes = $totalParaGrafico > 0 ? ($costoIngredientes / $totalParaGrafico) * 100 : 0;
                $pctPreparaciones = $totalParaGrafico > 0 ? ($costoPreparaciones / $totalParaGrafico) * 100 : 0;
                $pctMateriales = $totalParaGrafico > 0 ? ($costoMateriales / $totalParaGrafico) * 100 : 0;
                $pctManoObra = $totalParaGrafico > 0 ? ($receta->costo_mano_obra / $totalParaGrafico) * 100 : 0;
                $pctServicios = $totalParaGrafico > 0 ? ($receta->costo_servicios / $totalParaGrafico) * 100 : 0;
                $pctOtros = $totalParaGrafico > 0 ? ($receta->costo_otros / $totalParaGrafico) * 100 : 0;
                $pctOverhead = $totalParaGrafico > 0 ? ($receta->overhead / $totalParaGrafico) * 100 : 0;
            @endphp
            
            {{-- Precio de Venta --}}
            <div class="card overflow-hidden">
                <div class="p-5 bg-gradient-to-r from-fuchsia-500 to-pink-600 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <svg class="w-5 h-5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm font-semibold text-white/80 uppercase tracking-wider">Precio de Venta</p>
                            </div>
                            @if($rendimiento > 1)
                                <p class="text-xs text-white/60">${{ number_format($precioPorUnidad, 0) }} / {{ Str::singular($receta->rendimiento_unidad) }}</p>
                            @endif
                        </div>
                        @php $pvLen = strlen('$'.number_format($receta->precio_venta,0)); @endphp
                        <p class="{{ $pvLen > 12 ? 'text-xl' : ($pvLen > 9 ? 'text-2xl' : 'text-3xl') }} font-bold tabular-nums">${{ number_format($receta->precio_venta, 0) }}</p>
                    </div>
                </div>
            </div>

            {{-- Tarjeta principal de costos --}}
            <div class="card overflow-hidden border-0 shadow-lg">
                {{-- Header con costo total --}}
                <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 p-5 text-white">
                    <p class="text-white/80 text-sm font-medium">Costo Total Real</p>
                    @php $ctLen = strlen('$'.number_format($costoTotal,0)); @endphp
                    <p class="{{ $ctLen > 12 ? 'text-xl' : ($ctLen > 9 ? 'text-2xl' : 'text-3xl') }} font-bold mt-1 drop-shadow-sm tabular-nums">${{ number_format($costoTotal, 2) }}</p>
                    @if($rendimiento > 1)
                        <p class="text-white/70 text-sm mt-2">
                            <span class="bg-white/20 px-2 py-0.5 rounded-full">${{ number_format($costoPorUnidad, 2) }} por {{ Str::singular($receta->rendimiento_unidad) }}</span>
                        </p>
                    @endif
                </div>
                
                {{-- Barra de desglose visual --}}
                <div class="px-5 pt-4">
                    <p class="text-xs font-medium text-gray-500 mb-2">DESGLOSE DE COSTOS</p>
                    <div class="h-4 rounded-full overflow-hidden flex bg-gray-100">
                        @if($pctIngredientes > 0)
                            <div class="bg-pink-500 h-full" style="width: {{ $pctIngredientes }}%" title="Ingredientes"></div>
                        @endif
                        @if($pctPreparaciones > 0)
                            <div class="bg-fuchsia-500 h-full" style="width: {{ $pctPreparaciones }}%" title="Preparaciones"></div>
                        @endif
                        @if($pctMateriales > 0)
                            <div class="bg-cyan-500 h-full" style="width: {{ $pctMateriales }}%" title="Materiales"></div>
                        @endif
                        @if($pctManoObra > 0)
                            <div class="bg-violet-500 h-full" style="width: {{ $pctManoObra }}%" title="Mano de obra"></div>
                        @endif
                        @if($pctServicios > 0)
                            <div class="bg-sky-500 h-full" style="width: {{ $pctServicios }}%" title="Servicios"></div>
                        @endif
                        @if($pctOtros > 0)
                            <div class="bg-amber-500 h-full" style="width: {{ $pctOtros }}%" title="Otros"></div>
                        @endif
                        @if($pctOverhead > 0)
                            <div class="bg-emerald-500 h-full" style="width: {{ $pctOverhead }}%" title="Overhead"></div>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-x-4 gap-y-1 mt-3 text-xs">
                        <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-pink-500"></span> Ingredientes {{ number_format($pctIngredientes, 0) }}%</span>
                        @if($costoPreparaciones > 0)
                            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-fuchsia-500"></span> Preparaciones {{ number_format($pctPreparaciones, 0) }}%</span>
                        @endif
                        @if($costoMateriales > 0)
                            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-cyan-500"></span> Materiales {{ number_format($pctMateriales, 0) }}%</span>
                        @endif
                        @if($receta->costo_mano_obra > 0)
                            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-violet-500"></span> M. Obra {{ number_format($pctManoObra, 0) }}%</span>
                        @endif
                        @if($receta->overhead > 0)
                            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Overhead {{ number_format($pctOverhead, 0) }}%</span>
                        @endif
                    </div>
                </div>
                
                {{-- Detalle de costos --}}
                <div class="p-5 space-y-2 text-sm border-t border-cream-100 mt-4">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ingredientes</span>
                        <span class="font-medium">${{ number_format($costoIngredientes, 2) }}</span>
                    </div>
                    @if($costoPreparaciones > 0)
                    <div class="flex justify-between text-sm">
                        <span class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-fuchsia-400 inline-block"></span>
                            Preparaciones
                        </span>
                        <span class="font-mono">${{ number_format($costoPreparaciones, 2) }}</span>
                    </div>
                    @endif
                    @if($costoMateriales > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Materiales</span>
                        <span class="font-medium text-cyan-600">${{ number_format($costoMateriales, 2) }}</span>
                    </div>
                    @endif
                    @if($receta->costo_mano_obra > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Mano de obra</span>
                        <span class="font-medium">${{ number_format($receta->costo_mano_obra, 2) }}</span>
                    </div>
                    @endif
                    @if($receta->costo_servicios > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Servicios</span>
                        <span class="font-medium">${{ number_format($receta->costo_servicios, 2) }}</span>
                    </div>
                    @endif
                    @if($receta->costo_otros > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Otros</span>
                        <span class="font-medium">${{ number_format($receta->costo_otros, 2) }}</span>
                    </div>
                    @endif
                    @if($receta->overhead > 0)
                    <div class="flex justify-between text-emerald-600">
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Overhead
                        </span>
                        <span class="font-medium">${{ number_format($receta->overhead, 2) }}</span>
                    </div>
                    @endif
                </div>
            </div>
            
            {{-- Ganancia --}}
            <div class="card overflow-hidden">
                @php
                    $gananciaTxt = ($receta->ganancia_real >= 0 ? '+$' : '-$') . number_format(abs($receta->ganancia_real), 0);
                    $gananciaLen = strlen($gananciaTxt);
                    $gananciaSizeClass = $gananciaLen > 12 ? 'text-xl' : ($gananciaLen > 9 ? 'text-2xl' : 'text-3xl');
                @endphp
                <div class="p-4 {{ $receta->ganancia_real >= 0 ? 'bg-gradient-to-r from-emerald-500 to-green-600' : 'bg-gradient-to-r from-red-500 to-rose-600' }} text-white">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-4 h-4 text-white/70 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                        <p class="text-xs font-semibold text-white/80 uppercase tracking-wider">Ganancia</p>
                    </div>
                    <div class="flex items-end justify-between gap-3">
                        <p class="{{ $gananciaSizeClass }} font-bold tabular-nums leading-none min-w-0 break-all">{{ $gananciaTxt }}</p>
                        <span class="flex-shrink-0 px-2 py-0.5 rounded-full text-xs font-bold bg-white/20 whitespace-nowrap">
                            {{ number_format($receta->margen_real, 1) }}% margen
                        </span>
                    </div>
                </div>
                
                {{-- Indicador de salud del precio --}}
                <div class="p-4">
                    @if($receta->margen_real < 0)
                        <div class="flex items-start gap-3 p-3 bg-red-50 rounded-xl">
                            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-red-800">¡Estás perdiendo dinero!</p>
                                <p class="text-sm text-red-600">Precio mínimo sugerido: <strong>${{ number_format($costoTotal * 1.15, 2) }}</strong></p>
                            </div>
                        </div>
                    @elseif($receta->margen_real < 15)
                        <div class="flex items-start gap-3 p-3 bg-amber-50 rounded-xl">
                            <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-amber-800">Margen bajo</p>
                                <p class="text-sm text-amber-600">Considera subir a <strong>${{ number_format($costoTotal / 0.7, 2) }}</strong> para 30% de margen</p>
                            </div>
                        </div>
                    @elseif($receta->margen_real >= 30)
                        <div class="flex items-start gap-3 p-3 bg-emerald-50 rounded-xl">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-emerald-800">¡Excelente margen!</p>
                                <p class="text-sm text-emerald-600">Tu precio está bien calculado</p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-start gap-3 p-3 bg-sky-50 rounded-xl">
                            <svg class="w-5 h-5 text-sky-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-medium text-sky-800">Margen aceptable</p>
                                <p class="text-sm text-sky-600">Para 30% sube a <strong>${{ number_format($costoTotal / 0.7, 2) }}</strong></p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            {{-- Escenarios de venta --}}
            <div class="card card-body">
                <h3 class="font-semibold text-pastry-dark mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Si vendes...
                </h3>
                
                <div class="space-y-2">
                    @foreach([5, 10, 20, 50] as $cantidad)
                        @php
                            $ingresoTotal = $receta->precio_venta * $cantidad;
                            $costoTotalVenta = $costoTotal * $cantidad;
                            $gananciaTotal = $ingresoTotal - $costoTotalVenta;
                        @endphp
                        <div class="flex items-center justify-between p-3 bg-cream-50 rounded-xl hover:bg-cream-100 transition-colors">
                            <span class="font-medium text-gray-700">{{ $cantidad }} unidades</span>
                            <div class="text-right">
                                <span class="text-emerald-600 font-bold">${{ number_format($gananciaTotal, 2) }}</span>
                                <span class="text-xs text-gray-400 block">ganancia</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            {{-- Info adicional --}}
            <div class="card card-body">
                <h3 class="font-semibold text-pastry-dark mb-4">Información</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tiempo prep.</span>
                        <span>{{ $receta->tiempo_preparacion ?? '-' }} min</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tiempo total</span>
                        <span>{{ $receta->tiempo_total ?? '-' }} min</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Rendimiento</span>
                        <span class="font-medium">{{ $receta->rendimiento_cantidad }} {{ $receta->rendimiento_unidad }}</span>
                    </div>
                    @if($receta->overhead == 0)
                    <div class="mt-4 p-3 bg-amber-50 rounded-xl">
                        <p class="text-xs text-amber-700">
                            <strong>Tip:</strong> Registra tus <a href="{{ route('gastos-fijos.index') }}" class="underline">gastos fijos</a> para ver tu ganancia real.
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <script>
            function costCalculator() {
                return {
                    margenDeseado: 30,
                    calcularPrecio(costo) {
                        const precio = costo / (1 - this.margenDeseado / 100);
                        return precio.toFixed(2);
                    },
                    calcularGanancia(costo) {
                        const precio = costo / (1 - this.margenDeseado / 100);
                        const ganancia = precio - costo;
                        return ganancia.toFixed(2);
                    }
                }
            }
        </script>
    </div>
</x-app-layout>
