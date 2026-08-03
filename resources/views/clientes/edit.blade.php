<x-app-layout>
    <x-slot name="title">Editar {{ $cliente->nombre }}</x-slot>
    
    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('clientes.show', $cliente) }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="page-title">Editar Cliente</h1>
                <p class="page-subtitle">{{ $cliente->nombre }}</p>
            </div>
        </div>
    </div>
    
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('clientes.update', $cliente) }}" method="POST" class="card">
            @csrf
            @method('PUT')
            
            <div class="p-6 space-y-6">
                {{-- Nombre --}}
                <div>
                    <label for="nombre" class="form-label">Nombre del cliente *</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" 
                           class="form-input @error('nombre') border-red-500 @enderror" required>
                    @error('nombre')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                {{-- Email y Teléfono --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $cliente->email) }}" 
                               class="form-input @error('email') border-red-500 @enderror" placeholder="cliente@email.com">
                        @error('email')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" 
                               class="form-input @error('telefono') border-red-500 @enderror" placeholder="+1 234 567 8900">
                        @error('telefono')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                {{-- Dirección --}}
                <div>
                    <label for="direccion" class="form-label">Dirección</label>
                    <textarea id="direccion" name="direccion" rows="2" 
                              class="form-input @error('direccion') border-red-500 @enderror" 
                              placeholder="Dirección de entrega...">{{ old('direccion', $cliente->direccion) }}</textarea>
                    @error('direccion')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                {{-- Notas --}}
                <div>
                    <label for="notas" class="form-label">Notas</label>
                    <textarea id="notas" name="notas" rows="3" 
                              class="form-input @error('notas') border-red-500 @enderror" 
                              placeholder="Preferencias, alergias, notas especiales...">{{ old('notas', $cliente->notas) }}</textarea>
                    @error('notas')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="px-6 py-4 bg-cream-50 border-t border-cream-200 flex justify-end gap-3">
                <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
