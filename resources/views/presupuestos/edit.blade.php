<x-app-layout>
    <x-slot name="title">Editar Presupuesto</x-slot>
    
    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('presupuestos.show', $presupuesto) }}" class="p-2 hover:bg-cream-200 rounded-xl">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="page-title">Editar Presupuesto</h1>
                <p class="page-subtitle">Modifica los datos del presupuesto #{{ $presupuesto->id }}</p>
            </div>
        </div>
    </div>
    
    <form action="{{ route('presupuestos.update', $presupuesto) }}" method="POST"
          x-data="presupuestoForm({{ json_encode($recetas) }}, {{ json_encode($presupuesto->items) }}, {{ json_encode($clientes ?? []) }}, {{ json_encode($presupuesto->cliente) }})">
        @csrf
        @method('PUT')
        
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
                            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200 bg-gradient-to-r from-fuchsia-500 to-purple-600">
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
                                           class="w-full px-4 py-3 rounded-xl border border-cream-300 bg-white focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/20 text-sm transition-all shadow-sm">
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
                            <div class="max-h-80 overflow-y-auto scrollbar-thin scrollbar-thumb-fuchsia-300 scrollbar-track-gray-100">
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
                                                class="w-full px-4 py-3 text-left hover:bg-fuchsia-50 transition-colors flex items-center gap-3 group">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-fuchsia-400 to-purple-500 flex items-center justify-center flex-shrink-0">
                                                <span class="text-white font-semibold text-sm" x-text="cliente.nombre.substring(0, 2).toUpperCase()"></span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="font-medium text-gray-900 truncate" x-text="cliente.nombre"></p>
                                                <p class="text-xs text-gray-500 truncate" x-text="cliente.telefono || cliente.email || 'Sin contacto'"></p>
                                            </div>
                                            <template x-if="cliente.total_pedidos > 0">
                                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full" x-text="cliente.total_pedidos + ' pedidos'"></span>
                                            </template>
                                            <svg class="w-4 h-4 text-fuchsia-500 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </button>
                                    </template>
                                </div>
                            </div>
                            
                            {{-- Footer compacto --}}
                            <div class="px-4 py-3 border-t border-gray-100 bg-gray-50 flex items-center justify-between">
                                <span class="text-xs text-gray-500">
                                    <span class="font-medium text-fuchsia-600" x-text="clientesFiltrados.length"></span> cliente(s)
                                </span>
                                <button type="button" @click="showClienteModal = false" class="text-xs text-gray-600 hover:text-gray-800 font-medium">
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
                {{-- Datos del Cliente --}}
                <div class="card overflow-hidden">
                    {{-- Header con fondo --}}
                    <div class="px-5 py-4 bg-gradient-to-r from-fuchsia-50 via-purple-50 to-pink-50 border-b border-fuchsia-100">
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
                            <input type="text" name="cliente_nombre" x-model="clienteNombre" class="form-input flex-1" placeholder="Nombre completo" required>
                            <button type="button"
                                    @click="showClienteModal = true"
                                    class="inline-flex items-center gap-2 px-4 text-sm font-medium text-white bg-gradient-to-r from-fuchsia-500 to-purple-600 hover:from-fuchsia-600 hover:to-purple-700 rounded-xl transition-all shadow-sm hover:shadow-md whitespace-nowrap">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Buscar Cliente
                            </button>
                        </div>
                        @error('cliente_nombre')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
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
                                <input type="text" name="cliente_telefono" x-model="clienteTelefono" class="form-input pl-10" placeholder="(000) 000-0000">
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
                                <input type="email" name="cliente_email" x-model="clienteEmail" class="form-input pl-10" placeholder="correo@ejemplo.com">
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
                            <textarea name="cliente_direccion" rows="2" class="form-input pl-10" x-model="clienteDireccion" placeholder="Calle, número, colonia, ciudad..."></textarea>
                        </div>
                    </div>
                    </div>
                </div>
                
                {{-- Fechas --}}
                <div class="card card-body space-y-4">
                    <h3 class="font-semibold text-pastry-dark flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Fechas
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Fecha de Entrega *</label>
                            <input type="date" name="fecha_entrega" value="{{ old('fecha_entrega', $presupuesto->fecha_entrega?->format('Y-m-d')) }}" class="form-input" required>
                            @error('fecha_entrega')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="form-label">Fecha del Evento</label>
                            <input type="date" name="fecha_evento" value="{{ old('fecha_evento', $presupuesto->fecha_evento?->format('Y-m-d')) }}" class="form-input">
                        </div>
                    </div>
                </div>
                
                {{-- Productos --}}
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        Productos
                    </h3>
                    
                    <div class="space-y-3">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="p-4 bg-cream-50 rounded-xl border border-cream-200">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                                    <div class="md:col-span-4">
                                        <label class="form-label text-xs">Producto</label>
                                        <select x-model="item.receta_id" @change="updatePrecio(index)" class="form-select text-sm">
                                            <option value="">Seleccionar receta...</option>
                                            <template x-for="receta in recetas" :key="receta.id">
                                                <option :value="receta.id" x-text="receta.nombre"></option>
                                            </template>
                                            <option value="custom">-- Producto personalizado --</option>
                                        </select>
                                    </div>
                                    <div class="md:col-span-3" x-show="item.receta_id === 'custom' || item.receta_id === ''">
                                        <label class="form-label text-xs">Nombre</label>
                                        <input type="text" x-model="item.nombre" class="form-input text-sm" placeholder="Nombre del producto">
                                    </div>
                                    <div class="md:col-span-1">
                                        <label class="form-label text-xs">Cant.</label>
                                        <input type="number" x-model.number="item.cantidad" @input="calcularSubtotal(index)" min="1" class="form-input text-sm text-center">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="form-label text-xs">Precio Unit.</label>
                                        <div class="money-input-wrapper">
                                            <span class="currency-symbol text-xs">$</span>
                                            <input type="text"
                                                   :value="formatMoney(item.precio_unitario)"
                                                   @focus="$event.target.value = item.precio_unitario || ''"
                                                   @input="item.precio_unitario = parseMoney($event.target.value); calcularSubtotal(index); $event.target.value = formatMoney(parseMoney($event.target.value))"
                                                   @blur="item.precio_unitario = parseMoney($event.target.value); calcularSubtotal(index); $event.target.value = formatMoney(item.precio_unitario)"
                                                   inputmode="numeric"
                                                   class="money-input money-input-sm"
                                                   placeholder="0">
                                        </div>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="form-label text-xs">Subtotal</label>
                                        <div class="money-input-wrapper">
                                            <span class="currency-symbol text-xs">$</span>
                                            <input type="text" 
                                                   :value="formatMoney(item.subtotal || 0)" 
                                                   class="money-input money-input-sm money-display" 
                                                   readonly>
                                        </div>
                                    </div>
                                    <div class="md:col-span-12 md:col-span-1 flex justify-end">
                                        <button type="button" @click="removeItem(index)" 
                                                class="p-2 text-red-500 hover:bg-red-100 rounded-lg"
                                                x-show="items.length > 1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <button type="button" @click="addItem()" class="btn btn-secondary mt-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar Producto
                    </button>
                    
                    <input type="hidden" name="items_data" :value="JSON.stringify(items)">
                </div>
                
                {{-- Notas --}}
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Notas
                    </h3>
                    <textarea name="notas" rows="3" class="form-input" placeholder="Notas adicionales para el presupuesto...">{{ old('notas', $presupuesto->notas) }}</textarea>
                </div>
            </div>
            
            {{-- Panel lateral --}}
            <div class="space-y-6">
                {{-- Estado actual --}}
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-3">Estado Actual</h3>
                    @php
                        $estadoColors = [
                            'pendiente' => 'bg-amber-100 text-amber-700 border-amber-300',
                            'aprobado' => 'bg-green-100 text-green-700 border-green-300',
                            'rechazado' => 'bg-red-100 text-red-700 border-red-300',
                            'completado' => 'bg-blue-100 text-blue-700 border-blue-300',
                            'cancelado' => 'bg-gray-100 text-gray-700 border-gray-300',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium border {{ $estadoColors[$presupuesto->estado] ?? $estadoColors['pendiente'] }}">
                        {{ ucfirst($presupuesto->estado) }}
                    </span>
                </div>
                
                {{-- Resumen --}}
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        Resumen
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Productos</span>
                            <span class="font-medium text-pastry-dark" x-text="items.length"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium" x-text="'$' + formatMoney(total)"></span>
                        </div>
                        <div class="border-t border-cream-200 pt-3">
                            <div class="flex justify-between items-center text-lg">
                                <span class="font-semibold text-pastry-dark">Total</span>
                                <span class="font-bold text-green-600 text-xl" x-text="'$' + formatMoney(total)"></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Acciones --}}
                <div class="card card-body space-y-3">
                    <button type="submit" class="btn btn-primary w-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Guardar Cambios
                    </button>
                    <a href="{{ route('presupuestos.show', $presupuesto) }}" class="btn btn-secondary w-full">
                        Cancelar
                    </a>
                </div>
            </div>
        </div>
    </form>
    
    @push('scripts')
    <script>
        function presupuestoForm(recetas, existingItems, clientes, clienteActual) {
            return {
                recetas: recetas,
                clientes: clientes,
                items: [],
                total: 0,
                
                // Funciones de formato de moneda (puntos como miles, estilo colombiano)
                formatMoney(value) {
                    const num = parseInt(value) || 0;
                    if (!num) return '0';
                    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                },

                parseMoney(value) {
                    if (typeof value === 'number') return value;
                    if (!value) return 0;
                    return parseInt(value.toString().replace(/\./g, '').replace(/\D/g, '')) || 0;
                },
                
                // Cliente
                showClienteModal: false,
                clienteSearch: '',
                clienteSeleccionado: clienteActual || null,
                clienteId: clienteActual?.id || '{{ $presupuesto->cliente_id ?? '' }}',
                clienteNombre: '{{ old('cliente_nombre', $presupuesto->cliente_nombre) }}',
                clienteTelefono: '{{ old('cliente_telefono', $presupuesto->cliente_telefono) }}',
                clienteEmail: '{{ old('cliente_email', $presupuesto->cliente_email) }}',
                clienteDireccion: `{{ old('cliente_direccion', $presupuesto->cliente_direccion) }}`,
                
                get clientesFiltrados() {
                    if (!this.clienteSearch.trim()) return this.clientes;
                    const termino = this.clienteSearch.toLowerCase();
                    return this.clientes.filter(c => 
                        c.nombre.toLowerCase().includes(termino) ||
                        (c.email && c.email.toLowerCase().includes(termino)) ||
                        (c.telefono && c.telefono.includes(termino))
                    );
                },
                
                seleccionarCliente(cliente) {
                    this.clienteSeleccionado = cliente;
                    this.clienteId = cliente.id;
                    this.clienteNombre = cliente.nombre;
                    this.clienteTelefono = cliente.telefono || '';
                    this.clienteEmail = cliente.email || '';
                    this.clienteDireccion = cliente.direccion || '';
                    this.showClienteModal = false;
                    this.clienteSearch = '';
                },
                
                limpiarCliente() {
                    this.clienteSeleccionado = null;
                    this.clienteId = '';
                    // No limpiamos los otros campos para mantener los datos actuales
                },
                
                init() {
                    // Cargar items existentes
                    if (existingItems && existingItems.length > 0) {
                        this.items = existingItems.map(item => ({
                            receta_id: item.receta_id ? String(item.receta_id) : 'custom',
                            nombre: item.nombre || '',
                            descripcion: item.descripcion || '',
                            cantidad: parseInt(item.cantidad) || 1,
                            precio_unitario: parseFloat(item.precio_unitario) || 0,
                            subtotal: parseFloat(item.subtotal) || 0
                        }));
                    } else {
                        this.items = [{ receta_id: '', nombre: '', descripcion: '', cantidad: 1, precio_unitario: 0, subtotal: 0 }];
                    }
                    this.calcularTotal();
                },
                
                addItem() {
                    this.items.push({ receta_id: '', nombre: '', descripcion: '', cantidad: 1, precio_unitario: 0, subtotal: 0 });
                },
                
                removeItem(index) {
                    if (this.items.length > 1) {
                        this.items.splice(index, 1);
                        this.calcularTotal();
                    }
                },
                
                updatePrecio(index) {
                    const recetaId = this.items[index].receta_id;
                    if (recetaId && recetaId !== 'custom' && recetaId !== '') {
                        const receta = this.recetas.find(r => r.id == recetaId);
                        if (receta) {
                            this.items[index].nombre = receta.nombre;
                            this.items[index].descripcion = receta.descripcion || '';
                            this.items[index].precio_unitario = parseFloat(receta.precio_venta) || 0;
                            this.calcularSubtotal(index);
                        }
                    } else if (recetaId === 'custom') {
                        this.items[index].nombre = '';
                        this.items[index].descripcion = '';
                        this.items[index].precio_unitario = 0;
                        this.calcularSubtotal(index);
                    }
                },
                
                calcularSubtotal(index) {
                    const item = this.items[index];
                    item.subtotal = (parseFloat(item.cantidad) || 0) * (parseFloat(item.precio_unitario) || 0);
                    this.calcularTotal();
                },
                
                calcularTotal() {
                    this.total = this.items.reduce((sum, item) => sum + (parseFloat(item.subtotal) || 0), 0);
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
