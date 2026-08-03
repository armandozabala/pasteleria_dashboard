<x-app-layout>
    <x-slot name="title">Presupuesto {{ $presupuesto->numero_formateado }}</x-slot>
    
    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('presupuestos.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="flex-1">
                <div class="flex items-center gap-3">
                    <h1 class="page-title">Presupuesto {{ $presupuesto->numero_formateado }}</h1>
                    @if($presupuesto->numero_pedido_cliente)
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-medium">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Pedido {{ $presupuesto->numero_pedido_cliente_formateado }} del cliente
                        </span>
                    @endif
                </div>
                <p class="page-subtitle">{{ $presupuesto->cliente_nombre }}</p>
            </div>
            <span class="badge text-sm {{ $presupuesto->estado === 'aprobado' ? 'badge-success' : ($presupuesto->estado === 'pendiente' ? 'badge-warning' : 'badge-danger') }}">
                {{ ucfirst($presupuesto->estado) }}
            </span>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            {{-- Items --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="font-semibold text-pastry-dark">Items del Presupuesto</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unit.</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($presupuesto->items as $item)
                                <tr>
                                    <td>
                                        <p class="font-medium">{{ $item->nombre }}</p>
                                        @if($item->descripcion)
                                            <p class="text-xs text-gray-500">{{ $item->descripcion }}</p>
                                        @endif
                                    </td>
                                    <td>{{ $item->cantidad }}</td>
                                    <td>${{ number_format($item->precio_unitario, 2) }}</td>
                                    <td class="text-right font-medium">${{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-cream-50">
                            <tr>
                                <td colspan="3" class="text-right font-semibold">Total:</td>
                                <td class="text-right font-bold text-brand-600 text-lg">${{ number_format($presupuesto->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            @if($presupuesto->notas)
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-2">Notas</h3>
                    <p class="text-gray-600">{{ $presupuesto->notas }}</p>
                </div>
            @endif
        </div>
        
        <div class="space-y-6">
            {{-- Cliente --}}
            <div class="card card-body">
                <h3 class="font-semibold text-pastry-dark mb-4">Datos del Cliente</h3>
                <div class="space-y-2 text-sm">
                    <p><span class="text-gray-500">Nombre:</span> {{ $presupuesto->cliente_nombre }}</p>
                    @if($presupuesto->cliente_telefono)
                        <p><span class="text-gray-500">Teléfono:</span> {{ $presupuesto->cliente_telefono }}</p>
                    @endif
                    @if($presupuesto->cliente_email)
                        <p><span class="text-gray-500">Email:</span> {{ $presupuesto->cliente_email }}</p>
                    @endif
                    @if($presupuesto->cliente_direccion)
                        <p><span class="text-gray-500">Dirección:</span> {{ $presupuesto->cliente_direccion }}</p>
                    @endif
                </div>
            </div>
            
            {{-- Fechas --}}
            <div class="card card-body">
                <h3 class="font-semibold text-pastry-dark mb-4">Fechas</h3>
                <div class="space-y-2 text-sm">
                    <p><span class="text-gray-500">Fecha entrega:</span> {{ $presupuesto->fecha_entrega->format('d/m/Y') }}</p>
                    @if($presupuesto->fecha_evento)
                        <p><span class="text-gray-500">Fecha evento:</span> {{ $presupuesto->fecha_evento->format('d/m/Y') }}</p>
                    @endif
                    <p><span class="text-gray-500">Creado:</span> {{ $presupuesto->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            
            {{-- Acciones --}}
            <div class="card card-body space-y-3">
                <h3 class="font-semibold text-pastry-dark mb-2">Acciones</h3>
                
                {{-- Botón PDF --}}
                <a href="{{ route('presupuestos.pdf', $presupuesto) }}" target="_blank" 
                   class="flex items-center justify-center gap-2 w-full px-4 py-3 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white font-semibold rounded-xl shadow-lg shadow-red-500/40 hover:shadow-red-600/50 transition-all duration-300 border border-red-400">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 2l5 5h-5V4zM8.5 13h1v4h-1v-4zm2 0h1v4h-1v-4zm2.5 1.5c0-.828.448-1.5 1-1.5s1 .672 1 1.5v1c0 .828-.448 1.5-1 1.5s-1-.672-1-1.5v-1zm-5-2.5h3v1H8v1h2v1H8v2H7v-5h1z"/>
                    </svg>
                    <span class="font-bold">Generar PDF</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
                
                @if($presupuesto->estado === 'pendiente')
                    <form action="{{ route('presupuestos.cambiarEstado', $presupuesto) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="estado" value="aprobado">
                        <button type="submit" class="btn btn-success w-full">Aprobar Presupuesto</button>
                    </form>
                    <form action="{{ route('presupuestos.cambiarEstado', $presupuesto) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="estado" value="rechazado">
                        <button type="submit" class="btn btn-danger w-full">Rechazar</button>
                    </form>
                @endif
                
                @if($presupuesto->estado === 'aprobado')
                    <form action="{{ route('ventas.desdePresupuesto') }}" method="POST">
                        @csrf
                        <input type="hidden" name="presupuesto_id" value="{{ $presupuesto->id }}">
                        <button type="submit" class="btn btn-primary w-full">Convertir en Venta</button>
                    </form>
                @endif
                
                <a href="{{ route('presupuestos.edit', $presupuesto) }}" class="btn btn-secondary w-full">Editar</a>
            </div>
        </div>
    </div>
</x-app-layout>
