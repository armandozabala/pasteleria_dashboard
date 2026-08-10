<x-app-layout>
    <x-slot name="title">Recetas</x-slot>
    
    <div x-data="{ 
        loading: true,
        busqueda: '',
        recetas: {{ Js::from($recetas->items()) }},
        showDeleteModal: false,
        recetaToDelete: null,
        get recetasFiltradas() {
            if (!this.busqueda.trim()) return this.recetas;
            const termino = this.busqueda.toLowerCase();
            return this.recetas.filter(r => 
                r.nombre.toLowerCase().includes(termino) ||
                (r.descripcion && r.descripcion.toLowerCase().includes(termino)) ||
                (r.etiquetas && r.etiquetas.some(e => e.toLowerCase().includes(termino)))
            );
        },
        openDeleteModal(receta) {
            this.recetaToDelete = receta;
            this.showDeleteModal = true;
        },
        closeDeleteModal() {
            this.showDeleteModal = false;
            this.recetaToDelete = null;
        }
    }" x-init="setTimeout(() => loading = false, 500)">
    
    {{-- Loading State --}}
    <div x-show="loading" x-cloak>
        <x-loader text="Cargando recetas" />
    </div>
    
    <div x-show="!loading" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
    
    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-9 h-9 flex-shrink-0" style="background-color: #e879a0;">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z" />
                    </svg>
                </span>
                Recetas
            </h1>
            <p class="page-subtitle">Gestiona tus recetas y productos</p>
        </div>
        <a href="{{ route('recetas.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva Receta
        </a>
    </div>
    
    {{-- Buscador --}}
    <div class="relative mb-6 max-w-md">
        <svg class="absolute left-2 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text"
               x-model="busqueda"
               placeholder="Buscar recetas por nombre, descripción o etiqueta..."
               class="form-input pl-10 pr-8 text-sm">
        <div x-show="busqueda" class="absolute right-2 top-1/2 -translate-y-1/2">
            <button @click="busqueda = ''" class="p-1 text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    
    {{-- Grid de recetas con filtro JS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {{-- Recetas filtradas con Alpine --}}
        <template x-for="receta in recetasFiltradas" :key="receta.id">
            <div class="card recipe-card">
                <template x-if="receta.imagen_url">
                    <div class="photo-pin" :class="['tape-violet','tape-pink','tape-amber','tape-sky','tape-mint','tape-rose'][receta.id % 6]">
                        <img :src="receta.imagen_url" :alt="receta.nombre" class="w-full block" style="height:200px;object-fit:cover;">
                    </div>
                </template>
                <template x-if="!receta.imagen_url">
                    <div class="w-full h-48 bg-gradient-to-br from-brand-100 to-brand-200 flex items-center justify-center">
                        <svg class="w-16 h-16 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                        </svg>
                    </div>
                </template>
                <div class="card-body">
                    <h3 class="font-semibold text-lg text-pastry-dark mb-2" x-text="receta.nombre"></h3>
                    <p class="text-sm text-gray-500 mb-4 line-clamp-2" x-text="receta.descripcion || ''"></p>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Costo</p>
                            <p class="font-medium text-gray-700" x-text="'$' + formatNumber(receta.costo_total || 0)"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500">Precio venta</p>
                            <p class="font-bold text-brand-600 text-lg" x-text="'$' + formatNumber(receta.precio_venta || 0)"></p>
                        </div>
                    </div>
                    <div class="flex gap-2 mt-4">
                        <a :href="'/recetas/' + receta.id" class="btn btn-secondary flex-1 text-sm">Ver</a>
                        <a :href="'/recetas/' + receta.id + '/edit'" class="btn btn-primary flex-1 text-sm">Editar</a>
                        <button @click="openDeleteModal(receta)" class="btn btn-danger flex-1 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Eliminar
                        </button>
                    </div>
                </div>
            </div>
        </template>
        
        {{-- Empty state: sin búsqueda --}}
        <div class="col-span-full" x-show="recetasFiltradas.length === 0 && !busqueda">
            <div class="card overflow-hidden">
                <div class="h-2 bg-gradient-to-r from-brand-400 via-fuchsia-400 to-pink-400"></div>
                <div class="px-12 py-16 flex flex-col items-center text-center" style="gap: 3.5rem">
                    <div class="relative">
                        <div class="w-28 h-28 rounded-3xl bg-gradient-to-br from-brand-100 via-fuchsia-100 to-pink-100 flex items-center justify-center shadow-lg">
                            <svg class="w-14 h-14 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                            </svg>
                        </div>
                        <span class="absolute -top-2 -right-2 w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center text-base shadow">🍰</span>
                        <span class="absolute -bottom-1 -left-3 w-7 h-7 bg-green-100 rounded-full flex items-center justify-center text-sm shadow">📖</span>
                    </div>

                    <div class="flex flex-col items-center gap-3">
                        <h3 class="text-2xl font-display font-bold text-pastry-dark">
                            ¡Crea tu primera receta!
                        </h3>
                        <p class="text-gray-500 max-w-md leading-relaxed">
                            Las recetas son el corazón de tu negocio. Calcula costos, define precios de venta y gestiona todo tu catálogo de productos.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 w-full max-w-2xl px-4">
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-brand-50 border border-brand-100">
                            <span class="w-11 h-11 rounded-xl bg-brand-100 flex items-center justify-center text-xl">💰</span>
                            <p class="text-sm font-semibold text-brand-800">Costo real</p>
                            <p class="text-xs text-brand-600 text-center leading-relaxed">Suma automática de ingredientes y materiales</p>
                        </div>
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-fuchsia-50 border border-fuchsia-100">
                            <span class="w-11 h-11 rounded-xl bg-fuchsia-100 flex items-center justify-center text-xl">🏷️</span>
                            <p class="text-sm font-semibold text-fuchsia-800">Precio de venta</p>
                            <p class="text-xs text-fuchsia-600 text-center leading-relaxed">Calcula el precio ideal con margen de ganancia</p>
                        </div>
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-pink-50 border border-pink-100">
                            <span class="w-11 h-11 rounded-xl bg-pink-100 flex items-center justify-center text-xl">📸</span>
                            <p class="text-sm font-semibold text-pink-800">Catálogo visual</p>
                            <p class="text-xs text-pink-600 text-center leading-relaxed">Agrega fotos y organiza tu menú</p>
                        </div>
                    </div>

                    <a href="{{ route('recetas.create') }}" class="btn btn-primary text-base px-8 py-3 shadow-lg hover:shadow-xl transition-shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Crear primera receta
                    </a>
                </div>
            </div>
        </div>

        {{-- Empty state: con búsqueda activa --}}
        <div class="col-span-full" x-show="recetasFiltradas.length === 0 && busqueda">
            <div class="card px-6 py-16 flex flex-col items-center text-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-pastry-dark">Sin resultados</p>
                    <p class="text-sm text-gray-500 mt-1">No se encontraron recetas con ese término de búsqueda.</p>
                </div>
                <button @click="busqueda = ''" class="text-sm text-brand-600 hover:text-brand-700 font-medium">
                    Limpiar búsqueda
                </button>
            </div>
        </div>
    </div>
    @if($recetas->hasPages())
        <div class="mt-4">{{ $recetas->links() }}</div>
    @endif
    
    </div>
    
    {{-- Modal de confirmación de eliminación --}}
    <template x-teleport="body">
        <div x-show="showDeleteModal" 
             x-cloak
             class="fixed inset-0 z-[9999] overflow-y-auto"
             @keydown.escape.window="closeDeleteModal()">
            
            {{-- Overlay --}}
            <div x-show="showDeleteModal"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-black/60 backdrop-blur-sm" 
                 @click="closeDeleteModal()"></div>
            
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
                            <p class="font-semibold text-pastry-dark text-lg" x-text="recetaToDelete?.nombre"></p>
                            <p class="text-sm text-gray-500 mt-3">Esta acción no se puede deshacer.</p>
                        </div>
                        
                        {{-- Acciones --}}
                        <div class="px-6 py-4 bg-gray-50 flex gap-3">
                            <button type="button" @click="closeDeleteModal()" class="btn btn-secondary flex-1">
                                Cancelar
                            </button>
                            <form :action="'/recetas/' + recetaToDelete?.id" method="POST" class="flex-1">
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
</x-app-layout>
