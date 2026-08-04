<x-app-layout>
    <x-slot name="title">Configuración de Costos</x-slot>
    
    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('gastos-fijos.index') }}" 
               class="p-2 rounded-xl bg-white border border-cream-200 hover:bg-cream-50 transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="page-title">Configuración de Costos</h1>
                <p class="page-subtitle">Configura los parámetros para calcular el overhead de tus productos</p>
            </div>
        </div>
    </div>
    
    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('gastos-fijos.configuracion.guardar') }}" method="POST" class="p-6 space-y-6">
                @csrf
                
                <div class="bg-violet-50 border border-violet-200 rounded-xl p-4 mb-6">
                    <div class="flex gap-3">
                        <svg class="w-6 h-6 text-violet-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h4 class="font-medium text-violet-900">¿Cómo funciona el cálculo?</h4>
                            <p class="text-sm text-violet-700 mt-1">
                                El overhead por producto se calcula dividiendo el total de gastos fijos mensuales entre la cantidad de productos que estimas vender. 
                                Este costo se sumará automáticamente al calcular el precio de tus recetas.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="form-label">Productos estimados por mes</label>
                    <input type="number" 
                           name="productos_mensuales_estimados" 
                           value="{{ old('productos_mensuales_estimados', auth()->user()->productos_mensuales_estimados ?? 50) }}"
                           min="1"
                           max="10000"
                           class="form-input @error('productos_mensuales_estimados') border-red-500 @enderror" 
                           required>
                    <p class="text-sm text-gray-500 mt-1">
                        ¿Cuántos productos (pasteles, postres, etc.) vendes aproximadamente al mes?
                    </p>
                    @error('productos_mensuales_estimados')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="form-label">Costo por hora de trabajo</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                        <input type="text"
                               name="costo_hora_trabajo"
                               value="{{ old('costo_hora_trabajo', intval(auth()->user()->costo_hora_trabajo ?? 10)) }}"
                               inputmode="numeric"
                               data-money
                               class="form-input pl-8 @error('costo_hora_trabajo') border-red-500 @enderror"
                               required>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">
                        ¿Cuánto valoras tu hora de trabajo? Se usará para calcular el costo de mano de obra.
                    </p>
                    @error('costo_hora_trabajo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                @php
                    $totalMensual = \App\Models\GastoFijo::totalMensual(auth()->id());
                    $productosEstimados = auth()->user()->productos_mensuales_estimados ?? 50;
                    $overheadActual = $productosEstimados > 0 ? $totalMensual / $productosEstimados : 0;
                @endphp
                
                <div class="bg-cream-50 rounded-xl p-4 border border-cream-200">
                    <h4 class="font-medium text-pastry-dark mb-3">Vista previa del cálculo</h4>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <p class="text-2xl font-bold text-emerald-600">${{ number_format($totalMensual, 2) }}</p>
                            <p class="text-xs text-gray-500 mt-1">Gastos Mensuales</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-violet-600">÷ {{ $productosEstimados }}</p>
                            <p class="text-xs text-gray-500 mt-1">Productos/mes</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-fuchsia-600">${{ number_format($overheadActual, 2) }}</p>
                            <p class="text-xs text-gray-500 mt-1">Overhead/producto</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end gap-3 pt-4 border-t border-cream-200">
                    <a href="{{ route('gastos-fijos.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Guardar Configuración
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
