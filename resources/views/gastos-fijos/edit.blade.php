<x-app-layout>
    <x-slot name="title">Editar Gasto Fijo</x-slot>
    
    @php
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
    @endphp
    
    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('gastos-fijos.index', ['mes' => $gasto->mes, 'anio' => $gasto->anio]) }}" 
               class="p-2 rounded-xl bg-white border border-cream-200 hover:bg-cream-50 transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="page-title">Editar Gasto</h1>
                <p class="page-subtitle">{{ $gasto->nombre }} - {{ $meses[$gasto->mes] }} {{ $gasto->anio }}</p>
            </div>
        </div>
    </div>
    
    <div class="max-w-2xl">
        <div class="card">
            <form action="{{ route('gastos-fijos.update', $gasto) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="form-label">Nombre del gasto</label>
                    <input type="text" 
                           name="nombre" 
                           value="{{ old('nombre', $gasto->nombre) }}"
                           list="gastos-sugeridos"
                           class="form-input @error('nombre') border-red-500 @enderror" 
                           placeholder="Ej: Electricidad, Gas, Agua..."
                           required>
                    <datalist id="gastos-sugeridos">
                        @foreach(\App\Models\GastoFijo::SERVICIOS_COMUNES as $servicio)
                            <option value="{{ $servicio }}">
                        @endforeach
                    </datalist>
                    @error('nombre')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select @error('tipo') border-red-500 @enderror" required>
                        @foreach(\App\Models\GastoFijo::TIPOS as $valor => $etiqueta)
                            <option value="{{ $valor }}" {{ old('tipo', $gasto->tipo) == $valor ? 'selected' : '' }}>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                    @error('tipo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="form-label">Monto</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                        <input type="text"
                               name="monto"
                               value="{{ old('monto', intval($gasto->monto)) }}"
                               inputmode="numeric"
                               data-money
                               class="form-input pl-8 @error('monto') border-red-500 @enderror"
                               placeholder="0"
                               required>
                    </div>
                    @error('monto')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="form-label">Notas (opcional)</label>
                    <textarea name="notas" 
                              rows="3"
                              class="form-input @error('notas') border-red-500 @enderror" 
                              placeholder="Información adicional...">{{ old('notas', $gasto->notas) }}</textarea>
                    @error('notas')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex items-center gap-3">
                    <input type="checkbox" 
                           name="activo" 
                           id="activo"
                           value="1"
                           {{ old('activo', $gasto->activo) ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-cream-300 text-fuchsia-600 focus:ring-fuchsia-500">
                    <label for="activo" class="text-gray-700">Activo (incluir en cálculos)</label>
                </div>
                
                <div class="flex justify-end gap-3 pt-4 border-t border-cream-200">
                    <a href="{{ route('gastos-fijos.index', ['mes' => $gasto->mes, 'anio' => $gasto->anio]) }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Actualizar Gasto
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
