<x-app-layout>
    <x-slot name="title">Materiales de Empaque</x-slot>
    
    <div x-data="materialesManager()" x-init="init()">
        <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Materiales de Empaque</h1>
                <p class="page-subtitle">Cajas, velas, tarjetas y otros insumos para tus productos</p>
            </div>
            <button @click="openCreateModal()" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nuevo Material
            </button>
        </div>
        
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-xl">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="card">
            {{-- Buscador --}}
            <div class="p-4 border-b border-cream-200">
                <div class="flex flex-wrap gap-4 items-center">
                    <div class="flex-1 min-w-[200px] relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" 
                               x-model="searchQuery"
                               placeholder="Buscar material..."
                               class="w-full pl-12 pr-4 py-3 rounded-xl border-cream-300 bg-white focus:border-brand-500 focus:ring-brand-500 text-sm transition-colors">
                        <div x-show="searchQuery.length > 0" class="absolute right-4 top-1/2 -translate-y-1/2">
                            <button @click="searchQuery = ''" class="p-1 text-gray-400 hover:text-gray-600 rounded-full hover:bg-gray-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <select x-model="categoria" class="form-select">
                            <option value="">Todas las categorías</option>
                            @foreach($categorias as $key => $desc)
                                <option value="{{ $key }}">{{ $key }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            
            @if($materiales->isEmpty())
                <div class="overflow-hidden">
                    <div class="h-2 bg-gradient-to-r from-sky-400 via-blue-400 to-indigo-400"></div>
                    <div class="px-12 py-16 flex flex-col items-center text-center" style="gap: 3.5rem">
                        <div class="relative">
                            <div class="w-28 h-28 rounded-3xl bg-gradient-to-br from-sky-100 via-blue-100 to-indigo-100 flex items-center justify-center shadow-lg">
                                <svg class="w-14 h-14 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <span class="absolute -top-2 -right-2 w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center text-base shadow">📦</span>
                            <span class="absolute -bottom-1 -left-3 w-7 h-7 bg-amber-100 rounded-full flex items-center justify-center text-sm shadow">🎁</span>
                        </div>

                        <div class="flex flex-col items-center gap-3">
                            <h3 class="text-2xl font-display font-bold text-pastry-dark">
                                ¡Agrega tus materiales e insumos!
                            </h3>
                            <p class="text-gray-500 max-w-md leading-relaxed">
                                Los materiales son todo lo que usas para presentar tus productos: cajas, velas, tarjetas, cintas y más. Se suman automáticamente al costo de tus recetas.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 w-full max-w-2xl px-4">
                            <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-sky-50 border border-sky-100">
                                <span class="w-11 h-11 rounded-xl bg-sky-100 flex items-center justify-center text-xl">📦</span>
                                <p class="text-sm font-semibold text-sky-800">Empaques</p>
                                <p class="text-xs text-sky-600 text-center leading-relaxed">Cajas, bolsas y envases para tus productos</p>
                            </div>
                            <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-blue-50 border border-blue-100">
                                <span class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center text-xl">🕯️</span>
                                <p class="text-sm font-semibold text-blue-800">Decoración</p>
                                <p class="text-xs text-blue-600 text-center leading-relaxed">Velas, cintas, flores y detalles decorativos</p>
                            </div>
                            <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-indigo-50 border border-indigo-100">
                                <span class="w-11 h-11 rounded-xl bg-indigo-100 flex items-center justify-center text-xl">💰</span>
                                <p class="text-sm font-semibold text-indigo-800">Costo real</p>
                                <p class="text-xs text-indigo-600 text-center leading-relaxed">Se incluyen al calcular el precio de cada receta</p>
                            </div>
                        </div>

                        <button @click="openCreateModal()" class="btn btn-primary text-base px-8 py-3 shadow-lg hover:shadow-xl transition-shadow">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Agregar primer material
                        </button>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 p-4">
                    @foreach($materiales as $material)
                        <div class="card hover:shadow-lg transition-shadow border border-cream-200"
                             x-show="(searchQuery === '' || '{{ strtolower($material->nombre) }}'.includes(searchQuery.toLowerCase())) && (categoria === '' || '{{ $material->categoria }}' === categoria)"
                             x-transition>
                            <div class="p-4">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center
                                            @switch($material->categoria)
                                                @case('Empaques') bg-blue-100 text-blue-600 @break
                                                @case('Decoración') bg-pink-100 text-pink-600 @break
                                                @case('Papelería') bg-amber-100 text-amber-600 @break
                                                @case('Utensilios') bg-purple-100 text-purple-600 @break
                                                @default bg-gray-100 text-gray-600
                                            @endswitch">
                                            @switch($material->categoria)
                                                @case('Empaques')
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                    </svg>
                                                    @break
                                                @case('Decoración')
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                                    </svg>
                                                    @break
                                                @case('Papelería')
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                    @break
                                                @default
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                                    </svg>
                                            @endswitch
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-gray-800">{{ $material->nombre }}</h3>
                                            <p class="text-xs text-gray-500">{{ $material->categoria }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-between mt-4 pt-3 border-t border-cream-100">
                                    <div>
                                        <p class="text-2xl font-bold text-fuchsia-600">${{ number_format($material->costo, 0) }}</p>
                                        <p class="text-xs text-gray-500">por {{ $material->unidad }}</p>
                                    </div>
                                    <div class="flex gap-1">
                                        <button type="button" 
                                                @click="openEditModal(@js($material))"
                                                class="inline-flex items-center justify-center w-9 h-9 text-fuchsia-600 bg-fuchsia-50 hover:bg-fuchsia-100 hover:text-fuchsia-700 rounded-xl transition-all duration-200 hover:shadow-md">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <form id="delete-form-{{ $material->id }}" action="{{ route('materiales.destroy', $material) }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button type="button" 
                                                @click="openDeleteModal({{ $material->id }}, '{{ $material->nombre }}')"
                                                class="inline-flex items-center justify-center w-9 h-9 text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 rounded-xl transition-all duration-200 hover:shadow-md">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        
        {{-- Modal Crear Material --}}
        <template x-teleport="body">
            <div x-show="showCreateModal" 
                 x-cloak
                 class="fixed inset-0 z-[9999] overflow-y-auto"
                 @keydown.escape.window="showCreateModal = false">
                
                <div x-show="showCreateModal"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm" 
                     @click="showCreateModal = false"></div>
                
                <div class="fixed inset-0 z-10 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div x-show="showCreateModal"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden"
                             @click.stop>
                            
                            <div class="flex items-center justify-between px-6 py-4 border-b border-cream-200 bg-gradient-to-r from-blue-50 via-cyan-50 to-cream-50">
                                <div>
                                    <h2 class="text-xl font-display font-bold text-pastry-dark">Nuevo Material</h2>
                                    <p class="text-sm text-gray-500">Agrega un nuevo material de empaque</p>
                                </div>
                                <button @click="showCreateModal = false" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            
                            <form action="{{ route('materiales.store') }}" method="POST">
                                @csrf
                                <div class="px-6 py-5 space-y-5 max-h-[65vh] overflow-y-auto">
                                    <div>
                                        <label class="form-label">Nombre del material *</label>
                                        <input type="text" name="nombre" class="form-input" placeholder="Ej: Caja para torta 25cm" required>
                                    </div>
                                    
                                    <div>
                                        <label class="form-label">Categoría *</label>
                                        <select name="categoria" class="form-select" required>
                                            <option value="">Seleccionar...</option>
                                            @foreach($categorias as $key => $desc)
                                                <option value="{{ $key }}">{{ $key }} - {{ $desc }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="form-label">Costo *</label>
                                            <div class="money-input-wrapper">
                                                <span class="currency-symbol">$</span>
                                                <input type="text" name="costo" inputmode="numeric" data-money class="money-input" placeholder="0" required>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label class="form-label">Unidad *</label>
                                            <select name="unidad" class="form-select" required>
                                                <option value="unidad">Unidad</option>
                                                <option value="paquete">Paquete</option>
                                                <option value="rollo">Rollo</option>
                                                <option value="metro">Metro</option>
                                                <option value="pliego">Pliego</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="form-label">Stock actual</label>
                                        <input type="number" name="stock" class="form-input" min="0" placeholder="0">
                                    </div>
                                    
                                    <div>
                                        <label class="form-label">Descripción</label>
                                        <textarea name="descripcion" rows="2" class="form-input" placeholder="Detalles adicionales del material..."></textarea>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-cream-200 bg-cream-50/50">
                                    <button type="button" @click="showCreateModal = false" class="btn btn-secondary">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Guardar Material
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        
        {{-- Modal Editar Material --}}
        <template x-teleport="body">
            <div x-show="showEditModal" 
                 x-cloak
                 class="fixed inset-0 z-[9999] overflow-y-auto"
                 @keydown.escape.window="showEditModal = false">
                
                <div x-show="showEditModal"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm" 
                     @click="showEditModal = false"></div>
                
                <div class="fixed inset-0 z-10 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div x-show="showEditModal"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden"
                             @click.stop>
                            
                            <div class="flex items-center justify-between px-6 py-4 border-b border-cream-200 bg-gradient-to-r from-fuchsia-50 via-pink-50 to-cream-50">
                                <div>
                                    <h2 class="text-xl font-display font-bold text-pastry-dark">Editar Material</h2>
                                    <p class="text-sm text-gray-500">Modifica los datos del material</p>
                                </div>
                                <button @click="showEditModal = false" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            
                            <form :action="'/materiales/' + editForm.id" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="px-6 py-5 space-y-5 max-h-[65vh] overflow-y-auto">
                                    <div>
                                        <label class="form-label">Nombre del material *</label>
                                        <input type="text" name="nombre" x-model="editForm.nombre" class="form-input" placeholder="Ej: Caja para torta 25cm" required>
                                    </div>
                                    
                                    <div>
                                        <label class="form-label">Categoría *</label>
                                        <select name="categoria" x-model="editForm.categoria" class="form-select" required>
                                            <option value="">Seleccionar...</option>
                                            @foreach($categorias as $key => $desc)
                                                <option value="{{ $key }}">{{ $key }} - {{ $desc }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="form-label">Costo *</label>
                                            <div class="money-input-wrapper">
                                                <span class="currency-symbol">$</span>
                                                <input type="hidden" name="costo" :value="editForm.costo">
                                                <input type="text"
                                                       :value="editForm.costo ? formatMiles(editForm.costo) : ''"
                                                       @input="editForm.costo = parseMiles($event.target.value)"
                                                       inputmode="numeric" class="money-input" placeholder="0" required>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label class="form-label">Unidad *</label>
                                            <select name="unidad" x-model="editForm.unidad" class="form-select" required>
                                                <option value="unidad">Unidad</option>
                                                <option value="paquete">Paquete</option>
                                                <option value="rollo">Rollo</option>
                                                <option value="metro">Metro</option>
                                                <option value="pliego">Pliego</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label class="form-label">Stock actual</label>
                                        <input type="number" name="stock" x-model="editForm.stock" class="form-input" min="0" placeholder="0">
                                    </div>
                                    
                                    <div>
                                        <label class="form-label">Descripción</label>
                                        <textarea name="descripcion" rows="2" x-model="editForm.descripcion" class="form-input" placeholder="Detalles adicionales del material..."></textarea>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-cream-200 bg-cream-50/50">
                                    <button type="button" @click="showEditModal = false" class="btn btn-secondary">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Actualizar Material
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        
        {{-- Modal Eliminar Material --}}
        <template x-teleport="body">
            <div x-show="showDeleteModal" 
                 x-cloak
                 class="fixed inset-0 z-[9999] overflow-y-auto"
                 @keydown.escape.window="showDeleteModal = false">
                
                <div x-show="showDeleteModal"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm" 
                     @click="showDeleteModal = false"></div>
                
                <div class="fixed inset-0 z-10 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div x-show="showDeleteModal"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden p-6"
                             @click.stop>
                            
                            <div class="text-center">
                                <div class="w-16 h-16 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </div>
                                
                                <h3 class="text-xl font-bold text-gray-900 mb-2">¿Eliminar material?</h3>
                                <p class="text-gray-500 mb-6">
                                    Estás a punto de eliminar <span class="font-semibold text-gray-700" x-text="deleteForm.nombre"></span>. 
                                    Esta acción no se puede deshacer.
                                </p>
                                
                                <div class="flex gap-3 justify-center">
                                    <button type="button" 
                                            @click="showDeleteModal = false" 
                                            class="btn btn-secondary px-6">
                                        Cancelar
                                    </button>
                                    <button type="button" 
                                            @click="confirmDelete()" 
                                            class="btn bg-red-600 hover:bg-red-700 text-white px-6">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
    
    @push('scripts')
    <script>
        function materialesManager() {
            return {
                searchQuery: '',
                categoria: '',
                
                showCreateModal: false,
                showEditModal: false,
                showDeleteModal: false,
                
                editForm: {
                    id: null,
                    nombre: '',
                    descripcion: '',
                    costo: 0,
                    unidad: 'unidad',
                    categoria: '',
                    stock: 0
                },
                
                deleteForm: {
                    id: null,
                    nombre: ''
                },
                
                init() {},
                
                openCreateModal() {
                    this.showCreateModal = true;
                },
                
                openEditModal(material) {
                    this.editForm = {
                        id: material.id,
                        nombre: material.nombre || '',
                        descripcion: material.descripcion || '',
                        costo: parseFloat(material.costo) || 0,
                        unidad: material.unidad || 'unidad',
                        categoria: material.categoria || '',
                        stock: material.stock || 0
                    };
                    this.showEditModal = true;
                },
                
                openDeleteModal(id, nombre) {
                    this.deleteForm = { id: id, nombre: nombre };
                    this.showDeleteModal = true;
                },
                
                confirmDelete() {
                    if (this.deleteForm.id) {
                        document.getElementById('delete-form-' + this.deleteForm.id).submit();
                    }
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
