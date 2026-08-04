<x-app-layout>
    <x-slot name="title">Ingredientes</x-slot>
    
    <div x-data="ingredientesPage()" x-init="setTimeout(() => loading = false, 500)">
        <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Ingredientes</h1>
                <p class="page-subtitle">Gestiona los ingredientes de tus recetas</p>
            </div>
            <button @click="openModal = true" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nuevo Ingrediente
            </button>
        </div>
    
        {{-- Loading State --}}
        <div x-show="loading" x-cloak>
            <x-loader text="Cargando ingredientes" size="small" />
        </div>

        @if($ingredientes->isEmpty())
            {{-- Empty State --}}
            <div class="card overflow-hidden" x-show="!loading" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                {{-- Banner decorativo superior --}}
                <div class="h-2 bg-gradient-to-r from-fuchsia-400 via-pink-400 to-rose-400"></div>

                <div class="px-12 py-16 flex flex-col items-center text-center" style="gap: 3.5rem">
                    {{-- Ilustración --}}
                    <div class="relative">
                        <div class="w-28 h-28 rounded-3xl bg-gradient-to-br from-fuchsia-100 via-pink-100 to-rose-100 flex items-center justify-center shadow-lg">
                            <svg class="w-14 h-14 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        {{-- Badges decorativos --}}
                        <span class="absolute -top-2 -right-2 w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center text-base shadow">🧁</span>
                        <span class="absolute -bottom-1 -left-3 w-7 h-7 bg-emerald-100 rounded-full flex items-center justify-center text-sm shadow">🥚</span>
                    </div>

                    {{-- Texto agrupado --}}
                    <div class="flex flex-col items-center gap-3">
                        <h3 class="text-2xl font-display font-bold text-pastry-dark">
                            ¡Empieza con tus ingredientes!
                        </h3>
                        <p class="text-gray-500 max-w-md leading-relaxed">
                            Los ingredientes son la base de tus recetas. Agrega harina, azúcar, huevos y todo lo que usas para calcular costos precisos y gestionar tu inventario.
                        </p>
                    </div>

                    {{-- Beneficios --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 w-full max-w-2xl px-4">
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-fuchsia-50 border border-fuchsia-100">
                            <span class="w-11 h-11 rounded-xl bg-fuchsia-100 flex items-center justify-center text-xl">💰</span>
                            <p class="text-sm font-semibold text-fuchsia-800">Costos exactos</p>
                            <p class="text-xs text-fuchsia-600 text-center leading-relaxed">Calcula cuánto te cuesta cada receta</p>
                        </div>
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-pink-50 border border-pink-100">
                            <span class="w-11 h-11 rounded-xl bg-pink-100 flex items-center justify-center text-xl">📦</span>
                            <p class="text-sm font-semibold text-pink-800">Control de stock</p>
                            <p class="text-xs text-pink-600 text-center leading-relaxed">Sabe cuándo te falta algo</p>
                        </div>
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-rose-50 border border-rose-100">
                            <span class="w-11 h-11 rounded-xl bg-rose-100 flex items-center justify-center text-xl">⚡</span>
                            <p class="text-sm font-semibold text-rose-800">Conversiones</p>
                            <p class="text-xs text-rose-600 text-center leading-relaxed">kg, g, ml, unidades y más</p>
                        </div>
                    </div>

                    <button @click="openModal = true" class="btn btn-primary text-base px-8 py-3 shadow-lg hover:shadow-xl transition-shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar primer ingrediente
                    </button>
                </div>
            </div>
        @else
            <div class="card" x-show="!loading" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                {{-- Buscador Dinámico --}}
                <div class="p-4 border-b border-cream-200">
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               x-model="searchQuery"
                               @input="filterIngredientes()"
                               placeholder="Buscar ingredientes por nombre, categoría..."
                               class="w-full pl-12 pr-4 py-3 rounded-xl border-cream-300 bg-white focus:border-brand-500 focus:ring-brand-500 text-sm transition-colors">
                        <div x-show="searchQuery.length > 0" class="absolute right-4 top-1/2 -translate-y-1/2">
                            <button @click="searchQuery = ''; filterIngredientes()" class="p-1 text-gray-400 hover:text-gray-600 rounded-full hover:bg-gray-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Costo Base</th>
                                <th>Unidad</th>
                                <th>Stock</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-cream-100">
                            @foreach($ingredientes as $ingrediente)
                                <tr class="ingrediente-row" data-search="{{ strtolower($ingrediente->nombre . ' ' . ($ingrediente->categoria ?? '') . ' ' . $ingrediente->unidad_base) }}">
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-fuchsia-100 to-pink-100 flex items-center justify-center">
                                                <span class="text-fuchsia-700 font-bold text-sm">{{ strtoupper(substr($ingrediente->nombre, 0, 2)) }}</span>
                                            </div>
                                            <div>
                                                <p class="font-medium text-pastry-dark">{{ $ingrediente->nombre }}</p>
                                                @if($ingrediente->descripcion)
                                                    <p class="text-xs text-gray-500 truncate max-w-[200px]">{{ $ingrediente->descripcion }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($ingrediente->categoria)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-sky-100 text-sky-700">
                                                {{ $ingrediente->categoria }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="font-semibold text-green-600">${{ number_format($ingrediente->costo_base, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="inline-flex items-center px-2 py-1 bg-gray-100 rounded-lg text-sm text-gray-600">
                                            {{ $ingrediente->unidad_base }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($ingrediente->stock !== null)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $ingrediente->stock < 10 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $ingrediente->stock < 10 ? 'bg-red-500' : 'bg-green-500' }}"></span>
                                                {{ $ingrediente->stock }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="!text-center">
                                        <div class="inline-flex items-center justify-center gap-1">
                                            {{-- Editar --}}
                                            <button type="button"
                                               @click="editarIngrediente(@js($ingrediente))"
                                               class="tooltip inline-flex items-center justify-center w-9 h-9 text-fuchsia-600 bg-fuchsia-50 hover:bg-fuchsia-100 hover:text-fuchsia-700 rounded-xl transition-all duration-200 hover:shadow-md"
                                               data-tooltip="Editar">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>
                                            {{-- Eliminar --}}
                                            <form action="{{ route('ingredientes.destroy', $ingrediente) }}"
                                                  method="POST"
                                                  class="inline-flex"
                                                  onsubmit="return confirm('¿Estás seguro de eliminar este ingrediente?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="tooltip inline-flex items-center justify-center w-9 h-9 text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 rounded-xl transition-all duration-200 hover:shadow-md"
                                                        data-tooltip="Eliminar">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($ingredientes->hasPages())
                    <div class="px-6 py-4 border-t border-cream-200">
                        {{ $ingredientes->links() }}
                    </div>
                @endif
            </div>
        @endif
    
        {{-- Modal Nuevo Ingrediente - PORTAL fuera del contenido principal --}}
        <template x-teleport="body">
            <div x-show="openModal" 
                 x-cloak
                 class="fixed inset-0 z-[9999] overflow-y-auto"
                 @keydown.escape.window="openModal = false">
                
                {{-- Overlay --}}
                <div x-show="openModal"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm" 
                     @click="openModal = false"></div>
                
                {{-- Modal Container --}}
                <div class="fixed inset-0 z-10 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div x-show="openModal"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden"
                             @click.stop>
                            
                            {{-- Header --}}
                            <div class="flex items-center justify-between px-6 py-4 border-b border-cream-200 bg-gradient-to-r from-fuchsia-50 via-pink-50 to-cream-50">
                                <div>
                                    <h2 class="text-xl font-display font-bold text-pastry-dark">Nuevo Ingrediente</h2>
                                    <p class="text-sm text-gray-500">Agrega un nuevo ingrediente a tu inventario</p>
                                </div>
                                <button @click="openModal = false" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            
                            {{-- Form --}}
                            <form action="{{ route('ingredientes.store') }}" method="POST" x-data="{ factores: [{ unidad_destino: '', factor: '' }] }">
                                @csrf
                                <div class="px-6 py-5 space-y-5 max-h-[65vh] overflow-y-auto">
                                    {{-- Nombre --}}
                                    <div>
                                        <label for="nombre" class="form-label">Nombre del ingrediente *</label>
                                        <input type="text" id="nombre" name="nombre" class="form-input" placeholder="Ej: Harina de trigo" required>
                                    </div>
                                    
                                    {{-- Costo y Unidad --}}
                                    <div class="grid grid-cols-2 gap-4">
                                        <div x-data="{ costoBase: 0 }">
                                            <label for="costo_base" class="form-label">Costo base *</label>
                                            <input type="hidden" name="costo_base" :value="costoBase">
                                            <div class="money-input-wrapper">
                                                <span class="currency-symbol">$</span>
                                                <input type="text"
                                                       id="costo_base_display"
                                                       :value="costoBase ? formatMiles(costoBase) : ''"
                                                       @input="costoBase = parseMiles($event.target.value)"
                                                       inputmode="numeric"
                                                       class="money-input"
                                                       placeholder="0"
                                                       required>
                                            </div>
                                        </div>
                                        <div>
                                            <label for="unidad_base" class="form-label">Unidad base *</label>
                                            <select id="unidad_base" name="unidad_base" class="form-select" required>
                                                <option value="">Seleccionar...</option>
                                                <option value="kg">Kilogramo (kg)</option>
                                                <option value="g">Gramo (g)</option>
                                                <option value="l">Litro (l)</option>
                                                <option value="ml">Mililitro (ml)</option>
                                                <option value="unidad">Unidad</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    {{-- Categoría y Stock --}}
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label for="categoria" class="form-label">Categoría</label>
                                            <select id="categoria" name="categoria" class="form-select">
                                                <option value="">Sin categoría</option>
                                                <option value="Lácteos">Lácteos</option>
                                                <option value="Harinas">Harinas</option>
                                                <option value="Azúcares">Azúcares</option>
                                                <option value="Frutas">Frutas</option>
                                                <option value="Chocolates">Chocolates</option>
                                                <option value="Especias">Especias</option>
                                                <option value="Otros">Otros</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="stock" class="form-label">Stock actual</label>
                                            <input type="number" id="stock" name="stock" step="0.01" min="0" class="form-input" placeholder="0">
                                        </div>
                                    </div>
                                    
                                    {{-- Descripción --}}
                                    <div>
                                        <label for="descripcion" class="form-label">Descripción</label>
                                        <textarea id="descripcion" name="descripcion" rows="2" class="form-input" placeholder="Descripción opcional..."></textarea>
                                    </div>
                                    
                                    {{-- Factores de conversión --}}
                                    <div class="pt-4 border-t border-cream-200">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <h3 class="font-semibold text-pastry-dark text-sm">Factores de Conversión</h3>
                                                <p class="text-xs text-gray-500">Ej: 1 kg = 1000 g, factor = 1000</p>
                                            </div>
                                            <button type="button" @click="factores.push({ unidad_destino: '', factor: '' })" 
                                                    class="text-brand-600 hover:text-brand-700 text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                Agregar
                                            </button>
                                        </div>
                                        
                                        <div class="space-y-2">
                                            <template x-for="(factor, index) in factores" :key="index">
                                                <div class="flex gap-2 items-center p-3 bg-cream-50 rounded-xl">
                                                    <div class="flex-1">
                                                        <select :name="'factores['+index+'][unidad_destino]'" x-model="factor.unidad_destino" class="form-select text-sm py-2">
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
                                                               step="0.000001" placeholder="Factor" class="form-input text-sm py-2">
                                                    </div>
                                                    <button type="button" @click="factores.splice(index, 1)" 
                                                            x-show="factores.length > 1"
                                                            class="p-1.5 text-red-500 hover:bg-red-100 rounded-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Footer --}}
                                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-cream-200 bg-cream-50/50">
                                    <button type="button" @click="openModal = false" class="btn btn-secondary">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Guardar Ingrediente
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        
        {{-- Modal Editar Ingrediente --}}
        <template x-teleport="body">
            <div x-show="editModal" 
                 x-cloak
                 class="fixed inset-0 z-[9999] overflow-y-auto"
                 @keydown.escape.window="editModal = false">
                
                {{-- Overlay --}}
                <div x-show="editModal"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm" 
                     @click="editModal = false"></div>
                
                {{-- Modal Container --}}
                <div class="fixed inset-0 z-10 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div x-show="editModal"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden"
                             @click.stop>
                            
                            {{-- Header --}}
                            <div class="flex items-center justify-between px-6 py-4 border-b border-cream-200 bg-gradient-to-r from-fuchsia-50 via-pink-50 to-cream-50">
                                <div>
                                    <h2 class="text-xl font-display font-bold text-pastry-dark">Editar Ingrediente</h2>
                                    <p class="text-sm text-gray-500">Modifica los datos del ingrediente</p>
                                </div>
                                <button @click="editModal = false" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            
                            {{-- Form --}}
                            <form :action="'/ingredientes/' + ingredienteEdit.id" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="px-6 py-5 space-y-5 max-h-[65vh] overflow-y-auto">
                                    {{-- Nombre --}}
                                    <div>
                                        <label class="form-label">Nombre del ingrediente *</label>
                                        <input type="text" name="nombre" x-model="ingredienteEdit.nombre" class="form-input" placeholder="Ej: Harina de trigo" required>
                                    </div>
                                    
                                    {{-- Costo y Unidad --}}
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="form-label">Costo base *</label>
                                            <input type="hidden" name="costo_base" :value="ingredienteEdit.costo_base">
                                            <div class="money-input-wrapper">
                                                <span class="currency-symbol">$</span>
                                                <input type="text"
                                                       :value="ingredienteEdit.costo_base ? formatMiles(ingredienteEdit.costo_base) : ''"
                                                       @input="ingredienteEdit.costo_base = parseMiles($event.target.value)"
                                                       inputmode="numeric"
                                                       class="money-input"
                                                       placeholder="0"
                                                       required>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="form-label">Unidad base *</label>
                                            <select name="unidad_base" x-model="ingredienteEdit.unidad_base" class="form-select" required>
                                                <option value="">Seleccionar...</option>
                                                <option value="kg">Kilogramo (kg)</option>
                                                <option value="g">Gramo (g)</option>
                                                <option value="l">Litro (l)</option>
                                                <option value="ml">Mililitro (ml)</option>
                                                <option value="unidad">Unidad</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    {{-- Categoría y Stock --}}
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="form-label">Categoría</label>
                                            <select name="categoria" x-model="ingredienteEdit.categoria" class="form-select">
                                                <option value="">Sin categoría</option>
                                                <option value="Lácteos">Lácteos</option>
                                                <option value="Harinas">Harinas</option>
                                                <option value="Azúcares">Azúcares</option>
                                                <option value="Frutas">Frutas</option>
                                                <option value="Chocolates">Chocolates</option>
                                                <option value="Especias">Especias</option>
                                                <option value="Otros">Otros</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label">Stock actual</label>
                                            <input type="number" name="stock" x-model="ingredienteEdit.stock" step="0.01" min="0" class="form-input" placeholder="0">
                                        </div>
                                    </div>
                                    
                                    {{-- Descripción --}}
                                    <div>
                                        <label class="form-label">Descripción</label>
                                        <textarea name="descripcion" x-model="ingredienteEdit.descripcion" rows="2" class="form-input" placeholder="Descripción opcional..."></textarea>
                                    </div>
                                    
                                    {{-- Factores de conversión --}}
                                    <div class="pt-4 border-t border-cream-200">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <h3 class="font-semibold text-pastry-dark text-sm">Factores de Conversión</h3>
                                                <p class="text-xs text-gray-500">Ej: 1 kg = 1000 g, factor = 1000</p>
                                            </div>
                                            <button type="button" @click="editFactores.push({ unidad_destino: '', factor: '' })" 
                                                    class="text-brand-600 hover:text-brand-700 text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                Agregar
                                            </button>
                                        </div>
                                        
                                        <div class="space-y-2">
                                            <template x-for="(factor, index) in editFactores" :key="index">
                                                <div class="flex gap-2 items-center p-3 bg-cream-50 rounded-xl">
                                                    <div class="flex-1">
                                                        <select :name="'factores['+index+'][unidad_destino]'" x-model="factor.unidad_destino" class="form-select text-sm py-2">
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
                                                               step="0.000001" placeholder="Factor" class="form-input text-sm py-2">
                                                    </div>
                                                    <button type="button" @click="editFactores.splice(index, 1)" 
                                                            x-show="editFactores.length > 1"
                                                            class="p-1.5 text-red-500 hover:bg-red-100 rounded-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Footer --}}
                                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-cream-200 bg-cream-50/50">
                                    <button type="button" @click="editModal = false" class="btn btn-secondary">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Actualizar Ingrediente
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
    
    @push('scripts')
    <script>
        function ingredientesPage() {
            return {
                openModal: false,
                editModal: false,
                loading: true,
                searchQuery: '',
                ingredienteEdit: {
                    id: null,
                    nombre: '',
                    costo_base: 0,
                    unidad_base: '',
                    categoria: '',
                    stock: null,
                    descripcion: ''
                },
                editFactores: [{ unidad_destino: '', factor: '' }],
                
                filterIngredientes() {
                    const query = this.searchQuery.toLowerCase().trim();
                    const rows = document.querySelectorAll('.ingrediente-row');
                    
                    rows.forEach(row => {
                        const searchData = row.dataset.search || '';
                        const matches = query === '' || searchData.includes(query);
                        row.style.display = matches ? '' : 'none';
                    });
                },
                
                formatMoney(value) {
                    const num = parseFloat(value) || 0;
                    return num.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                },
                
                parseMoney(value) {
                    if (typeof value === 'number') return value;
                    if (!value) return 0;
                    return parseFloat(String(value).replace(/[^0-9.\-]/g, '')) || 0;
                },
                
                editarIngrediente(ingrediente) {
                    this.ingredienteEdit = {
                        id: ingrediente.id,
                        nombre: ingrediente.nombre || '',
                        costo_base: parseFloat(ingrediente.costo_base) || 0,
                        unidad_base: ingrediente.unidad_base || '',
                        categoria: ingrediente.categoria || '',
                        stock: ingrediente.stock,
                        descripcion: ingrediente.descripcion || ''
                    };
                    
                    // Cargar factores de conversión si existen (el modelo usa camelCase)
                    const factores = ingrediente.factoresConversion || ingrediente.factores_conversion || [];
                    if (factores.length > 0) {
                        this.editFactores = factores.map(f => ({
                            unidad_destino: f.unidadDestino || f.unidad_destino || '',
                            factor: f.factor || ''
                        }));
                    } else {
                        this.editFactores = [{ unidad_destino: '', factor: '' }];
                    }
                    
                    this.editModal = true;
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
