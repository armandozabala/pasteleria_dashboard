<x-app-layout>
    <x-slot name="title">Presupuestos</x-slot>

    {{-- Flatpickr CSS --}}

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/airbnb.css">
    <style>
        .flatpickr-calendar {
            border-radius: 16px !important;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
            border: 1px solid #e5e7eb !important;
        }
        .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange {
            background: #d946ef !important;
            border-color: #d946ef !important;
        }
        .flatpickr-day.inRange {
            background: #fae8ff !important;
            border-color: #fae8ff !important;
            box-shadow: -5px 0 0 #fae8ff, 5px 0 0 #fae8ff !important;
        }
        .flatpickr-day:hover {
            background: #f5d0fe !important;
            border-color: #f5d0fe !important;
        }
    </style>
    
    <div x-data="{
        showDeleteModal: false,
        presupuestoToDelete: null,
        openDeleteModal(url, nombre, numero) {
            this.presupuestoToDelete = { url, nombre, numero };
            this.showDeleteModal = true;
        },
        closeDeleteModal() {
            this.showDeleteModal = false;
            this.presupuestoToDelete = null;
        }
    }">

    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title">Presupuestos</h1>
            <p class="page-subtitle">Gestiona las cotizaciones para tus clientes</p>
        </div>
        <a href="{{ route('presupuestos.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuevo Presupuesto
        </a>
    </div>
    
    <div class="card">
        {{-- Filtros --}}
        <div class="px-6 py-4 border-b border-cream-200">
            <form method="GET" action="{{ route('presupuestos.index') }}" id="filterForm">
                <input type="hidden" name="fecha_entrega_desde" id="fecha_entrega_desde" value="{{ request('fecha_entrega_desde') }}">
                <input type="hidden" name="fecha_entrega_hasta" id="fecha_entrega_hasta" value="{{ request('fecha_entrega_hasta') }}">
                <input type="hidden" name="fecha_creacion_desde" id="fecha_creacion_desde" value="{{ request('fecha_creacion_desde') }}">
                <input type="hidden" name="fecha_creacion_hasta" id="fecha_creacion_hasta" value="{{ request('fecha_creacion_hasta') }}">
                
                {{-- Fila principal de filtros --}}
                <div class="flex flex-wrap items-center gap-3">
                    {{-- Buscador --}}
                    <div class="relative flex-1 min-w-[180px] max-w-sm">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" 
                               name="buscar"
                               value="{{ request('buscar') }}"
                               placeholder="Buscar cliente..." 
                               class="w-full pl-12 pr-4 py-2.5 rounded-xl border border-cream-300 bg-white focus:border-fuchsia-500 focus:ring-fuchsia-500 text-sm transition-colors shadow-sm">
                    </div>
                    
                    {{-- Estado --}}
                    <select name="estado" class="py-2.5 px-4 rounded-xl border border-cream-300 bg-white focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/20 text-sm transition-all shadow-sm w-36">
                        <option value="">Estado</option>
                        <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="aprobado" {{ request('estado') == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                        <option value="rechazado" {{ request('estado') == 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                    </select>
                    
                    {{-- Selector de rango de fecha de entrega --}}
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 text-fuchsia-500 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               id="dateRangeEntrega"
                               placeholder="Fecha entrega..." 
                               readonly
                               class="w-48 pl-10 pr-4 py-2.5 rounded-xl border border-cream-300 bg-white focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/20 text-sm transition-all shadow-sm cursor-pointer">
                    </div>
                    
                    {{-- Selector de rango de fecha de creación --}}
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 text-fuchsia-500 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               id="dateRangeCreacion"
                               placeholder="Fecha creación..." 
                               readonly
                               class="w-48 pl-10 pr-4 py-2.5 rounded-xl border border-cream-300 bg-white focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/20 text-sm transition-all shadow-sm cursor-pointer">
                    </div>
                    
                    {{-- Botón buscar --}}
                    <button type="submit" class="btn btn-primary py-2.5 px-5 shadow-sm">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Buscar
                    </button>
                    
                    {{-- Limpiar --}}
                    @if(request()->hasAny(['buscar', 'estado', 'fecha_entrega_desde', 'fecha_entrega_hasta', 'fecha_creacion_desde', 'fecha_creacion_hasta']))
                        <a href="{{ route('presupuestos.index') }}" 
                           class="p-2.5 rounded-xl border border-cream-300 bg-white text-gray-400 hover:text-red-500 hover:border-red-300 hover:bg-red-50 transition-all shadow-sm" 
                           title="Limpiar filtros">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>
        
        @php $hayFiltros = request()->hasAny(['buscar', 'estado', 'fecha_entrega_desde', 'fecha_entrega_hasta', 'fecha_creacion_desde', 'fecha_creacion_hasta']); @endphp

        @if($presupuestos->isEmpty() && !$hayFiltros)
            {{-- Empty state: sin presupuestos aún --}}
            <div class="overflow-hidden">
                <div class="h-2 bg-gradient-to-r from-fuchsia-400 via-pink-400 to-rose-400"></div>
                <div class="px-12 py-16 flex flex-col items-center text-center" style="gap: 3.5rem">
                    {{-- Ilustración --}}
                    <div class="relative">
                        <div class="w-28 h-28 rounded-3xl bg-gradient-to-br from-fuchsia-100 via-pink-100 to-rose-100 flex items-center justify-center shadow-lg">
                            <svg class="w-14 h-14 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <span class="absolute -top-2 -right-2 w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center text-base shadow">💰</span>
                        <span class="absolute -bottom-1 -left-3 w-7 h-7 bg-emerald-100 rounded-full flex items-center justify-center text-sm shadow">✅</span>
                    </div>

                    {{-- Texto --}}
                    <div class="flex flex-col items-center gap-3">
                        <h3 class="text-2xl font-display font-bold text-pastry-dark">
                            ¡Crea tu primer presupuesto!
                        </h3>
                        <p class="text-gray-500 max-w-md leading-relaxed">
                            Los presupuestos te permiten cotizar pedidos de forma profesional, hacer seguimiento de clientes y llevar un control claro de tus ventas.
                        </p>
                    </div>

                    {{-- Beneficios --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 w-full max-w-2xl px-4">
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-fuchsia-50 border border-fuchsia-100">
                            <span class="w-11 h-11 rounded-xl bg-fuchsia-100 flex items-center justify-center text-xl">📋</span>
                            <p class="text-sm font-semibold text-fuchsia-800">Cotizaciones pro</p>
                            <p class="text-xs text-fuchsia-600 text-center leading-relaxed">Genera PDFs listos para enviar a tus clientes</p>
                        </div>
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-pink-50 border border-pink-100">
                            <span class="w-11 h-11 rounded-xl bg-pink-100 flex items-center justify-center text-xl">👥</span>
                            <p class="text-sm font-semibold text-pink-800">Control de clientes</p>
                            <p class="text-xs text-pink-600 text-center leading-relaxed">Historial de pedidos por cliente</p>
                        </div>
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-rose-50 border border-rose-100">
                            <span class="w-11 h-11 rounded-xl bg-rose-100 flex items-center justify-center text-xl">📅</span>
                            <p class="text-sm font-semibold text-rose-800">Fechas de entrega</p>
                            <p class="text-xs text-rose-600 text-center leading-relaxed">Organiza entregas y nunca pierdas un pedido</p>
                        </div>
                    </div>

                    <a href="{{ route('presupuestos.create') }}" class="btn btn-primary text-base px-8 py-3 shadow-lg hover:shadow-xl transition-shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Crear primer presupuesto
                    </a>
                </div>
            </div>

        @elseif($presupuestos->isEmpty() && $hayFiltros)
            {{-- Empty state: sin resultados de búsqueda --}}
            <div class="px-6 py-16 flex flex-col items-center text-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-pastry-dark">Sin resultados</p>
                    <p class="text-sm text-gray-500 mt-1">No se encontraron presupuestos con los filtros aplicados.</p>
                </div>
                <a href="{{ route('presupuestos.index') }}" class="text-sm text-fuchsia-600 hover:text-fuchsia-700 font-medium">
                    Limpiar filtros
                </a>
            </div>

        @else
            {{-- Tabla con datos --}}
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Cliente</th>
                            <th>Pedido</th>
                            <th>Creado</th>
                            <th>Entrega</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($presupuestos as $presupuesto)
                            <tr>
                                <td>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-fuchsia-100 text-fuchsia-700 font-mono font-semibold text-sm">
                                        {{ $presupuesto->numero_formateado }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-fuchsia-100 to-pink-100 flex items-center justify-center flex-shrink-0">
                                            <span class="text-fuchsia-600 font-semibold">{{ substr($presupuesto->cliente_nombre, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <p class="font-medium text-pastry-dark">{{ $presupuesto->cliente_nombre }}</p>
                                            @if($presupuesto->cliente_telefono)
                                                <p class="text-xs text-gray-500">{{ $presupuesto->cliente_telefono }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-50 text-blue-700 rounded-lg text-sm font-medium" title="Pedido #{{ $presupuesto->numero_pedido_cliente }} de este cliente">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        {{ $presupuesto->numero_pedido_cliente_formateado }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex flex-col">
                                        <span class="text-sm text-gray-700">{{ $presupuesto->created_at->format('d/m/Y') }}</span>
                                        <span class="text-xs text-gray-400">{{ $presupuesto->created_at->format('H:i') }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-1.5 text-sm text-gray-700">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $presupuesto->fecha_entrega->format('d/m/Y') }}
                                    </div>
                                </td>
                                <td class="font-bold text-green-600">${{ number_format($presupuesto->total, 2) }}</td>
                                <td>
                                    @php
                                        $estadoStyles = [
                                            'pendiente' => 'bg-amber-100 text-amber-700',
                                            'aprobado'  => 'bg-green-100 text-green-700',
                                            'rechazado' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $estadoStyles[$presupuesto->estado] ?? 'bg-gray-100 text-gray-700' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $presupuesto->estado === 'aprobado' ? 'bg-green-500' : ($presupuesto->estado === 'pendiente' ? 'bg-amber-500' : 'bg-red-500') }}"></span>
                                        {{ ucfirst($presupuesto->estado) }}
                                    </span>
                                </td>
                                <td class="!text-center">
                                    <div class="inline-flex items-center justify-center gap-1">
                                        <a href="{{ route('presupuestos.show', $presupuesto) }}"
                                           class="tooltip inline-flex items-center justify-center w-9 h-9 text-sky-600 bg-sky-50 hover:bg-sky-100 hover:text-sky-700 rounded-xl transition-all duration-200 hover:shadow-md"
                                           data-tooltip="Ver detalle">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('presupuestos.pdf', $presupuesto) }}" target="_blank"
                                           class="tooltip inline-flex items-center justify-center w-9 h-9 text-rose-600 bg-rose-50 hover:bg-rose-100 hover:text-rose-700 rounded-xl transition-all duration-200 hover:shadow-md"
                                           data-tooltip="Generar PDF">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('presupuestos.edit', $presupuesto) }}"
                                           class="tooltip inline-flex items-center justify-center w-9 h-9 text-fuchsia-600 bg-fuchsia-50 hover:bg-fuchsia-100 hover:text-fuchsia-700 rounded-xl transition-all duration-200 hover:shadow-md"
                                           data-tooltip="Editar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <button type="button"
                                                @click="openDeleteModal('{{ route('presupuestos.destroy', $presupuesto) }}', '{{ addslashes($presupuesto->cliente_nombre) }}', '{{ $presupuesto->numero_formateado }}')"
                                                class="tooltip inline-flex items-center justify-center w-9 h-9 text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 rounded-xl transition-all duration-200 hover:shadow-md"
                                                data-tooltip="Eliminar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($presupuestos->hasPages())
                <div class="px-6 py-4 border-t border-cream-200">
                    {{ $presupuestos->links() }}
                </div>
            @endif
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
                            <h3 class="text-xl font-bold text-gray-900 mb-2">¿Eliminar presupuesto?</h3>
                            <p class="text-gray-600 mb-1">Estás a punto de eliminar el presupuesto de:</p>
                            <p class="font-semibold text-pastry-dark text-lg" x-text="presupuestoToDelete?.nombre"></p>
                            <span class="inline-flex items-center px-2.5 py-1 mt-1 rounded-lg bg-fuchsia-100 text-fuchsia-700 font-mono font-semibold text-sm" x-text="presupuestoToDelete?.numero"></span>
                            <p class="text-sm text-gray-500 mt-3">Esta acción no se puede deshacer.</p>
                        </div>

                        {{-- Acciones --}}
                        <div class="px-6 py-4 bg-gray-50 flex gap-3">
                            <button type="button" @click="closeDeleteModal()" class="btn btn-secondary flex-1">
                                Cancelar
                            </button>
                            <form :action="presupuestoToDelete?.url" method="POST" class="flex-1">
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

    </div>{{-- /x-data --}}

    {{-- Flatpickr JS --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function formatDateForServer(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }
            
            function formatDateForDisplay(date) {
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                return `${day}/${month}/${year}`;
            }
            
            // Fecha de Entrega
            const fechaEntregaDesde = document.getElementById('fecha_entrega_desde');
            const fechaEntregaHasta = document.getElementById('fecha_entrega_hasta');
            
            flatpickr("#dateRangeEntrega", {
                mode: "range",
                dateFormat: "d/m/Y",
                locale: "es",
                allowInput: false,
                disableMobile: true,
                defaultDate: [
                    @if(request('fecha_entrega_desde'))"{{ request('fecha_entrega_desde') }}"@endif,
                    @if(request('fecha_entrega_hasta'))"{{ request('fecha_entrega_hasta') }}"@endif
                ],
                onChange: function(selectedDates) {
                    if (selectedDates.length === 2) {
                        fechaEntregaDesde.value = formatDateForServer(selectedDates[0]);
                        fechaEntregaHasta.value = formatDateForServer(selectedDates[1]);
                    } else if (selectedDates.length === 1) {
                        fechaEntregaDesde.value = formatDateForServer(selectedDates[0]);
                        fechaEntregaHasta.value = '';
                    } else {
                        fechaEntregaDesde.value = '';
                        fechaEntregaHasta.value = '';
                    }
                },
                onReady: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length === 2) {
                        instance.input.value = formatDateForDisplay(selectedDates[0]) + ' - ' + formatDateForDisplay(selectedDates[1]);
                    }
                }
            });
            
            // Fecha de Creación
            const fechaCreacionDesde = document.getElementById('fecha_creacion_desde');
            const fechaCreacionHasta = document.getElementById('fecha_creacion_hasta');
            
            flatpickr("#dateRangeCreacion", {
                mode: "range",
                dateFormat: "d/m/Y",
                locale: "es",
                allowInput: false,
                disableMobile: true,
                defaultDate: [
                    @if(request('fecha_creacion_desde'))"{{ request('fecha_creacion_desde') }}"@endif,
                    @if(request('fecha_creacion_hasta'))"{{ request('fecha_creacion_hasta') }}"@endif
                ],
                onChange: function(selectedDates) {
                    if (selectedDates.length === 2) {
                        fechaCreacionDesde.value = formatDateForServer(selectedDates[0]);
                        fechaCreacionHasta.value = formatDateForServer(selectedDates[1]);
                    } else if (selectedDates.length === 1) {
                        fechaCreacionDesde.value = formatDateForServer(selectedDates[0]);
                        fechaCreacionHasta.value = '';
                    } else {
                        fechaCreacionDesde.value = '';
                        fechaCreacionHasta.value = '';
                    }
                },
                onReady: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length === 2) {
                        instance.input.value = formatDateForDisplay(selectedDates[0]) + ' - ' + formatDateForDisplay(selectedDates[1]);
                    }
                }
            });
        });
    </script>
</x-app-layout>
