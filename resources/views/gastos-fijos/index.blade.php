<x-app-layout>
    <x-slot name="title">Gastos Fijos</x-slot>
    
    @php
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
    @endphp
    
    <div x-data="{
        showDeleteModal: false,
        gastoToDelete: null,
        openDeleteModal(gasto) {
            this.gastoToDelete = gasto;
            this.showDeleteModal = true;
        },
        closeDeleteModal() {
            this.showDeleteModal = false;
            this.gastoToDelete = null;
        }
    }">

    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-9 h-9 flex-shrink-0" style="background-color: #10b981;">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </span>
                Gastos Fijos
            </h1>
            <p class="page-subtitle">Registra tus servicios públicos y gastos mensuales</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('gastos-fijos.configuracion') }}" class="btn btn-secondary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Configurar
            </a>
            <a href="{{ route('gastos-fijos.create', ['mes' => $mes, 'anio' => $anio]) }}" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nuevo Gasto
            </a>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="card border-l-4 border-fuchsia-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Total Mensual</p>
                        <p class="text-3xl font-bold mt-1 text-fuchsia-600">${{ number_format($totalMensual, 2) }}</p>
                        <p class="text-gray-400 text-sm mt-1">{{ $meses[$mes] }} {{ $anio }}</p>
                    </div>
                    <div class="w-14 h-14 bg-fuchsia-100 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-fuchsia-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card border-l-4 border-violet-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Overhead / Producto</p>
                        <p class="text-3xl font-bold mt-1 text-violet-600">${{ number_format($overheadPorProducto, 2) }}</p>
                        <p class="text-gray-400 text-sm mt-1">Por cada producto</p>
                    </div>
                    <div class="w-14 h-14 bg-violet-100 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card border-l-4 border-pink-500">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide">Productos Estimados</p>
                        <p class="text-3xl font-bold mt-1 text-pink-600">{{ auth()->user()->productos_mensuales_estimados ?? 50 }}</p>
                        <p class="text-gray-400 text-sm mt-1">Por mes</p>
                    </div>
                    <div class="w-14 h-14 bg-pink-100 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="px-6 py-4 border-b border-cream-200">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <form method="GET" action="{{ route('gastos-fijos.index') }}" class="flex items-center gap-3">
                    <select name="mes" class="form-select">
                        @foreach($meses as $numMes => $nombreMes)
                            <option value="{{ $numMes }}" {{ $mes == $numMes ? 'selected' : '' }}>{{ $nombreMes }}</option>
                        @endforeach
                    </select>
                    <select name="anio" class="form-select">
                        @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                            <option value="{{ $y }}" {{ $anio == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="btn btn-secondary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Ver
                    </button>
                </form>
                
                <form method="POST" action="{{ route('gastos-fijos.copiar') }}">
                    @csrf
                    <input type="hidden" name="mes" value="{{ $mes }}">
                    <input type="hidden" name="anio" value="{{ $anio }}">
                    <button type="submit" class="btn btn-secondary" onclick="return confirm('¿Copiar gastos del mes anterior?')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        Copiar mes anterior
                    </button>
                </form>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Notas</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gastos as $gasto)
                        <tr class="{{ !$gasto->activo ? 'opacity-50' : '' }}">
                            <td>
                                <div class="flex items-center gap-3">
                                    @php
                                        $iconos = [
                                            'servicio' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                                            'alquiler' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
                                            'seguro' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                                            'mantenimiento' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
                                            'otro' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"/>',
                                        ];
                                        $colores = [
                                            'servicio' => 'from-yellow-100 to-amber-100 text-amber-600',
                                            'alquiler' => 'from-blue-100 to-indigo-100 text-indigo-600',
                                            'seguro' => 'from-green-100 to-emerald-100 text-emerald-600',
                                            'mantenimiento' => 'from-purple-100 to-violet-100 text-violet-600',
                                            'otro' => 'from-gray-100 to-slate-100 text-slate-600',
                                        ];
                                    @endphp
                                    @php
                                        $iconColor = ['servicio'=>'text-amber-600','alquiler'=>'text-indigo-600','seguro'=>'text-emerald-600','mantenimiento'=>'text-violet-600','otro'=>'text-slate-600'];
                                        $iconBg    = ['servicio'=>'bg-amber-100','alquiler'=>'bg-indigo-100','seguro'=>'bg-emerald-100','mantenimiento'=>'bg-violet-100','otro'=>'bg-slate-100'];
                                    @endphp
                                    <div class="w-8 h-8 {{ $iconBg[$gasto->tipo] ?? $iconBg['otro'] }} {{ $iconColor[$gasto->tipo] ?? $iconColor['otro'] }} flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            {!! $iconos[$gasto->tipo] ?? $iconos['otro'] !!}
                                        </svg>
                                    </div>
                                    <span class="font-medium text-pastry-dark">{{ $gasto->nombre }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="text-sm text-gray-600">{{ \App\Models\GastoFijo::TIPOS[$gasto->tipo] ?? $gasto->tipo }}</span>
                            </td>
                            <td class="font-bold text-emerald-600">${{ number_format($gasto->monto, 2) }}</td>
                            <td>
                                @if($gasto->activo)
                                    <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium border-l-2 border-green-500 bg-green-50 text-green-700">Activo</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium border-l-2 border-gray-400 bg-gray-50 text-gray-600">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-sm text-gray-500 max-w-[200px] truncate">{{ $gasto->notas ?? '-' }}</td>
                            <td class="!text-center">
                                <div class="inline-flex items-center justify-center gap-1">
                                    <a href="{{ route('gastos-fijos.edit', $gasto) }}" 
                                       class="tooltip inline-flex items-center justify-center w-9 h-9 text-fuchsia-600 bg-fuchsia-50 hover:bg-fuchsia-100 hover:text-fuchsia-700 transition-colors duration-150"
                                       data-tooltip="Editar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <button type="button"
                                            @click="openDeleteModal({ id: {{ $gasto->id }}, nombre: {{ Js::from($gasto->nombre) }} })"
                                            class="tooltip inline-flex items-center justify-center w-9 h-9 text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 transition-colors duration-150"
                                            data-tooltip="Eliminar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="!p-0">
                                <div class="h-1 bg-gradient-to-r from-emerald-400 via-teal-400 to-green-400"></div>
                                <div class="px-12 py-14 flex flex-col items-center text-center" style="gap: 3rem">
                                    <div class="relative">
                                        <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-emerald-100 via-teal-100 to-green-100 flex items-center justify-center shadow-lg">
                                            <svg class="w-12 h-12 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </div>
                                        <span class="absolute -top-2 -right-2 w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center text-base shadow">💡</span>
                                        <span class="absolute -bottom-1 -left-3 w-7 h-7 bg-blue-100 rounded-full flex items-center justify-center text-sm shadow">🔄</span>
                                    </div>

                                    <div class="flex flex-col items-center gap-3">
                                        <h3 class="text-xl font-display font-bold text-pastry-dark">
                                            Sin gastos para {{ $meses[$mes] }} {{ $anio }}
                                        </h3>
                                        <p class="text-gray-500 max-w-sm leading-relaxed">
                                            Agrega los gastos fijos de este mes o cópialos del mes anterior para ahorrar tiempo.
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-center gap-3">
                                        <a href="{{ route('gastos-fijos.create', ['mes' => $mes, 'anio' => $anio]) }}"
                                           class="btn btn-primary px-6 py-2.5 shadow-lg hover:shadow-xl transition-shadow">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            Agregar gasto
                                        </a>
                                        <form method="POST" action="{{ route('gastos-fijos.copiar') }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="mes" value="{{ $mes }}">
                                            <input type="hidden" name="anio" value="{{ $anio }}">
                                            <button type="submit" class="btn btn-secondary px-6 py-2.5"
                                                    onclick="return confirm('¿Copiar gastos del mes anterior?')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                                </svg>
                                                Copiar mes anterior
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($gastos->count() > 0)
                <tfoot class="bg-cream-50">
                    <tr>
                        <td colspan="2" class="font-semibold text-pastry-dark">Total</td>
                        <td class="font-bold text-xl text-emerald-600">${{ number_format($totalMensual, 2) }}</td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
    
    <div class="card mt-6">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-pastry-dark mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                ¿Cómo funciona?
            </h3>
            <div class="grid md:grid-cols-3 gap-4 text-sm text-gray-600">
                <div class="bg-cream-50 rounded-xl p-4">
                    <div class="font-medium text-pastry-dark mb-1">1. Registra tus gastos</div>
                    <p>Agrega luz, gas, agua, alquiler y otros gastos fijos mensuales.</p>
                </div>
                <div class="bg-cream-50 rounded-xl p-4">
                    <div class="font-medium text-pastry-dark mb-1">2. Estima tu producción</div>
                    <p>Configura cuántos productos vendes al mes para calcular el overhead.</p>
                </div>
                <div class="bg-cream-50 rounded-xl p-4">
                    <div class="font-medium text-pastry-dark mb-1">3. Costo real por receta</div>
                    <p>El costo de servicios se sumará automáticamente a cada receta.</p>
                </div>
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
                            <h3 class="text-xl font-bold text-gray-900 mb-2">¿Eliminar gasto?</h3>
                            <p class="text-gray-600 mb-2">Estás a punto de eliminar:</p>
                            <p class="font-semibold text-pastry-dark text-lg" x-text="gastoToDelete?.nombre"></p>
                            <p class="text-sm text-gray-500 mt-3">Esta acción no se puede deshacer.</p>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 flex gap-3">
                            <button type="button" @click="closeDeleteModal()" class="btn btn-secondary flex-1">
                                Cancelar
                            </button>
                            <form :action="'/gastos-fijos/' + gastoToDelete?.id" method="POST" class="flex-1">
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
