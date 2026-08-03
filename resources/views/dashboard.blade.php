<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    
    {{-- Header --}}
    <div class="page-header">
        <h1 class="page-title">
            Bienvenido, <span class="text-brand-600">{{ explode(' ', auth()->user()->nombre)[0] }}</span> 👋
        </h1>
        <p class="page-subtitle">Gestiona tu pastelería de manera eficiente y profesional</p>
    </div>
    
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Ingredientes</p>
                    <p class="text-3xl font-bold text-pastry-dark">{{ $stats['ingredientes'] }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-pink-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('ingredientes.index') }}" class="inline-flex items-center gap-1 mt-4 text-sm text-brand-600 hover:text-brand-700">
                Ver todos <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Recetas</p>
                    <p class="text-3xl font-bold text-pastry-dark">{{ $stats['recetas'] }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-brand-400 to-brand-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('recetas.index') }}" class="inline-flex items-center gap-1 mt-4 text-sm text-brand-600 hover:text-brand-700">
                Ver todas <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Presupuestos</p>
                    <p class="text-3xl font-bold text-pastry-dark">{{ $stats['presupuestos'] }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('presupuestos.index') }}" class="inline-flex items-center gap-1 mt-4 text-sm text-brand-600 hover:text-brand-700">
                Ver todos <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Ventas</p>
                    <p class="text-3xl font-bold text-pastry-dark">{{ $stats['ventas'] }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('ventas.index') }}" class="inline-flex items-center gap-1 mt-4 text-sm text-brand-600 hover:text-brand-700">
                Ver todas <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
    
    {{-- Recent Items --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Recipes --}}
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h3 class="font-semibold text-pastry-dark">Recetas Recientes</h3>
                <a href="{{ route('recetas.create') }}" class="btn btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nueva
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($recentRecetas as $receta)
                    <a href="{{ route('recetas.show', $receta) }}" class="flex items-center gap-4 p-4 hover:bg-cream-50 transition-colors border-b border-cream-100 last:border-0">
                        @if($receta->imagen_url)
                            <img src="{{ $receta->imagen_url }}" alt="{{ $receta->nombre }}" class="w-12 h-12 rounded-xl object-cover">
                        @else
                            <div class="w-12 h-12 rounded-xl bg-brand-100 flex items-center justify-center">
                                <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                                </svg>
                            </div>
                        @endif
                        <div class="flex-1">
                            <p class="font-medium text-pastry-dark">{{ $receta->nombre }}</p>
                            <p class="text-sm text-gray-500">{{ $receta->tiempo_total ?? '30' }} min</p>
                        </div>
                        <p class="font-semibold text-brand-600">${{ number_format($receta->precio_venta, 2) }}</p>
                    </a>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        <p>No hay recetas registradas</p>
                        <a href="{{ route('recetas.create') }}" class="btn btn-primary mt-4">Crear primera receta</a>
                    </div>
                @endforelse
            </div>
        </div>
        
        {{-- Recent Presupuestos --}}
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h3 class="font-semibold text-pastry-dark">Presupuestos Recientes</h3>
                <a href="{{ route('presupuestos.create') }}" class="btn btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nuevo
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($recentPresupuestos as $presupuesto)
                    <a href="{{ route('presupuestos.show', $presupuesto) }}" class="flex items-center gap-4 p-4 hover:bg-cream-50 transition-colors border-b border-cream-100 last:border-0">
                        <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-pastry-dark">{{ $presupuesto->cliente_nombre }}</p>
                            <p class="text-sm text-gray-500">{{ $presupuesto->fecha_entrega->format('d/m/Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-yellow-600">${{ number_format($presupuesto->total, 2) }}</p>
                            <span class="badge {{ $presupuesto->estado === 'aprobado' ? 'badge-success' : ($presupuesto->estado === 'pendiente' ? 'badge-warning' : 'badge-danger') }}">
                                {{ ucfirst($presupuesto->estado) }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        <p>No hay presupuestos registrados</p>
                        <a href="{{ route('presupuestos.create') }}" class="btn btn-primary mt-4">Crear primer presupuesto</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
