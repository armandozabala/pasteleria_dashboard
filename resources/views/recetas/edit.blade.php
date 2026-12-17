<x-app-layout>
    <x-slot name="title">Editar Receta</x-slot>
    
    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('recetas.show', $receta) }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="page-title">Editar Receta</h1>
                <p class="page-subtitle">{{ $receta->nombre }}</p>
            </div>
        </div>
    </div>
    
    @php
        $recetaIngredientes = $receta->ingredientes->map(function($ing) use ($ingredientes) {
            $ingredienteCompleto = $ingredientes->firstWhere('id', $ing->id);
            
            if (!$ingredienteCompleto) {
                return [
                    'ingrediente_id' => (string) $ing->id,
                    'cantidad' => $ing->pivot->cantidad,
                    'unidad' => $ing->pivot->unidad,
                    'unidades' => [$ing->pivot->unidad]
                ];
            }
            
            $unidades = [$ingredienteCompleto->unidad_base];
            if ($ingredienteCompleto->factorConversiones) {
                foreach ($ingredienteCompleto->factorConversiones as $f) {
                    if (!in_array($f->unidad_destino, $unidades)) {
                        $unidades[] = $f->unidad_destino;
                    }
                }
            }
            return [
                'ingrediente_id' => (string) $ing->id,
                'cantidad' => $ing->pivot->cantidad,
                'unidad' => $ing->pivot->unidad,
                'unidades' => $unidades
            ];
        })->toArray();

        $recetaMateriales = $receta->materiales->map(function($mat) {
            return [
                'material_id' => (string) $mat->id,
                'cantidad' => $mat->pivot->cantidad
            ];
        })->toArray();
        
        $recetaPasos = $receta->pasos->map(function($paso) {
            return [
                'descripcion' => $paso->descripcion,
                'tiempo_estimado' => $paso->tiempo_estimado
            ];
        })->toArray();
        
        if (empty($recetaIngredientes)) {
            $recetaIngredientes = [['ingrediente_id' => '', 'cantidad' => '', 'unidad' => '', 'unidades' => []]];
        }
        if (empty($recetaMateriales)) {
            $recetaMateriales = [];
        }
        if (empty($recetaPasos)) {
            $recetaPasos = [['descripcion' => '', 'tiempo_estimado' => null]];
        }
        
        $costoManoObraActual = intval($receta->getOriginal('costo_mano_obra') ?? 0);
        $costoServiciosActual = intval($receta->getOriginal('costo_servicios') ?? 0);
        $costoOtrosActual = intval($receta->getOriginal('costo_otros') ?? 0);
        $precioVentaActual = intval($receta->getOriginal('precio_venta') ?? 0);
        $margenObjetivoActual = intval($receta->margen_objetivo ?? 30);
    @endphp
    
    <form action="{{ route('recetas.update', $receta) }}" method="POST" enctype="multipart/form-data"
          x-data="recetaEditForm({{ Js::from($ingredientes) }}, {{ Js::from($materiales) }}, {{ Js::from($recetaIngredientes) }}, {{ Js::from($recetaMateriales) }}, {{ Js::from($recetaPasos) }}, '{{ $receta->imagen_url }}', {{ $overhead }}, {{ $costoManoObraActual }}, {{ $costoServiciosActual }}, {{ $costoOtrosActual }}, {{ $precioVentaActual }}, {{ $margenObjetivoActual }}, {{ $costoHoraCocina }}, {{ $receta->tiempo_total ?? 0 }}, {{ Js::from($preparaciones) }})"
          x-init="$nextTick(() => { selectedIngredientes = selectedIngredientes.map(i => ({...i, ingrediente_id: String(i.ingrediente_id)})); selectedMateriales = selectedMateriales.map(m => ({...m, material_id: String(m.material_id)})); })">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Sidebar de costos inteligente --}}
            <div class="space-y-4 lg-side-col lg:order-2">
                {{-- Costo Total Real (Header destacado) --}}
                <div class="card overflow-hidden border-0 shadow-lg">
                    <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 p-5 text-white">
                        <p class="text-white/80 text-sm font-medium">Costo Total Real</p>
                        <p class="font-bold mt-1 drop-shadow-sm tabular-nums break-all leading-tight"
                           :class="calcularCostoTotalConOverhead() >= 1000000000 ? 'text-xl' : (calcularCostoTotalConOverhead() >= 100000000 ? 'text-2xl' : (calcularCostoTotalConOverhead() >= 1000000 ? 'text-3xl' : 'text-4xl'))">$<span x-text="formatNumber(calcularCostoTotalConOverhead())"></span></p>
                        <p class="text-white/70 text-xs mt-2">✓ Incluye overhead de gastos fijos</p>
                    </div>

                    {{-- Barra de desglose --}}
                    <div class="p-4">
                        <p class="text-xs font-medium text-gray-500 mb-2">DESGLOSE</p>
                        <div class="h-3 rounded-full overflow-hidden flex bg-gray-100">
                            <div class="bg-pink-500 h-full transition-all" :style="'width: ' + getPorcentaje('ingredientes') + '%'"></div>
                            <div class="bg-blue-500 h-full transition-all" :style="'width: ' + getPorcentaje('manoObra') + '%'"></div>
                            <div class="bg-yellow-500 h-full transition-all" :style="'width: ' + getPorcentaje('servicios') + '%'"></div>
                            <div class="bg-purple-500 h-full transition-all" :style="'width: ' + getPorcentaje('otros') + '%'"></div>
                            <div class="bg-emerald-500 h-full transition-all" :style="'width: ' + getPorcentaje('overhead') + '%'"></div>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-2 text-xs">
                            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-pink-500"></span> Ingred.</span>
                            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-500"></span> M.Obra</span>
                            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Overhead</span>
                        </div>
                    </div>
                </div>

                {{-- Materiales de Empaque --}}
                <div class="card card-body">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-pastry-dark text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            Materiales
                        </h3>
                        <span x-show="calcularCostoMateriales() > 0" class="text-xs font-semibold text-blue-600 bg-blue-100 px-2 py-0.5 rounded-full">
                            $<span x-text="formatNumber(calcularCostoMateriales())"></span>
                        </span>
                    </div>

                    <template x-if="materiales.length === 0">
                        <div class="text-center py-4 bg-cream-50 rounded-lg border-2 border-dashed border-cream-300">
                            <p class="text-gray-500 text-sm mb-1">Sin materiales</p>
                            <a href="{{ route('materiales.create') }}" class="text-brand-600 hover:underline text-xs font-medium">
                                Crear →
                            </a>
                        </div>
                    </template>

                    <template x-if="materiales.length > 0">
                        <div class="space-y-3">
                            {{-- Chips de selección rápida --}}
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="mat in materiales" :key="mat.id">
                                    <button type="button"
                                            @click="quickAddMaterial(String(mat.id))"
                                            :class="isMaterialSelected(String(mat.id)) ? 'bg-blue-500 text-white border-blue-500' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400'"
                                            class="px-2 py-1 text-xs rounded-full border transition-all flex items-center gap-1">
                                        <span x-text="mat.nombre"></span>
                                        <template x-if="isMaterialSelected(String(mat.id))">
                                            <span class="bg-white/30 px-1 rounded-full text-[10px]" x-text="getMaterialCantidad(String(mat.id))"></span>
                                        </template>
                                    </button>
                                </template>
                            </div>

                            {{-- Lista compacta de seleccionados --}}
                            <template x-if="selectedMateriales.filter(m => m.material_id).length > 0">
                                <div class="space-y-1.5 pt-2 border-t border-cream-200">
                                    <template x-for="(item, index) in selectedMateriales" :key="index">
                                        <div x-show="item.material_id" class="flex items-center gap-2 p-2 bg-blue-50 rounded-lg border border-blue-100">
                                            <div class="flex-1 min-w-0">
                                                <p class="font-medium text-gray-700 text-xs truncate" x-text="getMaterialNombre(item.material_id)"></p>
                                            </div>

                                            {{-- Control cantidad compacto --}}
                                            <div class="flex items-center bg-white rounded border border-blue-200">
                                                <button type="button"
                                                        @click="item.cantidad = Math.max(1, (parseInt(item.cantidad) || 1) - 1)"
                                                        class="w-6 h-6 flex items-center justify-center text-blue-600 hover:bg-blue-50">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                                    </svg>
                                                </button>
                                                <input type="number" x-model="item.cantidad" min="1" class="w-8 text-center text-xs font-semibold border-0 focus:ring-0 p-0 bg-transparent">
                                                <button type="button"
                                                        @click="item.cantidad = (parseInt(item.cantidad) || 1) + 1"
                                                        class="w-6 h-6 flex items-center justify-center text-blue-600 hover:bg-blue-50">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            <span class="text-xs font-bold text-blue-700 w-16 text-right">$<span x-text="formatNumber(calcularSubtotalMaterial(index))"></span></span>

                                            <button type="button" @click="removeMaterial(index)" class="p-1 text-red-400 hover:text-red-600 hover:bg-red-50 rounded">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>

                    <input type="hidden" name="materiales_data" :value="JSON.stringify(selectedMateriales.filter(m => m.material_id))">
                </div>
                
                {{-- Costos de producción --}}
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-4 text-sm">Costos de Producción</h3>
                    
                    {{-- Ingredientes (automático) --}}
                    <div class="flex items-center justify-between py-2 border-b border-cream-100">
                        <span class="text-gray-600 text-sm flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-pink-500"></span>
                            Ingredientes
                        </span>
                        <span class="font-mono font-semibold text-gray-800">$<span x-text="formatNumber(calcularCostoIngredientes())"></span></span>
                    </div>
                    
                    {{-- Materiales de Empaque --}}
                    <div class="flex items-center justify-between py-2 border-b border-cream-100" x-show="calcularCostoMateriales() > 0">
                        <span class="text-gray-600 text-sm flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-cyan-500"></span>
                            Materiales
                        </span>
                        <span class="font-mono font-semibold text-cyan-600">$<span x-text="formatNumber(calcularCostoMateriales())"></span></span>
                    </div>
                    
                    {{-- Mano de obra --}}
                    <div class="flex items-center justify-between py-2 border-b border-cream-100">
                        <span class="text-gray-600 text-sm flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                            Mano de obra
                        </span>
                        <div class="relative w-28">
                            <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-400 text-xs">$</span>
                            <input type="hidden" name="costo_mano_obra" :value="costos.manoObra">
                            <input type="text"
                                   :value="costos.manoObra ? formatMiles(costos.manoObra) : ''"
                                   @input="costos.manoObra = parseMiles($event.target.value)"
                                   class="w-full pl-5 pr-2 py-1.5 text-right font-mono font-semibold text-sm rounded-lg border border-cream-300 focus:border-fuchsia-500 focus:ring-1 focus:ring-fuchsia-500"
                                   placeholder="0"
                                   inputmode="numeric">
                        </div>
                    </div>
                    
                    {{-- Servicios --}}
                    <div class="py-2 border-b border-cream-100">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 text-sm flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                                Servicios
                            </span>
                            <div class="relative w-28">
                                <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-400 text-xs">$</span>
                                <input type="hidden" name="costo_servicios" :value="costos.servicios">
                                <input type="text"
                                       :value="costos.servicios ? formatMiles(costos.servicios) : ''"
                                       @input="costos.servicios = parseMiles($event.target.value); serviciosManual = true"
                                       class="w-full pl-5 pr-2 py-1.5 text-right font-mono font-semibold text-sm rounded-lg border border-cream-300 focus:border-fuchsia-500 focus:ring-1 focus:ring-fuchsia-500"
                                       :class="!serviciosManual && costoHoraCocina > 0 ? 'bg-yellow-50 border-yellow-300' : ''"
                                       placeholder="0"
                                       inputmode="numeric">
                            </div>
                        </div>
                        @if($costoHoraCocina > 0)
                        <div class="mt-1 flex items-center justify-between text-xs" x-show="tiempoTotal > 0">
                            <span class="text-yellow-600">
                                <span x-text="tiempoTotal + ' min × ${{ number_format($costoHoraCocina, 0) }}/h'"></span>
                            </span>
                            <button type="button" 
                                    x-show="serviciosManual"
                                    @click="serviciosManual = false; calcularServiciosAuto()"
                                    class="text-yellow-600 hover:text-yellow-700 underline text-xs">
                                Auto
                            </button>
                        </div>
                        @endif
                    </div>
                    
                    {{-- Otros --}}
                    <div class="flex items-center justify-between py-2 border-b border-cream-100">
                        <span class="text-gray-600 text-sm flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                            Otros
                        </span>
                        <div class="relative w-28">
                            <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-400 text-xs">$</span>
                            <input type="hidden" name="costo_otros" :value="costos.otros">
                            <input type="text"
                                   :value="costos.otros ? formatMiles(costos.otros) : ''"
                                   @input="costos.otros = parseMiles($event.target.value)"
                                   class="w-full pl-5 pr-2 py-1.5 text-right font-mono font-semibold text-sm rounded-lg border border-cream-300 focus:border-fuchsia-500 focus:ring-1 focus:ring-fuchsia-500"
                                   placeholder="0"
                                   inputmode="numeric">
                        </div>
                    </div>
                    
                    {{-- Overhead --}}
                    @if($overhead > 0)
                    <div class="flex items-center justify-between py-2 bg-emerald-50 -mx-4 px-4 rounded-lg mt-2">
                        <span class="text-emerald-700 text-sm flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                            <span>
                                Overhead
                                <span class="text-xs text-emerald-600 block">${{ number_format($totalGastosFijos, 0) }} ÷ {{ $productosEstimados }}</span>
                            </span>
                        </span>
                        <span class="font-mono font-semibold text-emerald-700">+${{ number_format($overhead, 0) }}</span>
                    </div>
                    @else
                    <a href="{{ route('gastos-fijos.create') }}" class="block mt-2 p-3 bg-amber-50 rounded-lg text-center hover:bg-amber-100 transition-colors">
                        <p class="text-amber-700 text-sm font-medium">Sin gastos fijos</p>
                        <p class="text-amber-600 text-xs">Agregar para ver ganancia real →</p>
                    </a>
                    @endif
                </div>
                
                {{-- Precio y Ganancia --}}
                <div class="card overflow-hidden">
                    <div class="p-4 border-b border-cream-100 bg-gradient-to-b from-cream-50 to-white">
                        <label class="text-xs font-medium text-gray-500 mb-3 block text-center uppercase tracking-wider">Precio de Venta</label>
                        <div class="relative max-w-xs mx-auto">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl font-medium">$</span>
                            <input type="hidden" name="precio_venta" :value="precioVenta">
                            <input type="text"
                                   :value="precioVenta ? formatMiles(precioVenta) : ''"
                                   @input="precioVenta = parseMiles($event.target.value)"
                                   class="w-full pl-10 pr-4 py-3 text-center text-2xl font-mono font-bold text-gray-800 rounded-xl border-2 border-cream-300 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/20 bg-white"
                                   placeholder="0"
                                   inputmode="numeric"
                                   required>
                        </div>
                    </div>
                    
                    {{-- Análisis de ganancia --}}
                    <div class="p-4" :class="calcularGanancia() >= 0 ? 'bg-gradient-to-b from-green-50 to-white' : 'bg-gradient-to-b from-red-50 to-white'">
                        <div class="grid grid-cols-2 gap-3 text-center">
                            <div class="p-3 rounded-xl" :class="calcularGanancia() >= 0 ? 'bg-green-100' : 'bg-red-100'">
                                <p class="text-xs text-gray-600 mb-1">Ganancia</p>
                                <p class="text-2xl font-bold" :class="calcularGanancia() >= 0 ? 'text-green-600' : 'text-red-600'">
                                    <span x-text="calcularGanancia() >= 0 ? '+$' : '-$'"></span><span x-text="formatNumber(Math.abs(calcularGanancia()))"></span>
                                </p>
                            </div>
                            <div class="p-3 rounded-xl" :class="calcularMargen() >= 30 ? 'bg-green-100' : (calcularMargen() >= 15 ? 'bg-amber-100' : 'bg-red-100')">
                                <p class="text-xs text-gray-600 mb-1">Margen</p>
                                <p class="text-2xl font-bold" :class="calcularMargen() >= 30 ? 'text-green-600' : (calcularMargen() >= 15 ? 'text-amber-600' : 'text-red-600')">
                                    <span x-text="calcularMargen().toFixed(1)"></span>%
                                </p>
                            </div>
                        </div>
                        
                        {{-- Indicador --}}
                        <div class="mt-3 p-2 rounded-lg text-center text-sm font-medium"
                             :class="calcularMargen() >= 30 ? 'bg-green-200 text-green-800' : (calcularMargen() >= 15 ? 'bg-amber-200 text-amber-800' : 'bg-red-200 text-red-800')">
                            <span x-text="calcularMargen() >= 30 ? '¡Excelente!' : (calcularMargen() >= 15 ? 'Aceptable' : 'Margen bajo')"></span>
                        </div>
                    </div>
                </div>
                
                {{-- Calculadora rápida --}}
                <div class="card card-body bg-gradient-to-b from-slate-50 to-white">
                    <h3 class="font-semibold text-gray-700 mb-3 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        Aplicar margen
                    </h3>
                    <div class="grid grid-cols-4 gap-2">
                        <button type="button" @click="margenSeleccionado = 20; precioVenta = calcularPrecioSugerido(20)" :class="margenSeleccionado == 20 ? 'bg-rose-500 text-white shadow-md shadow-rose-300/50 scale-105 ring-2 ring-rose-400 ring-offset-1' : 'bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-700'" class="py-3 text-sm rounded-xl font-bold transition-all duration-200">20%</button>
                        <button type="button" @click="margenSeleccionado = 30; precioVenta = calcularPrecioSugerido(30)" :class="margenSeleccionado == 30 ? 'bg-amber-500 text-white shadow-md shadow-amber-300/50 scale-105 ring-2 ring-amber-400 ring-offset-1' : 'bg-amber-50 border border-amber-200 hover:bg-amber-100 text-amber-700'" class="py-3 text-sm rounded-xl font-bold transition-all duration-200">30%</button>
                        <button type="button" @click="margenSeleccionado = 40; precioVenta = calcularPrecioSugerido(40)" :class="margenSeleccionado == 40 ? 'bg-sky-500 text-white shadow-md shadow-sky-300/50 scale-105 ring-2 ring-sky-400 ring-offset-1' : 'bg-sky-50 border border-sky-200 hover:bg-sky-100 text-sky-700'" class="py-3 text-sm rounded-xl font-bold transition-all duration-200">40%</button>
                        <button type="button" @click="margenSeleccionado = 50; precioVenta = calcularPrecioSugerido(50)" :class="margenSeleccionado == 50 ? 'bg-emerald-500 text-white shadow-md shadow-emerald-300/50 scale-105 ring-2 ring-emerald-400 ring-offset-1' : 'bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700'" class="py-3 text-sm rounded-xl font-bold transition-all duration-200">50%</button>
                    </div>
                    <input type="hidden" name="margen_objetivo" :value="margenSeleccionado">
                    <p class="text-xs text-gray-400 mt-2 text-center">Recomendado: 30% mínimo</p>
                    
                    <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl p-3 text-center border border-amber-100 mt-3">
                        <p class="text-xs text-gray-500">Precio sugerido para <span class="font-semibold text-amber-600" x-text="margenSeleccionado"></span>%</p>
                        <p class="text-2xl font-bold text-amber-600 mt-1">$<span x-text="formatNumber(calcularPrecioSugerido(margenSeleccionado))"></span></p>
                        <p class="text-xs text-gray-400">Ganancia: <span class="text-emerald-600 font-medium">$<span x-text="formatNumber(calcularPrecioSugerido(margenSeleccionado) - calcularCostoTotalConOverhead())"></span></span></p>
                    </div>
                </div>
                
                {{-- Botones de acción --}}
                <div class="card card-body space-y-3">
                    <button type="submit" class="btn btn-primary w-full py-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Guardar Cambios
                    </button>
                    <a href="{{ route('recetas.show', $receta) }}" class="btn btn-secondary w-full">Cancelar</a>
                </div>
            </div>
            
            <div class="space-y-6 lg-main-col lg:col-span-2 lg:order-1">
                <div class="card card-body space-y-4">
                    <h3 class="font-semibold text-pastry-dark">Información Básica</h3>

                    <div>
                        <label class="form-label">Imagen</label>
                        <div class="space-y-3">
                            <div x-show="imagePreview" class="relative">
                                <img :src="imagePreview" class="w-full h-72 sm:h-80 object-cover rounded-xl border-2 border-cream-200">
                            </div>
                            <div class="relative">
                                <input type="file" 
                                       name="imagen" 
                                       accept="image/*" 
                                       class="form-input file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100"
                                       @change="previewImage($event)">
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $receta->nombre) }}" class="form-input" required>
                    </div>
                    
                    <div>
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" rows="3" class="form-input">{{ old('descripcion', $receta->descripcion) }}</textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Tiempo preparación (min)</label>
                            <input type="number" name="tiempo_preparacion" value="{{ old('tiempo_preparacion', $receta->getOriginal('tiempo_preparacion')) }}" min="0" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Tiempo total (min)</label>
                            <input type="number" name="tiempo_total" value="{{ old('tiempo_total', $receta->getOriginal('tiempo_total')) }}" min="0" class="form-input">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Rendimiento *</label>
                            <input type="number" name="rendimiento_cantidad" value="{{ old('rendimiento_cantidad', $receta->getOriginal('rendimiento_cantidad') ?? 1) }}" min="1" step="0.1" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Unidad *</label>
                            @php $unidad = $receta->getOriginal('rendimiento_unidad'); @endphp
                            <select name="rendimiento_unidad" class="form-select" required>
                                <option value="unidad" {{ $unidad == 'unidad' ? 'selected' : '' }}>Unidad(es)</option>
                                <option value="porcion" {{ $unidad == 'porcion' ? 'selected' : '' }}>Porción(es)</option>
                                <option value="kg" {{ $unidad == 'kg' ? 'selected' : '' }}>Kilogramo(s)</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-4">Ingredientes</h3>
                    
                    <div class="space-y-3">
                        <template x-for="(item, index) in selectedIngredientes" :key="index">
                            <div class="flex gap-3 items-end p-3 bg-cream-50 rounded-xl">
                                <div class="flex-1">
                                    <label class="form-label text-xs">Ingrediente</label>
                                    <div class="relative"
                                         x-data="{ open: false, search: '' }"
                                         x-init="search = item.ingrediente_id ? (ingredientes.find(i => String(i.id) === String(item.ingrediente_id))?.nombre ?? '') : ''"
                                         @click.outside="open = false">
                                        <div class="relative">
                                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                            <input type="text"
                                                   x-model="search"
                                                   @focus="open = true"
                                                   @input="open = true"
                                                   placeholder="Buscar ingrediente..."
                                                   class="form-input pl-9 pr-8"
                                                   autocomplete="off">
                                            <button type="button" @click="open = !open" class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-gray-600">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </button>
                                        </div>
                                        <div x-show="open" x-cloak
                                             class="absolute z-50 w-full mt-1 bg-white border border-cream-200 rounded-xl shadow-xl max-h-64 overflow-y-auto">
                                            <template x-for="ing in ingredientes.filter(i => !search || i.nombre.toLowerCase().includes(search.toLowerCase()))" :key="ing.id">
                                                <button type="button"
                                                        @click="item.ingrediente_id = String(ing.id); updateUnidades(index); search = ing.nombre; open = false"
                                                        :class="String(item.ingrediente_id) == String(ing.id) ? 'bg-fuchsia-50 border-l-4 border-fuchsia-400' : 'hover:bg-gray-50 border-l-4 border-transparent'"
                                                        class="w-full text-left px-3 py-2.5 border-b border-gray-100 last:border-0 transition-colors">
                                                    <div class="flex items-start justify-between gap-3">
                                                        <div class="flex items-start gap-2.5 min-w-0">
                                                            <div class="w-8 h-8 rounded-lg bg-fuchsia-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                                                <span class="text-xs font-bold text-fuchsia-700"
                                                                      x-text="ing.nombre.substring(0,2).toUpperCase()"></span>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="font-semibold text-sm text-gray-800 leading-tight" x-text="ing.nombre"></p>
                                                                <div class="flex items-center gap-1.5 mt-1 flex-wrap">
                                                                    <template x-if="ing.marca">
                                                                        <span class="inline-flex items-center gap-1 text-xs text-fuchsia-600">
                                                                            <span>🏷</span>
                                                                            <span x-text="ing.marca"></span>
                                                                        </span>
                                                                    </template>
                                                                    <template x-if="ing.lugar_compra">
                                                                        <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                                                                            <span>📍</span>
                                                                            <span x-text="ing.lugar_compra"></span>
                                                                        </span>
                                                                    </template>
                                                                    <span class="inline-flex items-center gap-1 text-xs text-gray-400">
                                                                        <span>⚖️</span>
                                                                        <span x-text="ing.unidad_base"></span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-shrink-0 text-right">
                                                            <span class="text-sm font-bold text-green-600" x-text="'$' + parseFloat(ing.costo_base).toLocaleString('es-CO', {minimumFractionDigits:2, maximumFractionDigits:2})"></span>
                                                            <p class="text-xs text-gray-400" x-text="'/' + ing.unidad_base"></p>
                                                        </div>
                                                    </div>
                                                </button>
                                            </template>
                                            <div x-show="ingredientes.filter(i => !search || i.nombre.toLowerCase().includes(search.toLowerCase())).length === 0"
                                                 class="px-4 py-4 text-sm text-gray-400 text-center">
                                                Sin resultados para "<span x-text="search"></span>"
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-24">
                                    <label class="form-label text-xs">Cantidad</label>
                                    <input type="number" x-model="item.cantidad" step="0.01" min="0" class="form-input">
                                </div>
                                <div class="w-28">
                                    <label class="form-label text-xs">Unidad</label>
                                    <select x-model="item.unidad" class="form-select">
                                        <template x-for="u in item.unidades" :key="u">
                                            <option :value="u" :selected="u === item.unidad" x-text="u"></option>
                                        </template>
                                    </select>
                                </div>
                                <button type="button" @click="removeIngrediente(index)" class="p-2 text-red-500 hover:bg-red-100 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>
                    
                    <button type="button" @click="addIngrediente()" class="btn btn-secondary mt-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar Ingrediente
                    </button>
                    
                    <input type="hidden" name="ingredientes_data" :value="JSON.stringify(selectedIngredientes)">

                    {{-- Preparaciones Base --}}
                    <div class="mt-5" x-show="preparaciones.length > 0 || selectedPreparaciones.length > 0">
                        {{-- Divider --}}
                        <div class="flex items-center gap-3 mb-4">
                            <div class="flex-1 h-px bg-violet-200"></div>
                            <span class="flex items-center gap-1.5 px-3 py-1 bg-violet-600 text-white text-xs font-bold rounded-full tracking-wide shadow-sm">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                PREP
                            </span>
                            <div class="flex-1 h-px bg-violet-200"></div>
                        </div>
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <p class="text-sm font-semibold text-gray-700 leading-tight">Preparaciones Base</p>
                                <p class="text-xs text-gray-400 mt-0.5">Cremas, rellenos u otras bases por lote</p>
                            </div>
                            <span x-show="selectedPreparaciones.length > 0"
                                  class="text-xs font-semibold text-violet-700 bg-violet-50 border border-violet-200 px-2.5 py-1 rounded-full"
                                  x-text="'Total: $' + formatNumber(calcularCostoTotalPreparaciones())"></span>
                        </div>

                        <div class="space-y-2">
                            <template x-for="(item, index) in selectedPreparaciones" :key="index">
                                <div class="rounded-xl border border-violet-200 bg-white overflow-hidden shadow-sm">

                                    {{-- Fila principal: selector + botón eliminar --}}
                                    <div class="flex items-center gap-3 px-3 py-2.5 bg-gradient-to-r from-violet-50 to-white border-b border-violet-100">
                                        <span class="text-xs font-bold text-violet-400 w-5 text-center flex-shrink-0"
                                              x-text="index + 1"></span>
                                        <select x-model="item.preparacion_id"
                                                x-init="$nextTick(() => { if(item.preparacion_id) $el.value = String(item.preparacion_id) })"
                                                @change="onPreparacionChange(index)"
                                                class="flex-1 text-sm border-0 bg-transparent text-pastry-dark font-medium focus:ring-0 focus:outline-none cursor-pointer py-0">
                                            <option value="">— Seleccioná una preparación —</option>
                                            <template x-for="prep in preparaciones" :key="prep.id">
                                                <option :value="prep.id.toString()" x-text="prep.nombre"></option>
                                            </template>
                                        </select>
                                        <button type="button" @click="removePreparacion(index)"
                                                class="flex-shrink-0 w-6 h-6 flex items-center justify-center text-gray-300 hover:text-red-400 hover:bg-red-50 rounded-full transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>

                                    {{-- Detalle: stats + cantidad --}}
                                    <template x-if="item.preparacion_id">
                                        <div class="px-3 py-2.5 flex items-center gap-3 flex-wrap">
                                            <div class="flex items-center gap-1.5 flex-wrap flex-1">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded-md">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                                                    <span x-text="parseFloat(getPreparacion(item.preparacion_id)?.rendimiento_cantidad) + getPreparacion(item.preparacion_id)?.rendimiento_unidad"></span>
                                                </span>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-50 text-amber-700 text-xs rounded-md font-medium">
                                                    <span x-text="'$' + formatNumber(getPreparacion(item.preparacion_id)?.costo_total)"></span>
                                                </span>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-violet-50 text-violet-700 text-xs rounded-md font-medium">
                                                    <span x-text="'$' + formatNumber(getPreparacion(item.preparacion_id)?.costo_por_unidad)"></span>
                                                    /<span x-text="getPreparacion(item.preparacion_id)?.rendimiento_unidad"></span>
                                                </span>
                                            </div>
                                            <div class="flex items-center gap-2 flex-shrink-0">
                                                <input type="number" x-model="item.cantidad" step="0.001" min="0"
                                                       class="form-input w-24 text-sm text-center"
                                                       placeholder="0">
                                                <select x-model="item.unidad" class="form-select w-24 text-sm">
                                                    <template x-for="u in getUnidadesCompatibles(getPreparacion(item.preparacion_id)?.rendimiento_unidad)" :key="u">
                                                        <option :value="u" x-text="u"></option>
                                                    </template>
                                                </select>
                                            </div>
                                        </div>
                                    </template>

                                    {{-- Barra de costo --}}
                                    <template x-if="item.preparacion_id && item.cantidad > 0">
                                        <div class="px-3 py-1.5 bg-violet-50 border-t border-violet-100 flex items-center justify-between">
                                            <span class="text-xs text-gray-400"
                                                  x-text="getPorcentajeLote(index) + '% del lote'"></span>
                                            <span class="text-xs font-semibold text-violet-700"
                                                  x-text="'$' + formatNumber(calcularCostoPreparacion(index))"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <button type="button" @click="addPreparacion()"
                                class="mt-3 flex items-center gap-1.5 text-sm text-violet-600 hover:text-violet-800 font-medium py-1.5 px-3 rounded-lg hover:bg-violet-50 transition-colors border border-dashed border-violet-300 hover:border-violet-400 w-full justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            Agregar preparación
                        </button>

                        <input type="hidden" name="preparaciones_data" :value="JSON.stringify(selectedPreparaciones)">
                    </div>
                </div>

                <div class="card card-body">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-pastry-dark">Pasos de Preparación</h3>
                        <span class="text-xs text-gray-400">Arrastra o usa las flechas para reordenar</span>
                    </div>
                    
                    <div class="space-y-3">
                        <template x-for="(paso, index) in pasos" :key="index">
                            <div class="flex gap-3 items-center p-3 rounded-xl bg-white/70 border border-cream-200 transition-all duration-150"
                                 draggable="true"
                                 @dragstart="onPasoDragStart(index, $event)"
                                 @dragover.prevent="onPasoDragOver(index)"
                                 @dragleave="if (dragOverPasoIndex === index) dragOverPasoIndex = null"
                                 @drop.prevent="onPasoDrop(index)"
                                 @dragend="onPasoDragEnd()"
                                 :class="{
                                     'opacity-50 bg-cream-100': draggedPasoIndex === index,
                                     'ring-2 ring-brand-400 bg-brand-50/50 border-brand-300': dragOverPasoIndex === index && draggedPasoIndex !== index
                                 }">
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <span class="cursor-grab active:cursor-grabbing text-gray-400 hover:text-brand-600 p-1 rounded-lg hover:bg-brand-50 transition-colors" title="Arrastrar para reordenar">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M7 4a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 13a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3z"/>
                                        </svg>
                                    </span>
                                    <div class="w-7 h-7 bg-brand-600 text-white rounded-full flex items-center justify-center text-xs font-bold shadow-sm" x-text="index + 1"></div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <textarea x-model="paso.descripcion" rows="2" class="form-input !py-2 text-sm leading-snug resize-none" placeholder="Describe el paso..."></textarea>
                                </div>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    <div class="relative w-20">
                                        <input type="number" x-model="paso.tiempo_estimado" min="0" class="form-input !py-1.5 !pr-8 text-sm text-center" placeholder="0">
                                        <span class="absolute right-2 top-1/2 -translate-y-1/2 text-[11px] font-medium text-gray-400 pointer-events-none">min</span>
                                    </div>
                                    <div class="flex flex-col border border-cream-200 rounded-lg bg-cream-50/70 overflow-hidden">
                                        <button type="button" @click="movePaso(index, index - 1)" :disabled="index === 0"
                                                class="px-1.5 py-0.5 text-gray-500 hover:text-brand-600 hover:bg-brand-50 disabled:opacity-25 disabled:pointer-events-none transition-colors"
                                                title="Subir paso">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 15l7-7 7 7"/>
                                            </svg>
                                        </button>
                                        <button type="button" @click="movePaso(index, index + 1)" :disabled="index === pasos.length - 1"
                                                class="px-1.5 py-0.5 text-gray-500 hover:text-brand-600 hover:bg-brand-50 border-t border-cream-200 disabled:opacity-25 disabled:pointer-events-none transition-colors"
                                                title="Bajar paso">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <button type="button" @click="pasos.splice(index, 1)" class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Eliminar paso">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <button type="button" @click="pasos.push({ descripcion: '', tiempo_estimado: null })" class="btn btn-secondary mt-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar Paso
                    </button>
                    
                    <input type="hidden" name="pasos_data" :value="JSON.stringify(pasos)">
                </div>
            </div>
        </div>
    </form>
    
    @push('scripts')
    <script>
        function recetaEditForm(ingredientes, materiales, initialIngredientes, initialMateriales, initialPasos, existingImage, overhead, costoManoObra, costoServicios, costoOtros, precioVentaInicial, margenObjetivoInicial, costoHoraCocina, tiempoTotalInicial, preparaciones) {
            return {
                ingredientes: ingredientes,
                materiales: materiales,
                selectedIngredientes: initialIngredientes,
                selectedMateriales: initialMateriales,
                pasos: initialPasos,
                draggedPasoIndex: null,
                dragOverPasoIndex: null,
                movePaso(fromIndex, toIndex) {
                    if (toIndex < 0 || toIndex >= this.pasos.length || fromIndex === toIndex) return;
                    const [moved] = this.pasos.splice(fromIndex, 1);
                    this.pasos.splice(toIndex, 0, moved);
                },
                onPasoDragStart(index, e) {
                    this.draggedPasoIndex = index;
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/plain', String(index));
                },
                onPasoDragOver(index) {
                    if (this.draggedPasoIndex !== null && this.draggedPasoIndex !== index) {
                        this.dragOverPasoIndex = index;
                    }
                },
                onPasoDrop(index) {
                    if (this.draggedPasoIndex !== null && this.draggedPasoIndex !== index) {
                        this.movePaso(this.draggedPasoIndex, index);
                    }
                    this.draggedPasoIndex = null;
                    this.dragOverPasoIndex = null;
                },
                onPasoDragEnd() {
                    this.draggedPasoIndex = null;
                    this.dragOverPasoIndex = null;
                },
                imagePreview: existingImage || null,
                overhead: overhead,
                costoHoraCocina: costoHoraCocina || 0,
                tiempoTotal: tiempoTotalInicial || 0,
                serviciosManual: costoServicios > 0,
                preparaciones: preparaciones,
                selectedPreparaciones: {{ Js::from($receta->preparaciones->map(fn($p) => [
                    'preparacion_id' => (string) $p->id,
                    'cantidad' => (float) $p->pivot->cantidad,
                    'unidad' => $p->pivot->unidad,
                ])) }},
                costos: {
                    manoObra: costoManoObra || 0,
                    servicios: costoServicios || 0,
                    otros: costoOtros || 0
                },
                precioVenta: precioVentaInicial || 0,
                margenSeleccionado: margenObjetivoInicial || 30,
                
                calcularServiciosAuto() {
                    if (this.costoHoraCocina > 0 && this.tiempoTotal > 0) {
                        this.costos.servicios = Math.round((this.tiempoTotal / 60) * this.costoHoraCocina);
                    }
                },
                
                formatNumber(num) {
                    return Math.round(num).toLocaleString('es-CO');
                },
                
                addIngrediente() {
                    this.selectedIngredientes.push({ ingrediente_id: '', cantidad: '', unidad: '', unidades: [] });
                },
                
                removeIngrediente(index) {
                    this.selectedIngredientes.splice(index, 1);
                    if (this.selectedIngredientes.length === 0) {
                        this.addIngrediente();
                    }
                },

                addMaterial() {
                    this.selectedMateriales.push({ material_id: '', cantidad: 1 });
                },
                
                removeMaterial(index) {
                    this.selectedMateriales.splice(index, 1);
                },

                quickAddMaterial(materialId) {
                    const existingIndex = this.selectedMateriales.findIndex(m => String(m.material_id) === String(materialId));
                    if (existingIndex >= 0) {
                        this.selectedMateriales[existingIndex].cantidad = (parseInt(this.selectedMateriales[existingIndex].cantidad) || 1) + 1;
                    } else {
                        this.selectedMateriales.push({ material_id: materialId, cantidad: 1 });
                    }
                },

                isMaterialSelected(materialId) {
                    return this.selectedMateriales.some(m => String(m.material_id) === String(materialId));
                },

                getMaterialCantidad(materialId) {
                    const item = this.selectedMateriales.find(m => String(m.material_id) === String(materialId));
                    return item ? item.cantidad : 0;
                },

                getMaterialNombre(materialId) {
                    const mat = this.materiales.find(m => String(m.id) === String(materialId));
                    return mat ? mat.nombre : '';
                },

                getMaterialCosto(materialId) {
                    const mat = this.materiales.find(m => String(m.id) === String(materialId));
                    return mat ? parseFloat(mat.costo) : 0;
                },

                calcularSubtotalMaterial(index) {
                    const item = this.selectedMateriales[index];
                    if (!item.material_id || !item.cantidad) return 0;
                    const mat = this.materiales.find(m => String(m.id) === String(item.material_id));
                    if (!mat) return 0;
                    return parseFloat(mat.costo) * parseFloat(item.cantidad);
                },

                calcularCostoMateriales() {
                    let total = 0;
                    this.selectedMateriales.forEach((item, index) => {
                        total += this.calcularSubtotalMaterial(index);
                    });
                    return total;
                },
                
                updateUnidades(index) {
                    const ing = this.ingredientes.find(i => i.id == this.selectedIngredientes[index].ingrediente_id);
                    if (ing) {
                        let unidades = [ing.unidad_base];
                        if (ing.factor_conversiones) {
                            ing.factor_conversiones.forEach(f => {
                                if (!unidades.includes(f.unidad_destino)) {
                                    unidades.push(f.unidad_destino);
                                }
                            });
                        }
                        this.selectedIngredientes[index].unidades = unidades;
                        this.selectedIngredientes[index].unidad = ing.unidad_base;
                    }
                },
                
                calcularCostoIngredientes() {
                    let total = 0;
                    this.selectedIngredientes.forEach(item => {
                        if (item.ingrediente_id && item.cantidad) {
                            const ing = this.ingredientes.find(i => i.id == item.ingrediente_id);
                            if (ing) {
                                let costoUnitario = parseFloat(ing.costo_base) || 0;
                                if (item.unidad && item.unidad !== ing.unidad_base && ing.factor_conversiones) {
                                    const factor = ing.factor_conversiones.find(f => f.unidad_destino === item.unidad);
                                    if (factor) {
                                        costoUnitario = costoUnitario / parseFloat(factor.factor);
                                    }
                                }
                                total += costoUnitario * parseFloat(item.cantidad);
                            }
                        }
                    });
                    return total;
                },
                
                prepABase: {
                    'g':1,'gr':1,'gramo':1,'gramos':1,
                    'kg':1000,'kilo':1000,'kilos':1000,'kilogramo':1000,'kilogramos':1000,
                    'mg':0.001,
                    'ml':1,'cc':1,
                    'l':1000,'lt':1000,'litro':1000,'litros':1000,
                },

                addPreparacion() {
                    this.selectedPreparaciones.push({ preparacion_id: '', cantidad: '', unidad: '' });
                },

                removePreparacion(index) {
                    this.selectedPreparaciones.splice(index, 1);
                },

                getPreparacion(id) {
                    return this.preparaciones.find(p => p.id.toString() === id.toString()) ?? null;
                },

                onPreparacionChange(index) {
                    const prep = this.getPreparacion(this.selectedPreparaciones[index].preparacion_id);
                    this.selectedPreparaciones[index].unidad = prep ? prep.rendimiento_unidad : '';
                },

                getUnidadesCompatibles(rendimientoUnidad) {
                    const u = (rendimientoUnidad || '').toLowerCase();
                    const pesos = ['g','gr','gramo','gramos','kg','kilo','kilos','kilogramo','kilogramos','mg'];
                    const vol   = ['ml','cc','l','lt','litro','litros'];
                    if (pesos.includes(u)) return ['g', 'kg'];
                    if (vol.includes(u))  return ['ml', 'l'];
                    return [rendimientoUnidad];
                },

                calcularCostoPreparacion(index) {
                    const item = this.selectedPreparaciones[index];
                    if (!item.preparacion_id || !item.cantidad) return 0;
                    const prep = this.getPreparacion(item.preparacion_id);
                    if (!prep) return 0;
                    const fUsada = this.prepABase[(item.unidad || '').toLowerCase()] ?? 1;
                    const fRend  = this.prepABase[(prep.rendimiento_unidad || '').toLowerCase()] ?? 1;
                    const cantBase = parseFloat(item.cantidad) * fUsada;
                    const rendBase = parseFloat(prep.rendimiento_cantidad) * fRend;
                    if (rendBase <= 0) return 0;
                    return (cantBase / rendBase) * parseFloat(prep.costo_total);
                },

                getPorcentajeLote(index) {
                    const item = this.selectedPreparaciones[index];
                    if (!item.preparacion_id || !item.cantidad) return '0.0';
                    const prep = this.getPreparacion(item.preparacion_id);
                    if (!prep) return '0.0';
                    const fUsada = this.prepABase[(item.unidad || '').toLowerCase()] ?? 1;
                    const fRend  = this.prepABase[(prep.rendimiento_unidad || '').toLowerCase()] ?? 1;
                    const cantBase = parseFloat(item.cantidad) * fUsada;
                    const rendBase = parseFloat(prep.rendimiento_cantidad) * fRend;
                    if (rendBase <= 0) return '0.0';
                    return ((cantBase / rendBase) * 100).toFixed(1);
                },

                calcularCostoTotalPreparaciones() {
                    return this.selectedPreparaciones.reduce((sum, _, i) => sum + this.calcularCostoPreparacion(i), 0);
                },

                calcularCostoProduccion() {
                    return this.calcularCostoIngredientes() +
                           this.calcularCostoMateriales() +
                           this.calcularCostoTotalPreparaciones() +
                           (parseInt(this.costos.manoObra) || 0) +
                           (parseInt(this.costos.servicios) || 0) +
                           (parseInt(this.costos.otros) || 0);
                },
                
                calcularCostoTotalConOverhead() {
                    return this.calcularCostoProduccion() + this.overhead;
                },
                
                calcularGanancia() {
                    return (parseInt(this.precioVenta) || 0) - this.calcularCostoTotalConOverhead();
                },

                // Ganancia como % sobre el costo (markup): "cuánto gano sobre lo que invertí"
                calcularMargen() {
                    const costo = this.calcularCostoTotalConOverhead();
                    if (costo <= 0) return 0;
                    return (this.calcularGanancia() / costo) * 100;
                },

                // Precio sugerido con markup sobre costo: precio = costo × (1 + ganancia%)
                calcularPrecioSugerido(margenDeseado) {
                    const costo = this.calcularCostoTotalConOverhead();
                    return Math.round(costo * (1 + margenDeseado / 100));
                },
                
                getPorcentaje(tipo) {
                    const total = this.calcularCostoTotalConOverhead();
                    if (total <= 0) return 0;
                    
                    const valores = {
                        ingredientes: this.calcularCostoIngredientes(),
                        manoObra: parseInt(this.costos.manoObra) || 0,
                        servicios: parseInt(this.costos.servicios) || 0,
                        otros: parseInt(this.costos.otros) || 0,
                        overhead: this.overhead
                    };
                    
                    return (valores[tipo] / total) * 100;
                },
                
                previewImage(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.imagePreview = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
