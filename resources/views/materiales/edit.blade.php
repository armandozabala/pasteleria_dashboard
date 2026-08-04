<x-app-layout>
    <x-slot name="title">Editar Material</x-slot>
    
    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('materiales.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="page-title">Editar Material</h1>
                <p class="page-subtitle">{{ $material->nombre }}</p>
            </div>
        </div>
    </div>
    
    <div class="max-w-2xl">
        <form action="{{ route('materiales.update', $material) }}" method="POST" class="card card-body space-y-5">
            @csrf
            @method('PUT')
            
            <div>
                <label class="form-label">Nombre del material *</label>
                <input type="text" name="nombre" value="{{ old('nombre', $material->nombre) }}" class="form-input" required>
                @error('nombre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="form-label">Categoría *</label>
                <select name="categoria" class="form-select" required>
                    <option value="">Seleccionar...</option>
                    @foreach($categorias as $key => $desc)
                        <option value="{{ $key }}" {{ old('categoria', $material->categoria) == $key ? 'selected' : '' }}>{{ $key }} - {{ $desc }}</option>
                    @endforeach
                </select>
                @error('categoria')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Costo *</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                        <input type="text" name="costo" value="{{ old('costo', intval($material->costo)) }}" inputmode="numeric" data-money class="form-input pl-8" placeholder="0" required>
                    </div>
                    @error('costo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="form-label">Unidad *</label>
                    <select name="unidad" class="form-select" required>
                        <option value="unidad" {{ old('unidad', $material->unidad) == 'unidad' ? 'selected' : '' }}>Unidad</option>
                        <option value="paquete" {{ old('unidad', $material->unidad) == 'paquete' ? 'selected' : '' }}>Paquete</option>
                        <option value="rollo" {{ old('unidad', $material->unidad) == 'rollo' ? 'selected' : '' }}>Rollo</option>
                        <option value="metro" {{ old('unidad', $material->unidad) == 'metro' ? 'selected' : '' }}>Metro</option>
                        <option value="pliego" {{ old('unidad', $material->unidad) == 'pliego' ? 'selected' : '' }}>Pliego</option>
                    </select>
                    @error('unidad')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div>
                <label class="form-label">Stock actual</label>
                <input type="number" name="stock" value="{{ old('stock', $material->stock) }}" class="form-input" min="0">
            </div>
            
            <div>
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" rows="3" class="form-input">{{ old('descripcion', $material->descripcion) }}</textarea>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" class="btn btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Actualizar Material
                </button>
                <a href="{{ route('materiales.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
