<x-app-layout>
    <x-slot name="title">Nuevo Ingrediente</x-slot>
    
    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('ingredientes.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="page-title">Nuevo Ingrediente</h1>
                <p class="page-subtitle">Agrega un nuevo ingrediente a tu inventario</p>
            </div>
        </div>
    </div>
    
    <form action="{{ route('ingredientes.store') }}" method="POST" class="max-w-2xl">
        @csrf
        
        <div class="card">
            <div class="card-body space-y-6">
                {{-- Información básica --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="nombre" class="form-label">Nombre del ingrediente *</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" 
                               class="form-input @error('nombre') border-red-500 @enderror" required>
                        @error('nombre')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="costo_base" class="form-label">Costo base *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                            <input type="text" id="costo_base" name="costo_base" value="{{ old('costo_base') }}"
                                   inputmode="numeric" data-money class="form-input pl-8 @error('costo_base') border-red-500 @enderror" placeholder="0" required>
                        </div>
                        @error('costo_base')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="unidad_base" class="form-label">Unidad base *</label>
                        <select id="unidad_base" name="unidad_base" class="form-select @error('unidad_base') border-red-500 @enderror" required>
                            <option value="">Seleccionar...</option>
                            <option value="kg" {{ old('unidad_base') == 'kg' ? 'selected' : '' }}>Kilogramo (kg)</option>
                            <option value="g" {{ old('unidad_base') == 'g' ? 'selected' : '' }}>Gramo (g)</option>
                            <option value="l" {{ old('unidad_base') == 'l' ? 'selected' : '' }}>Litro (l)</option>
                            <option value="ml" {{ old('unidad_base') == 'ml' ? 'selected' : '' }}>Mililitro (ml)</option>
                            <option value="unidad" {{ old('unidad_base') == 'unidad' ? 'selected' : '' }}>Unidad</option>
                        </select>
                        @error('unidad_base')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="categoria" class="form-label">Categoría</label>
                        <select id="categoria" name="categoria" class="form-select">
                            <option value="">Sin categoría</option>
                            <option value="Lácteos" {{ old('categoria') == 'Lácteos' ? 'selected' : '' }}>Lácteos</option>
                            <option value="Harinas" {{ old('categoria') == 'Harinas' ? 'selected' : '' }}>Harinas</option>
                            <option value="Azúcares" {{ old('categoria') == 'Azúcares' ? 'selected' : '' }}>Azúcares</option>
                            <option value="Frutas" {{ old('categoria') == 'Frutas' ? 'selected' : '' }}>Frutas</option>
                            <option value="Chocolates" {{ old('categoria') == 'Chocolates' ? 'selected' : '' }}>Chocolates</option>
                            <option value="Especias" {{ old('categoria') == 'Especias' ? 'selected' : '' }}>Especias</option>
                            <option value="Otros" {{ old('categoria') == 'Otros' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="stock" class="form-label">Stock actual</label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock') }}" 
                               step="0.01" min="0" class="form-input">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea id="descripcion" name="descripcion" rows="3" class="form-input">{{ old('descripcion') }}</textarea>
                    </div>
                </div>
                
                {{-- Factores de conversión --}}
                <div x-data="{ factores: [{ unidad_destino: '', factor: '' }] }">
                    <h3 class="font-semibold text-pastry-dark mb-4">Factores de Conversión</h3>
                    <p class="text-sm text-gray-500 mb-4">Agrega conversiones de unidad (ej: 1 kg = 1000 g, factor = 1000)</p>
                    
                    <template x-for="(factor, index) in factores" :key="index">
                        <div class="flex gap-4 mb-3">
                            <div class="flex-1">
                                <select :name="'factores['+index+'][unidad_destino]'" x-model="factor.unidad_destino" class="form-select">
                                    <option value="">Unidad destino</option>
                                    <option value="kg">Kilogramo (kg)</option>
                                    <option value="g">Gramo (g)</option>
                                    <option value="l">Litro (l)</option>
                                    <option value="ml">Mililitro (ml)</option>
                                    <option value="unidad">Unidad</option>
                                    <option value="cucharada">Cucharada</option>
                                    <option value="cucharadita">Cucharadita</option>
                                </select>
                            </div>
                            <div class="flex-1">
                                <input type="number" :name="'factores['+index+'][factor]'" x-model="factor.factor" 
                                       step="0.000001" placeholder="Factor" class="form-input">
                            </div>
                            <button type="button" @click="factores.splice(index, 1)" 
                                    x-show="factores.length > 1"
                                    class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </template>
                    
                    <button type="button" @click="factores.push({ unidad_destino: '', factor: '' })" 
                            class="btn btn-secondary text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar conversión
                    </button>
                </div>
            </div>
            
            <div class="px-6 py-4 bg-cream-50 border-t border-cream-200 flex justify-end gap-3">
                <a href="{{ route('ingredientes.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Guardar Ingrediente
                </button>
            </div>
        </div>
    </form>
</x-app-layout>
