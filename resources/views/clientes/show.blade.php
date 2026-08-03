<x-app-layout>
    <x-slot name="title">{{ $cliente->nombre }} - Cliente</x-slot>
    
    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('clientes.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="page-title">{{ $cliente->nombre }}</h1>
                <p class="page-subtitle">Historial del cliente</p>
            </div>
        </div>
        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-secondary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Editar
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Info del cliente --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="card p-6">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-fuchsia-100 to-pink-100 flex items-center justify-center">
                        <span class="text-fuchsia-700 font-bold text-2xl">{{ strtoupper(substr($cliente->nombre, 0, 2)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-pastry-dark">{{ $cliente->nombre }}</h2>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $cliente->total_pedidos > 1 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $cliente->total_pedidos > 1 ? 'Cliente recurrente' : 'Nuevo cliente' }}
                        </span>
                    </div>
                </div>
                
                <div class="space-y-4">
                    @if($cliente->email)
                        <div class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ $cliente->email }}</span>
                        </div>
                    @endif
                    
                    @if($cliente->telefono)
                        <div class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>{{ $cliente->telefono }}</span>
                        </div>
                    @endif
                    
                    @if($cliente->direccion)
                        <div class="flex items-start gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>{{ $cliente->direccion }}</span>
                        </div>
                    @endif
                </div>
                
                @if($cliente->notas)
                    <div class="mt-6 pt-6 border-t border-cream-200">
                        <h3 class="text-sm font-medium text-gray-500 mb-2">Notas</h3>
                        <p class="text-gray-600">{{ $cliente->notas }}</p>
                    </div>
                @endif
            </div>
            
            {{-- Estadísticas --}}
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-pastry-dark mb-4">📊 Estadísticas</h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total de pedidos</span>
                        <span class="font-semibold text-pastry-dark">{{ $cliente->total_pedidos }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total en compras</span>
                        <span class="font-semibold text-green-600">${{ number_format($cliente->total_compras, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Primera compra</span>
                        <span class="text-gray-600">{{ $cliente->primera_compra ? $cliente->primera_compra->format('d/m/Y') : '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Última compra</span>
                        <span class="text-gray-600">{{ $cliente->ultima_compra ? $cliente->ultima_compra->format('d/m/Y') : '-' }}</span>
                    </div>
                    @if($cliente->total_pedidos > 0)
                        <div class="flex justify-between items-center pt-4 border-t border-cream-200">
                            <span class="text-gray-600">Promedio por pedido</span>
                            <span class="font-semibold text-fuchsia-600">${{ number_format($cliente->total_compras / max($cliente->total_pedidos, 1), 2) }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- Historial de presupuestos --}}
        <div class="lg:col-span-2">
            <div class="card">
                <div class="px-6 py-4 border-b border-cream-200">
                    <h3 class="text-lg font-semibold text-pastry-dark">📋 Historial de Presupuestos</h3>
                </div>
                
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>N° Pedido</th>
                                <th>Fecha</th>
                                <th>Items</th>
                                <th>Estado</th>
                                <th class="text-right">Total</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-cream-100">
                            @forelse($presupuestos as $presupuesto)
                                <tr>
                                    <td>
                                        <div class="flex flex-col items-start gap-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-fuchsia-100 text-fuchsia-700 font-mono font-semibold text-xs">
                                                {{ $presupuesto->numero_formateado }}
                                            </span>
                                            <span class="inline-flex items-center gap-1 text-xs text-blue-600 font-medium">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                                {{ $presupuesto->numero_pedido_cliente_formateado }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <p class="font-medium text-pastry-dark">{{ $presupuesto->created_at->format('d/m/Y') }}</p>
                                            <p class="text-xs text-gray-500">{{ $presupuesto->created_at->format('H:i') }}</p>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            @foreach($presupuesto->items->take(2) as $item)
                                                <p class="text-gray-600">{{ $item->nombre }} x{{ $item->cantidad }}</p>
                                            @endforeach
                                            @if($presupuesto->items->count() > 2)
                                                <p class="text-gray-400 text-xs">+{{ $presupuesto->items->count() - 2 }} más</p>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $estadoClases = [
                                                'pendiente' => 'bg-yellow-100 text-yellow-700',
                                                'aprobado' => 'bg-green-100 text-green-700',
                                                'rechazado' => 'bg-red-100 text-red-700',
                                                'completado' => 'bg-blue-100 text-blue-700',
                                                'cancelado' => 'bg-gray-100 text-gray-700',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $estadoClases[$presupuesto->estado] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($presupuesto->estado) }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <span class="font-semibold text-green-600">${{ number_format($presupuesto->total, 2) }}</span>
                                    </td>
                                    <td class="!text-center">
                                        <a href="{{ route('presupuestos.show', $presupuesto) }}" 
                                           class="inline-flex items-center justify-center w-9 h-9 text-sky-600 bg-sky-50 hover:bg-sky-100 hover:text-sky-700 rounded-xl transition-all duration-200">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-12">
                                        <p class="text-gray-500">No hay presupuestos registrados para este cliente</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($presupuestos->hasPages())
                    <div class="px-6 py-4 border-t border-cream-200">
                        {{ $presupuestos->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
