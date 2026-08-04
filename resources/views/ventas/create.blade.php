<x-app-layout>
    <x-slot name="title">Nueva Venta</x-slot>
    
    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('ventas.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="page-title">Nueva Venta</h1>
                <p class="page-subtitle">Registra una nueva venta</p>
            </div>
        </div>
    </div>
    
    <form action="{{ route('ventas.store') }}" method="POST"
          x-data="ventaForm({{ json_encode($recetas) }}, {{ json_encode($presupuestosAprobados) }}, {{ json_encode($clientes ?? []) }})">
        @csrf
        
        {{-- Modal de búsqueda de clientes - Compacto y funcional --}}
        <template x-teleport="body">
            <div x-show="showClienteModal" 
                 x-cloak
                 class="fixed inset-0 z-[9999] overflow-y-auto"
                 @keydown.escape.window="showClienteModal = false">
                
                {{-- Overlay --}}
                <div x-show="showClienteModal"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/50" 
                     @click="showClienteModal = false"></div>
                
                {{-- Modal Container --}}
                <div class="fixed inset-0 z-10 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div x-show="showClienteModal"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="relative bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden"
                             @click.stop>
                            
                            {{-- Header compacto --}}
                            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 bg-gradient-to-r from-amber-500 to-orange-600">
                                <h3 class="text-white font-semibold flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Seleccionar Cliente
                                </h3>
                                <button type="button" @click="showClienteModal = false" class="p-1 hover:bg-white/20 rounded-lg transition-colors text-white">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            
                            {{-- Buscador --}}
                            <div class="p-4 border-b border-cream-200">
                                <div class="relative">
                                    <input type="text" 
                                           x-model="clienteSearch"
                                           placeholder="Buscar cliente por nombre, teléfono..." 
                                           class="w-full px-4 py-3 rounded-xl border border-cream-300 bg-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm transition-all shadow-sm">
                                    <div x-show="clienteSearch" class="absolute right-3 top-1/2 -translate-y-1/2">
                                        <button type="button" @click="clienteSearch = ''" class="p-1.5 text-gray-400 hover:text-gray-600 rounded-full hover:bg-gray-100 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Lista de clientes compacta con scroll --}}
                            <div class="max-h-80 overflow-y-auto">
                                <template x-if="clientesFiltrados.length === 0">
                                    <div class="text-center py-8 px-4">
                                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        <p class="text-sm text-gray-500" x-text="clienteSearch ? 'Sin resultados' : 'No hay clientes'"></p>
                                    </div>
                                </template>
                                
                                <div class="divide-y divide-gray-100">
                                    <template x-for="cliente in clientesFiltrados" :key="cliente.id">
                                        <button type="button"
                                                @click="seleccionarCliente(cliente)"
                                                class="w-full px-4 py-3 text-left hover:bg-amber-50 transition-colors flex items-center gap-3 group">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center flex-shrink-0">
                                                <span class="text-white font-semibold text-sm" x-text="cliente.nombre.substring(0, 2).toUpperCase()"></span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="font-medium text-gray-900 truncate" x-text="cliente.nombre"></p>
                                                <p class="text-xs text-gray-500 truncate" x-text="cliente.telefono || cliente.email || 'Sin contacto'"></p>
                                            </div>
                                            <template x-if="cliente.total_pedidos > 0">
                                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full" x-text="cliente.total_pedidos + ' pedidos'"></span>
                                            </template>
                                            <svg class="w-4 h-4 text-amber-500 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </button>
                                    </template>
                                </div>
                            </div>
                            
                            {{-- Footer compacto --}}
                            <div class="px-4 py-3 border-t border-gray-100 bg-gray-50 flex items-center justify-between">
                                <span class="text-xs text-gray-500">
                                    <span class="font-medium text-amber-600" x-text="clientesFiltrados.length"></span> cliente(s)
                                </span>
                                <button type="button" @click="showClienteModal = false" class="text-sm text-gray-600 hover:text-gray-800">
                                    Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                @if($presupuestosAprobados->count() > 0)
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-4">Crear desde Presupuesto Aprobado</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($presupuestosAprobados as $presupuesto)
                        <button type="button" 
                                @click="cargarPresupuesto({{ $presupuesto->id }})"
                                class="p-4 border-2 border-cream-200 rounded-xl text-left hover:border-brand-500 hover:bg-brand-50 transition-colors">
                            <p class="font-medium text-pastry-dark">{{ $presupuesto->cliente_nombre }}</p>
                            <p class="text-sm text-gray-500">{{ $presupuesto->items->count() }} items - ${{ number_format($presupuesto->total, 2) }}</p>
                            <p class="text-xs text-gray-400 mt-1">Entrega: {{ $presupuesto->fecha_entrega->format('d/m/Y') }}</p>
                        </button>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <div class="card overflow-hidden">
                    {{-- Header con fondo --}}
                    <div class="px-5 py-4 bg-gradient-to-r from-amber-50 via-orange-50 to-yellow-50 border-b border-amber-100">
                        <h3 class="font-semibold text-pastry-dark">Datos del Cliente</h3>
                    </div>
                    
                    <div class="p-5 space-y-4">
                    
                    {{-- Indicador de cliente seleccionado - Responsive --}}
                    <div x-show="clienteSeleccionado" x-cloak 
                         class="p-3 sm:p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl">
                        <div class="flex items-start sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center flex-shrink-0 shadow-lg shadow-green-200">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-green-800">Cliente seleccionado</p>
                                    <p class="text-sm text-green-600 truncate" x-text="clienteSeleccionado?.nombre"></p>
                                    <p class="text-xs text-green-500 truncate sm:hidden" x-text="clienteSeleccionado?.telefono || clienteSeleccionado?.email || ''"></p>
                                </div>
                            </div>
                            <button type="button" @click="limpiarCliente()" 
                                    class="p-2 text-green-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <input type="hidden" name="cliente_id" x-model="clienteId">
                    
                    {{-- Nombre - Con botón de búsqueda al lado --}}
                    <div>
                        <label class="form-label">Nombre del Cliente *</label>
                        <div class="flex items-stretch gap-2">
                            <input type="text" name="cliente_nombre" x-model="cliente_nombre" class="form-input flex-1" placeholder="Nombre completo" required>
                            <button type="button"
                                    @click="showClienteModal = true"
                                    class="inline-flex items-center gap-2 px-4 text-sm font-medium text-white bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 rounded-xl transition-all shadow-sm hover:shadow-md whitespace-nowrap">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Buscar Cliente
                            </button>
                        </div>
                    </div>
                    
                    {{-- Teléfono y Email - Responsive grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Teléfono</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </span>
                                <input type="text" name="cliente_telefono" x-model="cliente_telefono" class="form-input pl-10" placeholder="(000) 000-0000">
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Email</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </span>
                                <input type="email" name="cliente_email" x-model="cliente_email" class="form-input pl-10" placeholder="correo@ejemplo.com">
                            </div>
                        </div>
                    </div>
                    
                    {{-- Dirección --}}
                    <div>
                        <label class="form-label">Dirección</label>
                        <div class="relative">
                            <span class="absolute left-3 top-3 text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <textarea name="cliente_direccion" x-model="cliente_direccion" rows="2" class="form-input pl-10" placeholder="Calle, número, colonia, ciudad..."></textarea>
                        </div>
                    </div>
                    </div>
                </div>
                
                <div class="card card-body space-y-4">
                    <h3 class="font-semibold text-pastry-dark">Detalles de la Venta</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Fecha de Entrega *</label>
                            <input type="date" name="fecha_entrega" x-model="fecha_entrega" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Método de Pago</label>
                            <select name="metodo_pago" x-model="metodo_pago" class="form-select">
                                <option value="">Seleccionar...</option>
                                <option value="efectivo">Efectivo</option>
                                <option value="transferencia">Transferencia</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="card card-body">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-pastry-dark">Productos</h3>
                        <div class="flex gap-2">
                            <button type="button" @click="showRecetaModal = true" class="btn btn-primary btn-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Buscar Receta
                            </button>
                            <button type="button" @click="addCustomItem()" class="btn btn-secondary btn-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Producto Personalizado
                            </button>
                        </div>
                    </div>
                    
                    {{-- Lista de productos agregados --}}
                    <div class="space-y-3">
                        <template x-if="items.length === 0 || (items.length === 1 && !items[0].receta_id && !items[0].nombre)">
                            <div class="text-center py-8 bg-cream-50 rounded-xl border-2 border-dashed border-cream-300">
                                <div class="w-16 h-16 rounded-full bg-brand-100 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                                    </svg>
                                </div>
                                <p class="text-gray-600 font-medium mb-1">No hay productos agregados</p>
                                <p class="text-sm text-gray-400">Haz clic en "Buscar Receta" para agregar productos</p>
                            </div>
                        </template>
                        
                        <template x-for="(item, index) in items" :key="index">
                            <div x-show="item.receta_id || item.nombre" class="bg-white border-2 border-cream-200 rounded-xl overflow-hidden hover:border-brand-300 transition-colors">
                                <div class="flex items-stretch">
                                    {{-- Imagen de la receta --}}
                                    <div class="w-24 h-24 flex-shrink-0 bg-gradient-to-br from-brand-100 to-brand-200">
                                        <template x-if="item.imagen">
                                            <img :src="item.imagen" :alt="item.nombre" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!item.imagen">
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-10 h-10 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                                                </svg>
                                            </div>
                                        </template>
                                    </div>
                                    
                                    {{-- Info del producto --}}
                                    <div class="flex-1 p-4">
                                        <div class="flex items-start justify-between gap-4">
                                            <div class="flex-1 min-w-0">
                                                <template x-if="item.receta_id && item.receta_id !== 'custom'">
                                                    <div>
                                                        <h4 class="font-semibold text-pastry-dark" x-text="item.nombre"></h4>
                                                        <p class="text-sm text-gray-500 line-clamp-1" x-text="item.descripcion || 'Sin descripción'"></p>
                                                    </div>
                                                </template>
                                                <template x-if="item.receta_id === 'custom' || (!item.receta_id && item.nombre)">
                                                    <div>
                                                        <input type="text" x-model="item.nombre" class="font-semibold text-pastry-dark bg-transparent border-0 border-b border-dashed border-gray-300 focus:border-brand-500 focus:ring-0 p-0 w-full" placeholder="Nombre del producto">
                                                        <input type="text" x-model="item.descripcion" class="text-sm text-gray-500 bg-transparent border-0 focus:ring-0 p-0 w-full mt-1" placeholder="Descripción (opcional)">
                                                    </div>
                                                </template>
                                            </div>
                                            <button type="button" @click="removeItem(index)" class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </div>
                                        
                                        {{-- Controles de cantidad y precio --}}
                                        <div class="flex items-center gap-4 mt-3">
                                            <div class="flex items-center gap-2">
                                                <button type="button" @click="item.cantidad = Math.max(1, item.cantidad - 1); calcularSubtotal(index)" class="w-8 h-8 flex items-center justify-center bg-cream-100 hover:bg-cream-200 rounded-lg transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                                </button>
                                                <input type="number" x-model="item.cantidad" @input="calcularSubtotal(index)" min="1" class="w-16 text-center font-semibold border-cream-300 rounded-lg focus:border-brand-500 focus:ring-brand-500">
                                                <button type="button" @click="item.cantidad++; calcularSubtotal(index)" class="w-8 h-8 flex items-center justify-center bg-cream-100 hover:bg-cream-200 rounded-lg transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                </button>
                                            </div>
                                            
                                            <div class="flex items-center gap-1">
                                                <span class="text-sm text-gray-500">×</span>
                                                <div class="relative">
                                                    <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                                                    <input type="text" 
                                                           :value="formatMoney(item.precio_unitario)"
                                                           @focus="$event.target.value = item.precio_unitario || ''"
                                                           @blur="item.precio_unitario = parseMoney($event.target.value); calcularSubtotal(index); $event.target.value = formatMoney(item.precio_unitario)"
                                                           class="w-28 pl-6 pr-2 text-right font-medium border-cream-300 rounded-lg focus:border-brand-500 focus:ring-brand-500">
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-center gap-1 ml-auto">
                                                <span class="text-sm text-gray-500">=</span>
                                                <span class="text-lg font-bold text-brand-600">$<span x-text="formatMoney(item.subtotal)"></span></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <input type="hidden" name="items_data" :value="JSON.stringify(items)">
                    <input type="hidden" name="presupuesto_id" :value="presupuesto_id">
                </div>
                
                {{-- Modal de búsqueda de recetas - PORTAL --}}
                <template x-teleport="body">
                    <div x-show="showRecetaModal" 
                         x-cloak
                         class="fixed inset-0 z-[9999] overflow-y-auto"
                         @keydown.escape.window="showRecetaModal = false">
                        
                        {{-- Overlay --}}
                        <div x-show="showRecetaModal"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             class="fixed inset-0 bg-black/60 backdrop-blur-sm" 
                             @click="showRecetaModal = false"></div>
                        
                        {{-- Modal Container --}}
                        <div class="fixed inset-0 z-10 overflow-y-auto">
                            <div class="flex min-h-full items-center justify-center p-4">
                                <div x-show="showRecetaModal"
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-200"
                                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                                     class="relative bg-white rounded-2xl shadow-2xl w-full max-w-6xl max-h-[90vh] flex flex-col overflow-hidden"
                                     @click.stop>
                                    
                                    {{-- Header del modal --}}
                                    <div class="flex items-center justify-between px-6 py-5 border-b border-cream-200 bg-gradient-to-r from-amber-50 via-orange-50 to-rose-50">
                                        <div>
                                            <h3 class="text-xl font-bold text-pastry-dark flex items-center gap-3">
                                                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                                                    </svg>
                                                </span>
                                                Seleccionar Receta
                                            </h3>
                                            <p class="text-sm text-gray-500 mt-1 ml-[52px]">Busca y selecciona una receta para agregar a la venta</p>
                                        </div>
                                        <button type="button" @click="showRecetaModal = false" class="p-2.5 hover:bg-red-100 hover:text-red-600 rounded-xl transition-all">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    {{-- Buscador --}}
                                    <div class="px-6 py-4 border-b border-cream-100 bg-cream-50/30">
                                        <div class="relative max-w-2xl mx-auto">
                                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                            <input type="text" 
                                                   x-model="recetaSearch"
                                                   placeholder="Buscar recetas por nombre o descripción..." 
                                                   class="w-full pl-12 pr-4 py-3.5 rounded-xl border-cream-300 focus:border-brand-500 focus:ring-brand-500 text-lg shadow-sm">
                                        </div>
                                    </div>
                                    
                                    {{-- Lista de recetas --}}
                                    <div class="flex-1 overflow-y-auto px-6 py-6">
                                        <template x-if="recetasFiltradas.length === 0">
                                            <div class="text-center py-16">
                                                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center mx-auto mb-6">
                                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                                                    </svg>
                                                </div>
                                                <h4 class="text-lg font-semibold text-gray-600 mb-2" x-text="recetaSearch ? 'No se encontraron recetas' : 'No hay recetas disponibles'"></h4>
                                                <p class="text-gray-400" x-text="recetaSearch ? 'Intenta con otro término de búsqueda' : 'Crea recetas primero para poder agregarlas a ventas'"></p>
                                            </div>
                                        </template>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                            <template x-for="receta in recetasFiltradas" :key="receta.id">
                                                <button type="button"
                                                        @click="seleccionarReceta(receta)"
                                                        class="text-left bg-white hover:bg-gradient-to-br hover:from-amber-50 hover:to-orange-50 rounded-xl border-2 border-cream-200 hover:border-amber-300 transition-all group shadow-sm hover:shadow-lg overflow-hidden">
                                                    {{-- Imagen --}}
                                                    <div class="h-36 bg-gradient-to-br from-brand-100 to-brand-200 relative overflow-hidden">
                                                        <template x-if="receta.imagen_url">
                                                            <img :src="receta.imagen_url" :alt="receta.nombre" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                                        </template>
                                                        <template x-if="!receta.imagen_url">
                                                            <div class="w-full h-full flex items-center justify-center">
                                                                <svg class="w-16 h-16 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                                                                </svg>
                                                            </div>
                                                        </template>
                                                        {{-- Badge de precio --}}
                                                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full shadow-lg">
                                                            <span class="font-bold text-brand-600">$<span x-text="parseFloat(receta.precio_venta || 0).toLocaleString('es-MX', {minimumFractionDigits: 2})"></span></span>
                                                        </div>
                                                    </div>
                                                    
                                                    {{-- Info --}}
                                                    <div class="p-4">
                                                        <h4 class="font-bold text-pastry-dark group-hover:text-amber-700 transition-colors line-clamp-1" x-text="receta.nombre"></h4>
                                                        <p class="text-sm text-gray-500 mt-1 line-clamp-2 h-10" x-text="receta.descripcion || 'Sin descripción'"></p>
                                                        
                                                        <div class="flex items-center justify-between mt-3 pt-3 border-t border-cream-200">
                                                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                                </svg>
                                                                <span x-text="(receta.tiempo_total || 30) + ' min'"></span>
                                                            </div>
                                                            <div class="flex items-center gap-1 text-amber-600 opacity-0 group-hover:opacity-100 transition-opacity">
                                                                <span class="text-sm font-medium">Agregar</span>
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                                </svg>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                    
                                    {{-- Footer --}}
                                    <div class="px-6 py-4 border-t border-cream-200 bg-gradient-to-r from-cream-50 to-amber-50/30">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm text-gray-600">
                                                <span class="font-semibold text-amber-600" x-text="recetasFiltradas.length"></span> receta(s) disponible(s)
                                            </p>
                                            <button type="button" @click="showRecetaModal = false" class="btn btn-secondary">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Cerrar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
                
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-4">Notas</h3>
                    <textarea name="notas" x-model="notas" rows="3" class="form-input" placeholder="Notas adicionales..."></textarea>
                </div>
            </div>
            
            <div class="space-y-6">
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-4">Resumen</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Productos</span>
                            <span class="font-medium" x-text="items.length + ' item(s)'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium">$<span x-text="formatMoney(total)"></span></span>
                        </div>
                        <div class="border-t border-cream-200 pt-3">
                            <div class="flex justify-between text-lg">
                                <span class="font-semibold text-pastry-dark">Total</span>
                                <span class="font-bold text-green-600">$<span x-text="formatMoney(total)"></span></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card card-body">
                    <button type="submit" class="btn btn-primary w-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Registrar Venta
                    </button>
                    <a href="{{ route('ventas.index') }}" class="btn btn-secondary w-full mt-3">Cancelar</a>
                </div>
            </div>
        </div>
    </form>
    
    @push('scripts')
    <script>
        function ventaForm(recetas, presupuestos, clientes) {
            return {
                recetas: recetas,
                presupuestos: presupuestos,
                clientes: clientes,
                presupuesto_id: null,
                cliente_nombre: '',
                cliente_telefono: '',
                cliente_email: '',
                cliente_direccion: '',
                fecha_entrega: '',
                metodo_pago: '',
                notas: '',
                items: [],
                total: 0,
                
                // Modal de clientes
                showClienteModal: false,
                clienteSearch: '',
                clienteSeleccionado: null,
                clienteId: '',
                
                // Modal de recetas
                showRecetaModal: false,
                recetaSearch: '',
                
                get clientesFiltrados() {
                    if (!this.clienteSearch.trim()) return this.clientes;
                    const termino = this.clienteSearch.toLowerCase();
                    return this.clientes.filter(c => 
                        c.nombre.toLowerCase().includes(termino) ||
                        (c.telefono && c.telefono.toLowerCase().includes(termino)) ||
                        (c.email && c.email.toLowerCase().includes(termino))
                    );
                },
                
                get recetasFiltradas() {
                    if (!this.recetaSearch.trim()) return this.recetas;
                    const termino = this.recetaSearch.toLowerCase();
                    return this.recetas.filter(r => 
                        r.nombre.toLowerCase().includes(termino) ||
                        (r.descripcion && r.descripcion.toLowerCase().includes(termino))
                    );
                },
                
                init() {
                    this.calcularTotal();
                },
                
                seleccionarCliente(cliente) {
                    this.clienteSeleccionado = cliente;
                    this.clienteId = cliente.id;
                    this.cliente_nombre = cliente.nombre;
                    this.cliente_telefono = cliente.telefono || '';
                    this.cliente_email = cliente.email || '';
                    this.cliente_direccion = cliente.direccion || '';
                    this.showClienteModal = false;
                    this.clienteSearch = '';
                },
                
                limpiarCliente() {
                    this.clienteSeleccionado = null;
                    this.clienteId = '';
                    this.cliente_nombre = '';
                    this.cliente_telefono = '';
                    this.cliente_email = '';
                    this.cliente_direccion = '';
                },
                
                formatNumber(value) {
                    const num = parseFloat(value) || 0;
                    return num.toFixed(2);
                },
                
                formatMoney(value) {
                    const num = parseFloat(value) || 0;
                    return num.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                },
                
                parseMoney(value) {
                    if (typeof value === 'number') return value;
                    if (!value) return 0;
                    return parseFloat(value.toString().replace(/[^0-9.\-]/g, '')) || 0;
                },
                
                seleccionarReceta(receta) {
                    const newItem = {
                        receta_id: receta.id,
                        nombre: receta.nombre,
                        descripcion: receta.descripcion || '',
                        imagen: receta.imagen_url || null,
                        cantidad: 1,
                        precio_unitario: parseFloat(receta.precio_venta) || 0,
                        subtotal: parseFloat(receta.precio_venta) || 0
                    };
                    
                    this.items.push(newItem);
                    this.calcularTotal();
                    this.showRecetaModal = false;
                    this.recetaSearch = '';
                },
                
                addCustomItem() {
                    this.items.push({
                        receta_id: 'custom',
                        nombre: '',
                        descripcion: '',
                        imagen: null,
                        cantidad: 1,
                        precio_unitario: 0,
                        subtotal: 0
                    });
                },
                
                cargarPresupuesto(id) {
                    const presupuesto = this.presupuestos.find(p => p.id === id);
                    if (presupuesto) {
                        this.presupuesto_id = presupuesto.id;
                        this.cliente_nombre = presupuesto.cliente_nombre;
                        this.cliente_telefono = presupuesto.cliente_telefono || '';
                        this.cliente_email = presupuesto.cliente_email || '';
                        this.cliente_direccion = presupuesto.cliente_direccion || '';
                        this.fecha_entrega = presupuesto.fecha_entrega ? presupuesto.fecha_entrega.split('T')[0] : '';
                        this.notas = presupuesto.notas || '';
                        
                        this.items = presupuesto.items.map(item => ({
                            receta_id: item.receta_id || 'custom',
                            nombre: item.nombre,
                            descripcion: item.descripcion || '',
                            imagen: null,
                            cantidad: parseInt(item.cantidad) || 1,
                            precio_unitario: parseFloat(item.precio_unitario) || 0,
                            subtotal: parseFloat(item.subtotal) || 0
                        }));
                        
                        this.calcularTotal();
                    }
                },
                
                addItem() {
                    this.items.push({ receta_id: '', nombre: '', descripcion: '', imagen: null, cantidad: 1, precio_unitario: 0, subtotal: 0 });
                },
                
                removeItem(index) {
                    this.items.splice(index, 1);
                    this.calcularTotal();
                },
                
                updatePrecio(index) {
                    const recetaId = this.items[index].receta_id;
                    if (recetaId && recetaId !== 'custom' && recetaId !== '') {
                        const receta = this.recetas.find(r => r.id == recetaId);
                        if (receta) {
                            this.items[index].nombre = receta.nombre;
                            this.items[index].descripcion = receta.descripcion || '';
                            this.items[index].imagen = receta.imagen_url || null;
                            this.items[index].precio_unitario = parseFloat(receta.precio_venta) || 0;
                            this.calcularSubtotal(index);
                        }
                    } else if (recetaId === 'custom') {
                        this.items[index].nombre = '';
                        this.items[index].descripcion = '';
                        this.items[index].imagen = null;
                        this.items[index].precio_unitario = 0;
                        this.calcularSubtotal(index);
                    } else {
                        this.items[index].nombre = '';
                        this.items[index].descripcion = '';
                        this.items[index].imagen = null;
                        this.items[index].precio_unitario = 0;
                        this.calcularSubtotal(index);
                    }
                },
                
                calcularSubtotal(index) {
                    const item = this.items[index];
                    const cantidad = parseFloat(item.cantidad) || 0;
                    const precio = parseFloat(item.precio_unitario) || 0;
                    item.subtotal = cantidad * precio;
                    this.calcularTotal();
                },
                
                calcularTotal() {
                    let nuevoTotal = 0;
                    this.items.forEach(item => {
                        nuevoTotal += parseFloat(item.subtotal) || 0;
                    });
                    this.total = nuevoTotal;
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
