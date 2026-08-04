<x-app-layout>
    <x-slot name="title">Venta #{{ $venta->id }}</x-slot>
    
    <div x-data="{
        showDeleteModal: false,
        openDeleteModal() { this.showDeleteModal = true; },
        closeDeleteModal() { this.showDeleteModal = false; }
    }">

    <div class="page-header flex-col sm:flex-row gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('ventas.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="page-title">Venta #{{ $venta->id }}</h1>
                    {{-- Badge de estado --}}
                    @php
                        $estadoStyles = [
                            'pendiente' => 'bg-amber-100 text-amber-700 border-amber-200',
                            'completada' => 'bg-green-100 text-green-700 border-green-200',
                            'cancelada' => 'bg-red-100 text-red-700 border-red-200',
                        ];
                    @endphp
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-medium border {{ $estadoStyles[$venta->estado] ?? $estadoStyles['pendiente'] }}">
                        <span class="w-2 h-2 rounded-full {{ $venta->estado === 'completada' ? 'bg-green-500' : ($venta->estado === 'pendiente' ? 'bg-amber-500' : 'bg-red-500') }}"></span>
                        {{ ucfirst($venta->estado) }}
                    </span>
                </div>
                <p class="page-subtitle">{{ $venta->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
    
    {{-- Selector de Estado Mejorado --}}
    <div class="card p-5 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-fuchsia-100 to-pink-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-fuchsia-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Estado de la venta</p>
                    <p class="text-xs text-gray-500">Selecciona el nuevo estado</p>
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                {{-- Pendiente --}}
                <form action="{{ route('ventas.cambiarEstado', $venta) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="pendiente">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200
                        {{ $venta->estado === 'pendiente' 
                            ? 'bg-gradient-to-r from-orange-400 to-amber-400 text-white shadow-lg shadow-orange-200/50 ring-2 ring-orange-300 ring-offset-2' 
                            : 'bg-white text-gray-600 hover:text-orange-600 hover:bg-orange-50 border-2 border-gray-200 hover:border-orange-300' }}">
                        <span class="w-2 h-2 rounded-full {{ $venta->estado === 'pendiente' ? 'bg-white' : 'bg-orange-400' }}"></span>
                        Pendiente
                    </button>
                </form>
                
                {{-- Completada --}}
                <form action="{{ route('ventas.cambiarEstado', $venta) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="completada">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200
                        {{ $venta->estado === 'completada' 
                            ? 'bg-gradient-to-r from-emerald-400 to-green-500 text-white shadow-lg shadow-emerald-200/50 ring-2 ring-emerald-300 ring-offset-2' 
                            : 'bg-white text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 border-2 border-gray-200 hover:border-emerald-300' }}">
                        <span class="w-2 h-2 rounded-full {{ $venta->estado === 'completada' ? 'bg-white' : 'bg-emerald-400' }}"></span>
                        Completada
                    </button>
                </form>
                
                {{-- Cancelada --}}
                <form action="{{ route('ventas.cambiarEstado', $venta) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="cancelada">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200
                        {{ $venta->estado === 'cancelada' 
                            ? 'bg-gradient-to-r from-rose-400 to-pink-500 text-white shadow-lg shadow-rose-200/50 ring-2 ring-rose-300 ring-offset-2' 
                            : 'bg-white text-gray-600 hover:text-rose-600 hover:bg-rose-50 border-2 border-gray-200 hover:border-rose-300' }}">
                        <span class="w-2 h-2 rounded-full {{ $venta->estado === 'cancelada' ? 'bg-white' : 'bg-rose-400' }}"></span>
                        Cancelada
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Columna principal --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Datos del Cliente --}}
            <div class="card">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-fuchsia-50 to-pink-50">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Datos del Cliente
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-fuchsia-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-fuchsia-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Nombre</p>
                                <p class="font-medium text-gray-800">{{ $venta->cliente_nombre }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-sky-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Teléfono</p>
                                <p class="font-medium text-gray-800">{{ $venta->cliente_telefono ?: 'No especificado' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Email</p>
                                <p class="font-medium text-gray-800">{{ $venta->cliente_email ?: 'No especificado' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">Dirección</p>
                                <p class="font-medium text-gray-800">{{ $venta->cliente_direccion ?: 'No especificada' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Productos --}}
            <div class="card">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-fuchsia-50 to-pink-50">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        Productos ({{ $venta->items->count() }})
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Producto</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Cantidad</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Precio Unit.</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($venta->items as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $item->nombre }}</p>
                                        @if($item->descripcion)
                                            <p class="text-sm text-gray-500">{{ Str::limit($item->descripcion, 50) }}</p>
                                        @endif
                                        @if($item->receta)
                                            <span class="inline-flex items-center gap-1 text-xs text-fuchsia-600 mt-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                </svg>
                                                Receta vinculada
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 rounded-lg font-medium text-gray-800">
                                        {{ $item->cantidad }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-gray-600">${{ number_format($item->precio_unitario, 2) }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-gray-800">${{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            {{-- Notas --}}
            @if($venta->notas)
            <div class="card">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-fuchsia-50 to-pink-50">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Notas
                    </h3>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 whitespace-pre-line">{{ $venta->notas }}</p>
                </div>
            </div>
            @endif
        </div>
        
        {{-- Columna lateral --}}
        <div class="space-y-6">
            {{-- Resumen de Pago --}}
            <div class="card">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-green-50 to-emerald-50">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Resumen de Pago
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="text-gray-800">${{ number_format($venta->subtotal, 2) }}</span>
                    </div>
                    @if($venta->impuesto > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Impuesto</span>
                        <span class="text-gray-800">${{ number_format($venta->impuesto, 2) }}</span>
                    </div>
                    @endif
                    @if($venta->descuento > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Descuento</span>
                        <span class="text-red-600">-${{ number_format($venta->descuento, 2) }}</span>
                    </div>
                    @endif
                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex justify-between">
                            <span class="text-lg font-semibold text-gray-800">Total</span>
                            <span class="text-2xl font-bold text-green-600">${{ number_format($venta->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Información de Entrega --}}
            <div class="card">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-sky-50 to-blue-50">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Información
                    </h3>
                </div>
                <div class="p-4 space-y-3">
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <div class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Fecha de Venta</p>
                            <p class="font-medium text-gray-800">{{ $venta->fecha_venta->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <div class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500">Fecha de Entrega</p>
                            <div class="flex items-center gap-2">
                                <p class="font-medium text-gray-800">{{ $venta->fecha_entrega->format('d/m/Y') }}</p>
                                @if($venta->fecha_entrega->isPast() && $venta->estado !== 'completada')
                                    <span class="px-2 py-0.5 text-xs bg-red-100 text-red-700 rounded-full font-medium">Vencida</span>
                                @elseif($venta->fecha_entrega->isToday())
                                    <span class="px-2 py-0.5 text-xs bg-amber-100 text-amber-700 rounded-full font-medium">Hoy</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <div class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Método de Pago</p>
                            <p class="font-medium text-gray-800">{{ $venta->metodo_pago ? ucfirst($venta->metodo_pago) : 'No especificado' }}</p>
                        </div>
                    </div>
                    @if($venta->presupuesto_id)
                    <div class="flex items-center gap-3 p-3 bg-fuchsia-50 rounded-xl">
                        <div class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Presupuesto</p>
                            <a href="{{ route('presupuestos.show', $venta->presupuesto_id) }}" class="font-medium text-fuchsia-600 hover:text-fuchsia-700 hover:underline">
                                Ver presupuesto #{{ $venta->presupuesto_id }} →
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            {{-- Acciones --}}
            <div class="card p-6 space-y-3">
                <a href="{{ route('ventas.pdf', $venta) }}" target="_blank" class="btn w-full bg-green-600 hover:bg-green-700 text-white shadow-lg shadow-green-200 hover:shadow-xl transition-all duration-300 font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Generar Factura PDF
                </a>
                
                <button type="button" @click="openDeleteModal()" class="btn btn-danger w-full">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Eliminar Venta
                </button>
            </div>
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
                            <h3 class="text-xl font-bold text-gray-900 mb-2">¿Eliminar esta venta?</h3>
                            <p class="text-gray-600 mb-1">Venta <span class="font-semibold text-pastry-dark">#{{ $venta->id }}</span></p>
                            <p class="text-gray-500 text-sm">{{ $venta->cliente_nombre }}</p>
                            <p class="text-sm text-gray-500 mt-3">Esta acción no se puede deshacer.</p>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 flex gap-3">
                            <button type="button" @click="closeDeleteModal()" class="btn btn-secondary flex-1">
                                Cancelar
                            </button>
                            <form action="{{ route('ventas.destroy', $venta) }}" method="POST" class="flex-1">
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
</x-app-layout>
