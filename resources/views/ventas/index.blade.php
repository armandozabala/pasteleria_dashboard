<x-app-layout>
    <x-slot name="title">Ventas</x-slot>
    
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
            background: #f59e0b !important;
            border-color: #f59e0b !important;
        }
        .flatpickr-day.inRange {
            background: #fef3c7 !important;
            border-color: #fef3c7 !important;
            box-shadow: -5px 0 0 #fef3c7, 5px 0 0 #fef3c7 !important;
        }
        .flatpickr-day:hover {
            background: #fde68a !important;
            border-color: #fde68a !important;
        }
    </style>
    
    <div x-data="{
        showDeleteModal: false,
        ventaToDelete: null,
        openDeleteModal(venta) {
            this.ventaToDelete = venta;
            this.showDeleteModal = true;
        },
        closeDeleteModal() {
            this.showDeleteModal = false;
            this.ventaToDelete = null;
        }
    }">

    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title">Ventas</h1>
            <p class="page-subtitle">Historial de ventas realizadas</p>
        </div>
        <a href="{{ route('ventas.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva Venta
        </a>
    </div>
    
    <div class="card">
        {{-- Filtros --}}
        <div class="px-6 py-4 border-b border-cream-200">
            <form method="GET" action="{{ route('ventas.index') }}" id="filterForm">
                <input type="hidden" name="fecha_desde" id="fecha_desde" value="{{ request('fecha_desde') }}">
                <input type="hidden" name="fecha_hasta" id="fecha_hasta" value="{{ request('fecha_hasta') }}">
                
                {{-- Fila principal de filtros --}}
                <div class="flex flex-wrap items-center gap-3">
                    {{-- Buscador --}}
                    <div class="relative flex-1 min-w-[200px] max-w-md">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" 
                               name="buscar"
                               value="{{ request('buscar') }}"
                               placeholder="Buscar por cliente..." 
                               class="w-full pl-12 pr-4 py-2.5 rounded-xl border border-cream-300 bg-white focus:border-amber-500 focus:ring-amber-500 text-sm transition-colors shadow-sm">
                    </div>
                    
                    {{-- Estado --}}
                    <select name="estado" class="py-2.5 px-4 rounded-xl border border-cream-300 bg-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm transition-all shadow-sm w-40">
                        <option value="">Estado</option>
                        <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="completada" {{ request('estado') == 'completada' ? 'selected' : '' }}>Completada</option>
                        <option value="cancelada" {{ request('estado') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                    </select>
                    
                    {{-- Selector de rango de fechas --}}
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 text-amber-500 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               id="dateRangePicker"
                               placeholder="Seleccionar fechas..." 
                               readonly
                               class="w-56 pl-10 pr-4 py-2.5 rounded-xl border border-cream-300 bg-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm transition-all shadow-sm cursor-pointer">
                    </div>
                    
                    {{-- Botón buscar --}}
                    <button type="submit" class="btn btn-primary py-2.5 px-5 shadow-sm">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Buscar
                    </button>
                    
                    {{-- Limpiar --}}
                    @if(request()->hasAny(['buscar', 'estado', 'fecha_desde', 'fecha_hasta']))
                        <a href="{{ route('ventas.index') }}" 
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
        
        @php $hayFiltros = request()->hasAny(['buscar', 'estado', 'fecha_desde', 'fecha_hasta']); @endphp

        @if($ventas->isEmpty() && !$hayFiltros)
            {{-- Empty state: sin ventas aún --}}
            <div class="overflow-hidden">
                <div class="h-2 bg-gradient-to-r from-amber-400 via-orange-400 to-yellow-400"></div>
                <div class="px-12 py-16 flex flex-col items-center text-center" style="gap: 3.5rem">
                    {{-- Ilustración --}}
                    <div class="relative">
                        <div class="w-28 h-28 rounded-3xl bg-gradient-to-br from-amber-100 via-orange-100 to-yellow-100 flex items-center justify-center shadow-lg">
                            <svg class="w-14 h-14 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <span class="absolute -top-2 -right-2 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center text-base shadow">💵</span>
                        <span class="absolute -bottom-1 -left-3 w-7 h-7 bg-pink-100 rounded-full flex items-center justify-center text-sm shadow">🛍️</span>
                    </div>

                    {{-- Texto --}}
                    <div class="flex flex-col items-center gap-3">
                        <h3 class="text-2xl font-display font-bold text-pastry-dark">
                            ¡Registra tu primera venta!
                        </h3>
                        <p class="text-gray-500 max-w-md leading-relaxed">
                            Lleva el control de cada venta, conoce tus ingresos reales y genera facturas para tus clientes de forma rápida.
                        </p>
                    </div>

                    {{-- Beneficios --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 w-full max-w-2xl px-4">
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-amber-50 border border-amber-100">
                            <span class="w-11 h-11 rounded-xl bg-amber-100 flex items-center justify-center text-xl">📊</span>
                            <p class="text-sm font-semibold text-amber-800">Control de ingresos</p>
                            <p class="text-xs text-amber-600 text-center leading-relaxed">Ve cuánto ganás por día, semana o mes</p>
                        </div>
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-orange-50 border border-orange-100">
                            <span class="w-11 h-11 rounded-xl bg-orange-100 flex items-center justify-center text-xl">🧾</span>
                            <p class="text-sm font-semibold text-orange-800">Facturas en PDF</p>
                            <p class="text-xs text-orange-600 text-center leading-relaxed">Genera comprobantes para tus clientes</p>
                        </div>
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-yellow-50 border border-yellow-100">
                            <span class="w-11 h-11 rounded-xl bg-yellow-100 flex items-center justify-center text-xl">📈</span>
                            <p class="text-sm font-semibold text-yellow-800">Historial completo</p>
                            <p class="text-xs text-yellow-600 text-center leading-relaxed">Accedé a todas tus ventas anteriores</p>
                        </div>
                    </div>

                    <a href="{{ route('ventas.create') }}" class="btn btn-primary text-base px-8 py-3 shadow-lg hover:shadow-xl transition-shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Registrar primera venta
                    </a>
                </div>
            </div>

        @elseif($ventas->isEmpty() && $hayFiltros)
            {{-- Sin resultados con filtros --}}
            <div class="px-6 py-16 flex flex-col items-center text-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-pastry-dark">Sin resultados</p>
                    <p class="text-sm text-gray-500 mt-1">No se encontraron ventas con los filtros aplicados.</p>
                </div>
                <a href="{{ route('ventas.index') }}" class="text-sm text-amber-600 hover:text-amber-700 font-medium">
                    Limpiar filtros
                </a>
            </div>

        @else
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ventas as $venta)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-100 to-orange-100 flex items-center justify-center flex-shrink-0">
                                            <span class="text-amber-600 font-semibold">{{ substr($venta->cliente_nombre, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <p class="font-medium text-pastry-dark">{{ $venta->cliente_nombre }}</p>
                                            @if($venta->cliente_telefono)
                                                <p class="text-xs text-gray-500">{{ $venta->cliente_telefono }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex flex-col">
                                        <span class="text-sm text-gray-700">{{ $venta->created_at->format('d/m/Y') }}</span>
                                        <span class="text-xs text-gray-400">{{ $venta->created_at->format('H:i') }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 rounded-lg text-sm">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                        {{ $venta->items->count() }}
                                    </span>
                                </td>
                                <td class="font-bold text-green-600">${{ number_format($venta->total, 2) }}</td>
                                <td>
                                    @php
                                        $estadoStyles = [
                                            'pendiente' => 'bg-amber-100 text-amber-700',
                                            'completada' => 'bg-green-100 text-green-700',
                                            'cancelada' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $estadoStyles[$venta->estado] ?? 'bg-gray-100 text-gray-700' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $venta->estado === 'completada' ? 'bg-green-500' : ($venta->estado === 'pendiente' ? 'bg-amber-500' : 'bg-red-500') }}"></span>
                                        {{ ucfirst($venta->estado) }}
                                    </span>
                                </td>
                                <td class="!text-center">
                                    <div class="inline-flex items-center justify-center gap-1">
                                        {{-- Ver detalle --}}
                                        <a href="{{ route('ventas.show', $venta) }}"
                                           class="tooltip inline-flex items-center justify-center w-9 h-9 text-sky-600 bg-sky-50 hover:bg-sky-100 hover:text-sky-700 rounded-xl transition-all duration-200 hover:shadow-md"
                                           data-tooltip="Ver detalle">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        {{-- Generar PDF --}}
                                        <a href="{{ route('ventas.pdf', $venta) }}"
                                           target="_blank"
                                           class="tooltip inline-flex items-center justify-center w-9 h-9 text-green-600 bg-green-50 hover:bg-green-100 hover:text-green-700 rounded-xl transition-all duration-200 hover:shadow-md"
                                           data-tooltip="Generar Factura">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </a>
                                        {{-- Eliminar --}}
                                        <button type="button"
                                                @click="openDeleteModal({ id: {{ $venta->id }}, cliente: {{ Js::from($venta->cliente_nombre) }} })"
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

            @if($ventas->hasPages())
                <div class="px-6 py-4 border-t border-cream-200">
                    {{ $ventas->links() }}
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

            <div x-show="showDeleteModal"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-black/60 backdrop-blur-sm"
                 @click="closeDeleteModal()"></div>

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

                        <div class="p-6 text-center">
                            <div class="w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">¿Eliminar venta?</h3>
                            <p class="text-gray-600 mb-2">Estás a punto de eliminar:</p>
                            <p class="font-semibold text-pastry-dark text-lg" x-text="'Venta #' + ventaToDelete?.id"></p>
                            <p class="text-sm text-gray-500" x-text="ventaToDelete?.cliente"></p>
                            <p class="text-sm text-gray-500 mt-3">Esta acción no se puede deshacer.</p>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 flex gap-3">
                            <button type="button" @click="closeDeleteModal()" class="btn btn-secondary flex-1">
                                Cancelar
                            </button>
                            <form :action="'/ventas/' + ventaToDelete?.id" method="POST" class="flex-1">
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

    </div>{{-- end x-data --}}

    {{-- Flatpickr JS --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fechaDesde = document.getElementById('fecha_desde');
            const fechaHasta = document.getElementById('fecha_hasta');
            
            const fp = flatpickr("#dateRangePicker", {
                mode: "range",
                dateFormat: "d/m/Y",
                locale: "es",
                allowInput: false,
                disableMobile: true,
                defaultDate: [
                    @if(request('fecha_desde'))"{{ request('fecha_desde') }}"@endif,
                    @if(request('fecha_hasta'))"{{ request('fecha_hasta') }}"@endif
                ],
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length === 2) {
                        fechaDesde.value = formatDateForServer(selectedDates[0]);
                        fechaHasta.value = formatDateForServer(selectedDates[1]);
                    } else if (selectedDates.length === 1) {
                        fechaDesde.value = formatDateForServer(selectedDates[0]);
                        fechaHasta.value = '';
                    } else {
                        fechaDesde.value = '';
                        fechaHasta.value = '';
                    }
                },
                onReady: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length === 2) {
                        instance.input.value = formatDateForDisplay(selectedDates[0]) + ' - ' + formatDateForDisplay(selectedDates[1]);
                    }
                }
            });
            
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
        });
    </script>
</x-app-layout>
