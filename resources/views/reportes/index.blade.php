<x-app-layout>
    <x-slot name="title">Reportes</x-slot>
    
    <div class="page-header flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="page-title">📊 Reportes y Estadísticas</h1>
            <p class="page-subtitle">Análisis detallado de tu negocio</p>
        </div>
        
        {{-- Filtros y Exportación --}}
        <div class="flex flex-wrap items-center gap-3">
            {{-- Filtro de fechas --}}
            <form method="GET" action="{{ route('reportes.index') }}" class="flex items-center gap-2">
                <div class="relative">
                    <input type="date" name="fecha_inicio" value="{{ $fechaInicio->format('Y-m-d') }}" 
                           class="form-input pl-9">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="text-gray-400">a</span>
                <div class="relative">
                    <input type="date" name="fecha_fin" value="{{ $fechaFin->format('Y-m-d') }}" 
                           class="form-input pl-9">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <button type="submit" class="btn btn-secondary py-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrar
                </button>
            </form>
            
            {{-- Botones de exportación --}}
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="btn btn-primary py-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Exportar
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                
                <div x-show="open" @click.away="open = false" x-transition
                     class="absolute right-0 mt-2 w-56 z-50"
                     style="background-color: #fdf6ef; background-image: repeating-linear-gradient(-45deg, rgba(160,120,60,0.025) 0px, rgba(160,120,60,0.025) 1px, transparent 1px, transparent 8px); box-shadow: 4px 4px 14px rgba(0,0,0,0.18), -1px -1px 6px rgba(0,0,0,0.06); border: 1px solid rgba(160,120,60,0.15);">
                    <div class="p-2">
                        <p class="px-3 py-2 text-xs font-semibold text-pastry-dark border-b border-cream-300 mb-1">Exportar CSV</p>
                        <a href="{{ route('reportes.exportCsv', ['tipo' => 'ventas', 'fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')]) }}"
                           class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-cream-200/60 transition">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Ventas
                        </a>
                        <a href="{{ route('reportes.exportCsv', ['tipo' => 'productos', 'fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')]) }}"
                           class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-cream-200/60 transition">
                            <svg class="w-4 h-4 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            Productos
                        </a>
                        <a href="{{ route('reportes.exportCsv', ['tipo' => 'presupuestos', 'fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')]) }}"
                           class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-cream-200/60 transition">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Presupuestos
                        </a>
                        <a href="{{ route('reportes.exportCsv', ['tipo' => 'recetas', 'fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')]) }}"
                           class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-cream-200/60 transition">
                            <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Recetas
                        </a>

                        <hr class="my-2 border-cream-300">

                        <p class="px-3 py-2 text-xs font-semibold text-pastry-dark border-b border-cream-300 mb-1">Exportar PDF</p>
                        <a href="{{ route('reportes.exportPdf', ['fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')]) }}"
                           target="_blank"
                           class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-cream-200/60 transition">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            Reporte Completo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Comparativa con período anterior --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="card card-body flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Ingresos del Período</p>
                <p class="text-3xl font-bold text-green-600">${{ number_format($stats['totalVentas'], 2) }}</p>
                <p class="text-xs text-gray-400 mt-1">vs ${{ number_format($comparativa['ventasAnterior'], 2) }} período anterior</p>
            </div>
            <div class="flex flex-col items-end">
                @if($comparativa['cambioVentas'] > 0)
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                        +{{ $comparativa['cambioVentas'] }}%
                    </span>
                @elseif($comparativa['cambioVentas'] < 0)
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
                        </svg>
                        {{ $comparativa['cambioVentas'] }}%
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
                        Sin cambio
                    </span>
                @endif
            </div>
        </div>
        
        <div class="card card-body flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Número de Ventas</p>
                <p class="text-3xl font-bold text-brand-600">{{ $stats['cantidadVentas'] }}</p>
                <p class="text-xs text-gray-400 mt-1">vs {{ $comparativa['cantidadAnterior'] }} período anterior</p>
            </div>
            <div class="flex flex-col items-end">
                @if($comparativa['cambioCantidad'] > 0)
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                        +{{ $comparativa['cambioCantidad'] }}%
                    </span>
                @elseif($comparativa['cambioCantidad'] < 0)
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
                        </svg>
                        {{ $comparativa['cambioCantidad'] }}%
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
                        Sin cambio
                    </span>
                @endif
            </div>
        </div>
    </div>
    
    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="stat-card text-center">
            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-xs text-gray-500 mb-1">Ticket Promedio</p>
            <p class="text-xl font-bold text-green-600">${{ number_format($stats['ticketPromedio'], 2) }}</p>
        </div>
        
        <div class="stat-card text-center">
            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-gradient-to-br from-amber-400 to-yellow-500 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <p class="text-xs text-gray-500 mb-1">Presupuestos</p>
            <p class="text-xl font-bold text-amber-600">{{ $stats['totalPresupuestos'] }}</p>
        </div>
        
        <div class="stat-card text-center">
            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-gradient-to-br from-brand-400 to-brand-600 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <p class="text-xs text-gray-500 mb-1">Tasa Conversión</p>
            <p class="text-xl font-bold text-brand-600">{{ $stats['tasaConversion'] }}%</p>
        </div>
        
        <div class="stat-card text-center">
            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-gradient-to-br from-emerald-400 to-green-500 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <p class="text-xs text-gray-500 mb-1">Completadas</p>
            <p class="text-xl font-bold text-emerald-600">{{ $stats['ventasCompletadas'] }}</p>
        </div>
        
        <div class="stat-card text-center">
            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-gradient-to-br from-fuchsia-400 to-pink-500 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <p class="text-xs text-gray-500 mb-1">Recetas</p>
            <p class="text-xl font-bold text-fuchsia-600">{{ $stats['recetas'] }}</p>
        </div>
        
        <div class="stat-card text-center">
            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-gradient-to-br from-sky-400 to-cyan-500 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
            </div>
            <p class="text-xs text-gray-500 mb-1">Ingredientes</p>
            <p class="text-xl font-bold text-sky-600">{{ $stats['ingredientes'] }}</p>
        </div>
    </div>
    
    {{-- Gráficas principales --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Ventas por mes --}}
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-pastry-dark flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                        Tendencia de Ventas
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">Evolución de ingresos en el período seleccionado</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-brand-100 text-brand-700">
                    Ingresos ($)
                </span>
            </div>
            <div class="card-body">
                <div class="relative h-64">
                    <canvas id="ventasChart"></canvas>
                    <div id="ventasChartEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center text-gray-400">
                        <div class="w-12 h-12 rounded-full bg-brand-50 flex items-center justify-center mb-2">
                            <svg class="w-6 h-6 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500">Sin ventas en este período</p>
                        <p class="text-xs text-gray-400 mt-0.5">Los ingresos aparecerán aquí al registrar ventas</p>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Ventas por día de la semana --}}
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-pastry-dark flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Ventas por Día
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">Distribución de pedidos por día de la semana</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-cream-200 text-pastry-dark">
                    Cantidad
                </span>
            </div>
            <div class="card-body">
                <div class="relative h-64">
                    <canvas id="ventasDiaChart"></canvas>
                    <div id="ventasDiaChartEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center text-gray-400">
                        <div class="w-12 h-12 rounded-full bg-brand-50 flex items-center justify-center mb-2">
                            <svg class="w-6 h-6 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500">Sin pedidos registrados</p>
                        <p class="text-xs text-gray-400 mt-0.5">Aquí verás qué días tienen mayor demanda</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {{-- Presupuestos por estado --}}
        <div class="card">
            <div class="card-header">
                <h3 class="font-semibold text-pastry-dark flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>
                    Presupuestos
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Distribución por estado actual</p>
            </div>
            <div class="card-body">
                <div class="relative h-56">
                    <canvas id="presupuestosChart"></canvas>
                    <div id="presupuestosChartEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center text-gray-400">
                        <p class="text-sm font-medium text-gray-500">Sin presupuestos</p>
                        <p class="text-xs text-gray-400 mt-0.5">Crea cotizaciones para ver el resumen</p>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Top Productos --}}
        <div class="card lg:col-span-2">
            <div class="card-header flex items-center justify-between">
                <h3 class="font-semibold text-pastry-dark flex items-center gap-2">
                    <svg class="w-5 h-5 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Top 10 Productos Más Vendidos
                </h3>
            </div>
            <div class="card-body p-0 max-h-80 overflow-y-auto">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Producto</th>
                            <th class="text-center" style="width: 100px;">Cantidad</th>
                            <th class="text-right" style="width: 120px;">Ingresos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProductos as $index => $producto)
                            <tr>
                                <td>
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold
                                        {{ $index === 0 ? 'bg-gradient-to-r from-amber-400 to-yellow-500 text-white shadow-sm' : 
                                           ($index === 1 ? 'bg-gradient-to-r from-gray-300 to-gray-400 text-white' : 
                                           ($index === 2 ? 'bg-gradient-to-r from-orange-400 to-amber-500 text-white' : 'bg-gray-100 text-gray-600')) }}">
                                        {{ $index + 1 }}
                                    </span>
                                </td>
                                <td>
                                    <span class="font-medium text-gray-800">{{ $producto->nombre }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="inline-flex items-center justify-center min-w-[40px] px-2.5 py-1 rounded-full text-xs font-semibold bg-brand-100 text-brand-700">
                                        {{ $producto->cantidad }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="font-semibold text-green-600">${{ number_format($producto->ingresos, 2) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="!text-center py-8 text-gray-500">Sin datos en este período</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Rentabilidad por Receta --}}
        <div class="card">
            <div class="card-header flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="font-semibold text-pastry-dark flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Rentabilidad por Receta
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">Margen de ganancia porcentual</p>
                </div>
                <div class="flex items-center gap-2 text-[11px] font-medium">
                    <span class="inline-flex items-center gap-1 text-emerald-700"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>≥50%</span>
                    <span class="inline-flex items-center gap-1 text-amber-700"><span class="w-2 h-2 rounded-full bg-amber-400"></span>30-49%</span>
                    <span class="inline-flex items-center gap-1 text-red-700"><span class="w-2 h-2 rounded-full bg-red-500"></span>&lt;30%</span>
                </div>
            </div>
            <div class="card-body">
                <div class="relative h-64">
                    <canvas id="rentabilidadChart"></canvas>
                </div>
            </div>
        </div>
        
        {{-- Clientes Frecuentes --}}
        <div class="card">
            <div class="card-header">
                <h3 class="font-semibold text-pastry-dark flex items-center gap-2">
                    <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Clientes Frecuentes
                </h3>
            </div>
            <div class="card-body p-0 max-h-80 overflow-y-auto">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th class="text-center" style="width: 100px;">Compras</th>
                            <th class="text-right" style="width: 120px;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientesFrecuentes as $cliente)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-400 to-accent-400 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 shadow-sm">
                                            {{ strtoupper(substr($cliente->cliente_nombre, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="font-medium text-sm text-gray-800 truncate">{{ $cliente->cliente_nombre }}</p>
                                            @if($cliente->cliente_email)
                                                <p class="text-xs text-gray-400 truncate">{{ $cliente->cliente_email }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="inline-flex items-center justify-center min-w-[40px] px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-700">
                                        {{ $cliente->total_compras }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="font-semibold text-green-600">${{ number_format($cliente->total_gastado, 2) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="!text-center py-8 text-gray-500">Sin clientes frecuentes</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Ingredientes más usados --}}
        <div class="card">
            <div class="card-header">
                <h3 class="font-semibold text-pastry-dark flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                    Ingredientes Más Usados
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Cantidad de recetas en las que participa cada ingrediente</p>
            </div>
            <div class="card-body">
                <div class="relative h-64">
                    <canvas id="ingredientesChart"></canvas>
                </div>
            </div>
        </div>
        
        {{-- Ventas Recientes --}}
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h3 class="font-semibold text-pastry-dark flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Ventas Recientes
                </h3>
                <a href="{{ route('ventas.index') }}" class="text-sm text-brand-600 hover:text-brand-700 font-medium">
                    Ver todas →
                </a>
            </div>
            <div class="card-body p-0 max-h-80 overflow-y-auto">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width: 100px;">Fecha</th>
                            <th>Cliente</th>
                            <th class="text-right" style="width: 100px;">Total</th>
                            <th class="text-center" style="width: 110px;">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ventasRecientes as $venta)
                            <tr>
                                <td>
                                    <span class="text-gray-600">{{ $venta->fecha_venta->format('d/m/Y') }}</span>
                                </td>
                                <td>
                                    <span class="font-medium text-gray-800">{{ $venta->cliente_nombre ?? 'Sin nombre' }}</span>
                                </td>
                                <td class="text-right">
                                    <span class="font-semibold text-green-600">${{ number_format($venta->total, 2) }}</span>
                                </td>
                                <td class="text-center">
                                    @php
                                        $estadoStyles = [
                                            'pendiente' => 'bg-amber-100 text-amber-700',
                                            'completada' => 'bg-green-100 text-green-700',
                                            'cancelada' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center justify-center min-w-[80px] px-2.5 py-1 rounded-full text-xs font-semibold {{ $estadoStyles[$venta->estado] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($venta->estado) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="!text-center py-8 text-gray-500">Sin ventas en este período</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Colores del tema
            const colors = {
                brand: '#a855f7',
                accent: '#d946ef',
                sky: '#0ea5e9',
                green: '#22c55e',
                amber: '#fbbf24',
                red: '#ef4444',
            };
            
            // Tipografía y estilo global de Chart.js
            Chart.defaults.font.family = '"Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif';
            Chart.defaults.color = '#6b7280';

            const tooltipStyle = {
                backgroundColor: '#3b0764',
                titleColor: '#ffffff',
                bodyColor: '#f3e8ff',
                borderColor: '#7c3aed',
                borderWidth: 1,
                padding: 12,
                cornerRadius: 10,
                displayColors: true,
                boxPadding: 5,
            };

            const gridStyle = {
                color: 'rgba(88, 28, 135, 0.08)',
                drawBorder: false,
            };

            // Opciones comunes
            const commonOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: tooltipStyle,
                }
            };
            
            // 1. Ventas por Mes (Line Chart con gradiente y estado vacío)
            const ventasData = @json($ventasPorMes);
            const hasVentasData = ventasData.length > 0 && ventasData.some(v => Number(v.total) > 0);
            if (!hasVentasData) {
                document.getElementById('ventasChart').classList.add('hidden');
                document.getElementById('ventasChartEmpty').classList.remove('hidden');
            } else {
                const vCtx = document.getElementById('ventasChart').getContext('2d');
                const vGradient = vCtx.createLinearGradient(0, 0, 0, 240);
                vGradient.addColorStop(0, 'rgba(124, 58, 237, 0.24)');
                vGradient.addColorStop(1, 'rgba(124, 58, 237, 0.0)');

                new Chart(vCtx, {
                    type: 'line',
                    data: {
                        labels: ventasData.map(v => v.mes_label || v.mes),
                        datasets: [{
                            label: 'Ingresos',
                            data: ventasData.map(v => Number(v.total)),
                            borderColor: '#7c3aed',
                            backgroundColor: vGradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.35,
                            pointBackgroundColor: '#7c3aed',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                        }]
                    },
                    options: {
                        ...commonOptions,
                        scales: {
                            x: {
                                grid: { display: false },
                                border: { display: false },
                            },
                            y: {
                                beginAtZero: true,
                                border: { display: false },
                                grid: gridStyle,
                                ticks: {
                                    padding: 8,
                                    callback: value => '$' + Number(value).toLocaleString()
                                }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                ...tooltipStyle,
                                callbacks: {
                                    label: ctx => ' Ingresos: $' + Number(ctx.parsed.y).toLocaleString()
                                }
                            }
                        }
                    }
                });
            }
            
            // 2. Ventas por Día de la Semana (Bar Chart limpio con día pico resaltado)
            const ventasDiaData = @json($ventasPorDia);
            const maxDia = Math.max(...ventasDiaData.map(v => Number(v.cantidad) || 0), 0);
            if (maxDia === 0) {
                document.getElementById('ventasDiaChart').classList.add('hidden');
                document.getElementById('ventasDiaChartEmpty').classList.remove('hidden');
            } else {
                new Chart(document.getElementById('ventasDiaChart'), {
                    type: 'bar',
                    data: {
                        labels: ventasDiaData.map(v => (v.dia || '').substring(0, 3)),
                        datasets: [{
                            label: 'Pedidos',
                            data: ventasDiaData.map(v => Number(v.cantidad)),
                            backgroundColor: ventasDiaData.map(v =>
                                Number(v.cantidad) === maxDia ? '#7c3aed' : 'rgba(168, 85, 247, 0.35)'
                            ),
                            hoverBackgroundColor: '#6d28d9',
                            borderRadius: { topLeft: 8, topRight: 8 },
                            borderSkipped: 'bottom',
                            maxBarThickness: 38,
                        }]
                    },
                    options: {
                        ...commonOptions,
                        scales: {
                            x: {
                                grid: { display: false },
                                border: { display: false },
                            },
                            y: {
                                beginAtZero: true,
                                border: { display: false },
                                grid: gridStyle,
                                ticks: { stepSize: 1, precision: 0, padding: 8 }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                ...tooltipStyle,
                                callbacks: {
                                    title: items => ventasDiaData[items[0].dataIndex]?.dia || items[0].label,
                                    label: ctx => ` ${ctx.parsed.y} ${ctx.parsed.y === 1 ? 'venta' : 'ventas'}`
                                }
                            }
                        }
                    }
                });
            }
            
            // 3. Presupuestos por Estado (Doughnut Chart con total en el centro)
            const presData = @json($presupuestosPorEstado);
            const presTotal = Object.values(presData).reduce((a, b) => a + Number(b), 0);
            const presLabels = {
                'pendiente': 'Pendiente',
                'aprobado': 'Aprobado',
                'rechazado': 'Rechazado',
                'convertido': 'Convertido'
            };
            const presColors = {
                'pendiente': '#f59e0b',
                'aprobado': '#10b981',
                'rechazado': '#ef4444',
                'convertido': '#0ea5e9'
            };
            if (presTotal === 0) {
                document.getElementById('presupuestosChart').classList.add('hidden');
                document.getElementById('presupuestosChartEmpty').classList.remove('hidden');
            } else {
                const centerTextPlugin = {
                    id: 'centerText',
                    afterDraw(chart) {
                        const { ctx, chartArea: { left, right, top, bottom } } = chart;
                        const cx = (left + right) / 2;
                        const cy = (top + bottom) / 2;
                        ctx.save();
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.font = '700 24px "Quicksand", sans-serif';
                        ctx.fillStyle = '#581c87';
                        ctx.fillText(String(presTotal), cx, cy - 8);
                        ctx.font = '500 11px "Plus Jakarta Sans", sans-serif';
                        ctx.fillStyle = '#6b7280';
                        ctx.fillText('Total', cx, cy + 12);
                        ctx.restore();
                    }
                };

                new Chart(document.getElementById('presupuestosChart'), {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(presData).map(k => presLabels[k] || k),
                        datasets: [{
                            data: Object.values(presData),
                            backgroundColor: Object.keys(presData).map(k => presColors[k] || '#6b7280'),
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 6
                        }]
                    },
                    plugins: [centerTextPlugin],
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                display: true,
                                position: 'bottom',
                                labels: {
                                    padding: 14,
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    font: { size: 12 }
                                }
                            },
                            tooltip: {
                                ...tooltipStyle,
                                callbacks: {
                                    label: ctx => {
                                        const val = Number(ctx.parsed);
                                        const pct = Math.round((val / presTotal) * 100);
                                        return ` ${ctx.label}: ${val} (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
            
            // 4. Rentabilidad por Receta (Horizontal Bar)
            const rentabilidadData = @json($rentabilidadRecetas);
            new Chart(document.getElementById('rentabilidadChart'), {
                type: 'bar',
                data: {
                    labels: rentabilidadData.map(r => r.nombre.substring(0, 22) + (r.nombre.length > 22 ? '…' : '')),
                    datasets: [{
                        label: 'Margen %',
                        data: rentabilidadData.map(r => r.margen_ganancia),
                        backgroundColor: rentabilidadData.map(r => {
                            if (r.margen_ganancia >= 50) return 'rgba(16, 185, 129, 0.85)';
                            if (r.margen_ganancia >= 30) return 'rgba(245, 158, 11, 0.85)';
                            return 'rgba(239, 68, 68, 0.85)';
                        }),
                        borderRadius: 6,
                        borderSkipped: false,
                        maxBarThickness: 22,
                    }]
                },
                options: {
                    ...commonOptions,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true,
                            max: 100,
                            border: { display: false },
                            grid: gridStyle,
                            ticks: {
                                callback: value => value + '%'
                            }
                        },
                        y: {
                            grid: { display: false },
                            border: { display: false },
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            ...tooltipStyle,
                            callbacks: {
                                title: items => rentabilidadData[items[0].dataIndex]?.nombre || items[0].label,
                                label: context => {
                                    const receta = rentabilidadData[context.dataIndex];
                                    return [
                                        ` Margen: ${Number(context.parsed.x).toFixed(1)}%`,
                                        ` Ganancia: $${Number(receta.ganancia).toLocaleString()}`,
                                        ` Precio venta: $${Number(receta.precio_venta).toLocaleString()}`
                                    ];
                                }
                            }
                        }
                    }
                }
            });
            
            // 5. Ingredientes más usados (Horizontal Bar)
            const ingredientesData = @json($topIngredientes);
            new Chart(document.getElementById('ingredientesChart'), {
                type: 'bar',
                data: {
                    labels: ingredientesData.map(i => i.nombre.substring(0, 20) + (i.nombre.length > 20 ? '…' : '')),
                    datasets: [{
                        label: 'En recetas',
                        data: ingredientesData.map(i => i.en_recetas),
                        backgroundColor: 'rgba(124, 58, 237, 0.78)',
                        hoverBackgroundColor: '#6d28d9',
                        borderRadius: 6,
                        borderSkipped: false,
                        maxBarThickness: 22,
                    }]
                },
                options: {
                    ...commonOptions,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true,
                            border: { display: false },
                            grid: gridStyle,
                            ticks: { stepSize: 1, precision: 0 }
                        },
                        y: {
                            grid: { display: false },
                            border: { display: false },
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            ...tooltipStyle,
                            callbacks: {
                                title: items => ingredientesData[items[0].dataIndex]?.nombre || items[0].label,
                                label: ctx => ` Usado en ${ctx.parsed.x} ${ctx.parsed.x === 1 ? 'receta' : 'recetas'}`
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
