<x-app-layout>
    <x-slot name="title">Clientes</x-slot>
    
    <div x-data="{
        loading: true,
        showDeleteModal: false,
        clienteToDelete: null,
        openDeleteModal(cliente) {
            this.clienteToDelete = cliente;
            this.showDeleteModal = true;
        },
        closeDeleteModal() {
            this.showDeleteModal = false;
            this.clienteToDelete = null;
        }
    }" x-init="setTimeout(() => loading = false, 600)">
    
    {{-- Loading State --}}
    <div x-show="loading" x-cloak>
        <x-loader text="Cargando clientes" />
    </div>
    
    <div x-show="!loading" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
    
    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-9 h-9 flex-shrink-0" style="background-color: #ec4899;">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </span>
                Clientes
            </h1>
            <p class="page-subtitle">Historial de clientes registrados automáticamente</p>
        </div>
    </div>

    {{-- Estadísticas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-fuchsia-100 to-pink-100 flex items-center justify-center">
                    <span class="text-2xl">👥</span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Clientes</p>
                    <p class="text-2xl font-bold text-pastry-dark">{{ $stats['total_clientes'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-sky-100 to-blue-100 flex items-center justify-center">
                    <span class="text-2xl">🔄</span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Clientes Recurrentes</p>
                    <p class="text-2xl font-bold text-sky-600">{{ $stats['clientes_recurrentes'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="card p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-100 to-yellow-100 flex items-center justify-center">
                    <span class="text-2xl">⭐</span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Cliente Top</p>
                    @if($stats['cliente_top'])
                        <p class="text-lg font-bold text-amber-600 truncate max-w-[150px]">{{ $stats['cliente_top']->nombre }}</p>
                        <p class="text-xs text-gray-500">${{ number_format($stats['cliente_top']->total_compras, 2) }}</p>
                    @else
                        <p class="text-gray-400">-</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="card mb-6">
        <form action="{{ route('clientes.index') }}" method="GET" class="p-4 flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="buscar" value="{{ request('buscar') }}" 
                           class="form-input pl-10" placeholder="Buscar por nombre, email o teléfono...">
                </div>
            </div>
            <div class="flex gap-2">
                <select name="ordenar" class="form-select">
                    <option value="nombre" {{ request('ordenar') == 'nombre' ? 'selected' : '' }}>Nombre</option>
                    <option value="pedidos" {{ request('ordenar') == 'pedidos' ? 'selected' : '' }}>Total pedidos</option>
                    <option value="compras" {{ request('ordenar') == 'compras' ? 'selected' : '' }}>Total compras</option>
                    <option value="ultima_compra" {{ request('ordenar') == 'ultima_compra' ? 'selected' : '' }}>Última compra</option>
                    <option value="primera_compra" {{ request('ordenar') == 'primera_compra' ? 'selected' : '' }}>Primera compra</option>
                </select>
                <select name="direccion" class="form-select">
                    <option value="asc" {{ request('direccion') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                    <option value="desc" {{ request('direccion') == 'desc' ? 'selected' : '' }}>Descendente</option>
                </select>
                <button type="submit" class="btn btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    {{-- Lista de clientes --}}
    <div class="card">
        @if($clientes->isEmpty())
            {{-- Empty state: sin clientes --}}
            <div class="overflow-hidden">
                <div class="h-2 bg-gradient-to-r from-violet-400 via-purple-400 to-fuchsia-400"></div>
                <div class="px-12 py-16 flex flex-col items-center text-center" style="gap: 3.5rem">
                    <div class="relative">
                        <div class="w-28 h-28 rounded-3xl bg-gradient-to-br from-violet-100 via-purple-100 to-fuchsia-100 flex items-center justify-center shadow-lg">
                            <svg class="w-14 h-14 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <span class="absolute -top-2 -right-2 w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center text-base shadow">👥</span>
                        <span class="absolute -bottom-1 -left-3 w-7 h-7 bg-amber-100 rounded-full flex items-center justify-center text-sm shadow">⭐</span>
                    </div>

                    <div class="flex flex-col items-center gap-3">
                        <h3 class="text-2xl font-display font-bold text-pastry-dark">
                            Aún no tienes clientes
                        </h3>
                        <p class="text-gray-500 max-w-md leading-relaxed">
                            Los clientes se registran automáticamente cada vez que creas un presupuesto. ¡Crea tu primer presupuesto para empezar!
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 w-full max-w-2xl px-4">
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-violet-50 border border-violet-100">
                            <span class="w-11 h-11 rounded-xl bg-violet-100 flex items-center justify-center text-xl">🤖</span>
                            <p class="text-sm font-semibold text-violet-800">Registro automático</p>
                            <p class="text-xs text-violet-600 text-center leading-relaxed">Se crean al generar presupuestos, sin trabajo extra</p>
                        </div>
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-purple-50 border border-purple-100">
                            <span class="w-11 h-11 rounded-xl bg-purple-100 flex items-center justify-center text-xl">📋</span>
                            <p class="text-sm font-semibold text-purple-800">Historial de pedidos</p>
                            <p class="text-xs text-purple-600 text-center leading-relaxed">Ve todos los pedidos de cada cliente</p>
                        </div>
                        <div class="flex flex-col items-center gap-3 p-6 rounded-2xl bg-fuchsia-50 border border-fuchsia-100">
                            <span class="w-11 h-11 rounded-xl bg-fuchsia-100 flex items-center justify-center text-xl">📈</span>
                            <p class="text-sm font-semibold text-fuchsia-800">Estadísticas</p>
                            <p class="text-xs text-fuchsia-600 text-center leading-relaxed">Total gastado y frecuencia de compra</p>
                        </div>
                    </div>

                    <a href="{{ route('presupuestos.create') }}" class="btn btn-primary text-base px-8 py-3 shadow-lg hover:shadow-xl transition-shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Crear tu primer cliente
                    </a>
                </div>
            </div>

        @else
        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Contacto</th>
                        <th class="text-center">Pedidos</th>
                        <th class="text-right">Total Compras</th>
                        <th class="hide-mobile">Primera Compra</th>
                        <th>Última Compra</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientes as $cliente)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-fuchsia-100 flex items-center justify-center">
                                        <span class="text-fuchsia-700 font-bold text-sm">{{ strtoupper(substr($cliente->nombre, 0, 2)) }}</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-pastry-dark">{{ $cliente->nombre }}</p>
                                        @if($cliente->notas)
                                            <p class="text-xs text-gray-500 truncate max-w-[200px]">{{ $cliente->notas }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="max-w-[180px]">
                                <div class="text-sm space-y-0.5">
                                    @if($cliente->email)
                                        <p class="text-gray-600 flex items-center gap-1 min-w-0">
                                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            <span class="truncate">{{ $cliente->email }}</span>
                                        </p>
                                    @endif
                                    @if($cliente->telefono)
                                        <p class="text-gray-600 flex items-center gap-1 min-w-0">
                                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            <span class="truncate">{{ $cliente->telefono }}</span>
                                        </p>
                                    @endif
                                    @if(!$cliente->email && !$cliente->telefono)
                                        <span class="text-gray-400">Sin contacto</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium border-l-2 {{ $cliente->total_pedidos > 1 ? 'border-green-500 bg-green-50 text-green-700' : 'border-gray-400 bg-gray-50 text-gray-600' }}">
                                    {{ $cliente->total_pedidos }} {{ $cliente->total_pedidos == 1 ? 'pedido' : 'pedidos' }}
                                </span>
                            </td>
                            <td class="text-right">
                                <span class="font-semibold text-green-600">${{ number_format($cliente->total_compras, 2) }}</span>
                            </td>
                            <td class="hide-mobile">
                                @if($cliente->primera_compra)
                                    <span class="text-sm text-gray-600">{{ $cliente->primera_compra->format('d/m/Y') }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td>
                                @if($cliente->ultima_compra)
                                    <span class="text-sm text-gray-600">{{ $cliente->ultima_compra->format('d/m/Y') }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="!text-center">
                                <div class="inline-flex items-center justify-center gap-1">
                                    <a href="{{ route('clientes.show', $cliente) }}" 
                                       class="tooltip inline-flex items-center justify-center w-9 h-9 text-sky-600 bg-sky-50 hover:bg-sky-100 hover:text-sky-700 transition-colors duration-150"
                                       data-tooltip="Ver historial">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('clientes.edit', $cliente) }}" 
                                       class="tooltip inline-flex items-center justify-center w-9 h-9 text-fuchsia-600 bg-fuchsia-50 hover:bg-fuchsia-100 hover:text-fuchsia-700 transition-colors duration-150"
                                       data-tooltip="Editar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <button type="button"
                                            @click="openDeleteModal({ id: {{ $cliente->id }}, nombre: {{ Js::from($cliente->nombre) }} })"
                                            class="tooltip inline-flex items-center justify-center w-9 h-9 text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 transition-colors duration-150"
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

        <div class="border-t border-cream-200">{{ $clientes->links() }}</div>
        @endif
    </div>
    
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
                            <h3 class="text-xl font-bold text-gray-900 mb-2">¿Eliminar cliente?</h3>
                            <p class="text-gray-600 mb-2">Estás a punto de eliminar:</p>
                            <p class="font-semibold text-pastry-dark text-lg" x-text="clienteToDelete?.nombre"></p>
                            <p class="text-sm text-gray-500 mt-3">Esta acción no se puede deshacer.</p>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 flex gap-3">
                            <button type="button" @click="closeDeleteModal()" class="btn btn-secondary flex-1">
                                Cancelar
                            </button>
                            <form :action="'/clientes/' + clienteToDelete?.id" method="POST" class="flex-1">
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
