<x-app-layout>
    <x-slot name="title">Recursos</x-slot>

    <div x-data="recursosPage()" x-init="setTimeout(() => { loading = false; filterRecursos(); _applyView(); }, 500)">
        <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-9 h-9 flex-shrink-0" style="background-color: #a855f7;">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </span>
                    Recursos
                </h1>
                <p class="page-subtitle">Ingredientes y materiales para tus recetas</p>
            </div>
            <button @click="openModal = true" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nuevo Recurso
            </button>
        </div>

        {{-- Loading --}}
        <div x-show="loading" x-cloak>
            <x-loader text="Cargando recursos" size="small" />
        </div>

        @if($recursos->isEmpty())
            <div class="card overflow-hidden" x-show="!loading" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="h-2 bg-gradient-to-r from-fuchsia-400 via-pink-400 to-rose-400"></div>
                <div class="px-12 py-16 flex flex-col items-center text-center" style="gap: 3.5rem">
                    <div class="relative">
                        <div class="w-28 h-28 rounded-3xl bg-gradient-to-br from-fuchsia-100 via-pink-100 to-rose-100 flex items-center justify-center shadow-lg">
                            <svg class="w-14 h-14 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <span class="absolute -top-2 -right-2 w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center text-base shadow">🧁</span>
                        <span class="absolute -bottom-1 -left-3 w-7 h-7 bg-emerald-100 rounded-full flex items-center justify-center text-sm shadow">📦</span>
                    </div>
                    <div class="flex flex-col items-center gap-3">
                        <h3 class="text-2xl font-display font-bold text-pastry-dark">¡Empieza con tus recursos!</h3>
                        <p class="text-gray-500 max-w-md leading-relaxed">
                            Los recursos son los ingredientes y materiales que usas en tus recetas.
                        </p>
                    </div>
                    <button @click="openModal = true" class="btn btn-primary text-base px-8 py-3 shadow-lg hover:shadow-xl transition-shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar primer recurso
                    </button>
                </div>
            </div>
        @else
            <div class="card" x-show="!loading" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="px-4 py-3 border-b border-cream-200">
                    <div class="flex flex-wrap items-center gap-3">
                        {{-- Buscador --}}
                        <div class="relative flex-1 min-w-[200px]">
                            <svg class="absolute left-2 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" x-model="searchQuery" @input="filterRecursos()"
                                   placeholder="Buscar por nombre..."
                                   class="form-input pl-10 pr-10 text-sm">
                            <div x-show="searchQuery.length > 0" class="absolute right-3 top-1/2 -translate-y-1/2">
                                <button @click="searchQuery = ''; filterRecursos()" class="p-1 text-gray-400 hover:text-gray-600 rounded-full hover:bg-gray-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        {{-- Filtro tipo --}}
                        <select x-model="tipoFiltro" @change="filterRecursos()"
                                class="form-select text-sm w-44">
                            <option value="">Todos los tipos</option>
                            <option value="ingrediente">🧂 Ingrediente</option>
                            <option value="recurso_fijo">📦 Recurso fijo</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><button type="button" @click="sortBy('nombre')" class="flex items-center gap-1 hover:text-pastry-dark transition-colors">Nombre <span x-text="sortCol==='nombre' ? (sortDir==='asc'?'↑':'↓') : '↕'" :class="sortCol==='nombre' ? 'text-brand-500' : 'text-gray-300'" class="text-xs"></span></button></th>
                                <th><button type="button" @click="sortBy('tipo')" class="flex items-center gap-1 hover:text-pastry-dark transition-colors">Tipo <span x-text="sortCol==='tipo' ? (sortDir==='asc'?'↑':'↓') : '↕'" :class="sortCol==='tipo' ? 'text-brand-500' : 'text-gray-300'" class="text-xs"></span></button></th>
                                <th><button type="button" @click="sortBy('lugar')" class="flex items-center gap-1 hover:text-pastry-dark transition-colors">Lugar de compra <span x-text="sortCol==='lugar' ? (sortDir==='asc'?'↑':'↓') : '↕'" :class="sortCol==='lugar' ? 'text-brand-500' : 'text-gray-300'" class="text-xs"></span></button></th>
                                <th><button type="button" @click="sortBy('cantidad')" class="flex items-center gap-1 hover:text-pastry-dark transition-colors">Presentación <span x-text="sortCol==='cantidad' ? (sortDir==='asc'?'↑':'↓') : '↕'" :class="sortCol==='cantidad' ? 'text-brand-500' : 'text-gray-300'" class="text-xs"></span></button></th>
                                <th><button type="button" @click="sortBy('precio')" class="flex items-center gap-1 hover:text-pastry-dark transition-colors">Precio compra <span x-text="sortCol==='precio' ? (sortDir==='asc'?'↑':'↓') : '↕'" :class="sortCol==='precio' ? 'text-brand-500' : 'text-gray-300'" class="text-xs"></span></button></th>
                                <th><button type="button" @click="sortBy('costo')" class="flex items-center gap-1 hover:text-pastry-dark transition-colors">Costo por unidad <span x-text="sortCol==='costo' ? (sortDir==='asc'?'↑':'↓') : '↕'" :class="sortCol==='costo' ? 'text-brand-500' : 'text-gray-300'" class="text-xs"></span></button></th>
                                <th><button type="button" @click="sortBy('stock')" class="flex items-center gap-1 hover:text-pastry-dark transition-colors">Stock <span x-text="sortCol==='stock' ? (sortDir==='asc'?'↑':'↓') : '↕'" :class="sortCol==='stock' ? 'text-brand-500' : 'text-gray-300'" class="text-xs"></span></button></th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recursos as $recurso)
                                @php
                                    $precioCompra = $recurso['precio_compra'] ?? null;
                                @endphp
                                <tr class="recurso-row"
                                    data-tipo="{{ $recurso['tipo'] }}"
                                    data-nombre="{{ strtolower($recurso['nombre']) }}"
                                    data-lugar="{{ strtolower($recurso['lugar_compra'] ?? '') }}"
                                    data-cantidad="{{ $recurso['cantidad_presentacion'] ?? 0 }}"
                                    data-precio="{{ $precioCompra ?? 0 }}"
                                    data-costo="{{ $recurso['costo'] }}"
                                    data-stock="{{ $recurso['stock'] ?? 0 }}"
                                    data-search="{{ strtolower($recurso['nombre'] . ' ' . ($recurso['categoria'] ?? '') . ' ' . $recurso['unidad'] . ' ' . ($recurso['lugar_compra'] ?? '')) }}">
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $recurso['tipo'] === 'ingrediente' ? 'bg-gradient-to-br from-fuchsia-100 to-pink-100' : 'bg-gradient-to-br from-sky-100 to-blue-100' }}">
                                                <span class="font-bold text-sm {{ $recurso['tipo'] === 'ingrediente' ? 'text-fuchsia-700' : 'text-sky-700' }}">
                                                    {{ strtoupper(substr($recurso['nombre'], 0, 2)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <p class="font-medium text-pastry-dark">{{ $recurso['nombre'] }}</p>
                                                @if($recurso['descripcion'])
                                                    <p class="text-xs text-gray-500 truncate max-w-[180px]">{{ $recurso['descripcion'] }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($recurso['tipo'] === 'ingrediente')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-fuchsia-100 text-fuchsia-700">Ingrediente</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-sky-100 text-sky-700">Recurso fijo</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($recurso['lugar_compra']))
                                            <span class="text-sm text-gray-700">{{ $recurso['lugar_compra'] }}</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($recurso['cantidad_presentacion'])
                                            <span class="text-sm text-gray-700">{{ number_format($recurso['cantidad_presentacion'], 0) }} {{ $recurso['unidad'] }}</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($precioCompra !== null)
                                            <span class="font-semibold text-indigo-600">${{ number_format($precioCompra, 0) }}</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <span class="font-semibold text-green-600">${{ number_format($recurso['costo'], 2) }}</span>
                                            <span class="text-xs text-gray-400">/{{ $recurso['unidad'] }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($recurso['stock'] !== null)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $recurso['stock'] < 10 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $recurso['stock'] < 10 ? 'bg-red-500' : 'bg-green-500' }}"></span>
                                                {{ (int) $recurso['stock'] }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="!text-center">
                                        <div class="inline-flex items-center justify-center gap-1">
                                            <button type="button"
                                               @click="editarRecurso(@js($recurso))"
                                               class="tooltip inline-flex items-center justify-center w-9 h-9 text-fuchsia-600 bg-fuchsia-50 hover:bg-fuchsia-100 rounded-xl transition-all duration-200 hover:shadow-md"
                                               data-tooltip="Editar">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>
                                            <button type="button"
                                                    @click="confirmarEliminar('{{ $recurso['tipo'] }}', {{ $recurso['id'] }}, '{{ addslashes($recurso['nombre']) }}')"
                                                    class="tooltip inline-flex items-center justify-center w-9 h-9 text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition-all duration-200 hover:shadow-md"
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
                    {{-- Paginación --}}
                    <div x-show="totalVisible > perPage" class="flex items-center justify-between px-4 py-3 border-t border-cream-200">
                        <span class="text-sm text-gray-500" x-text="`Mostrando ${Math.min((currentPage-1)*perPage+1, totalVisible)}–${Math.min(currentPage*perPage, totalVisible)} de ${totalVisible}`"></span>
                        <div class="flex items-center gap-2">
                            <button @click="goToPage(currentPage - 1)" :disabled="currentPage === 1" class="btn btn-secondary btn-sm" :class="currentPage === 1 ? 'opacity-40 cursor-not-allowed' : ''">←</button>
                            <span class="text-sm text-gray-600 px-1" x-text="`${currentPage} / ${totalPages}`"></span>
                            <button @click="goToPage(currentPage + 1)" :disabled="currentPage >= totalPages" class="btn btn-secondary btn-sm" :class="currentPage >= totalPages ? 'opacity-40 cursor-not-allowed' : ''">→</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ===================== MODAL CREAR ===================== --}}
        <template x-teleport="body">
            <div x-show="openModal" x-cloak class="fixed inset-0 z-[9999] overflow-y-auto" @keydown.escape.window="openModal = false">
                <div x-show="openModal"
                     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="openModal = false"></div>

                <div class="fixed inset-0 z-10 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div x-show="openModal"
                             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                             class="relative w-full max-w-2xl overflow-hidden" style="background-color:#fdf6ef;background-image:repeating-linear-gradient(-45deg,rgba(160,120,60,0.025) 0px,rgba(160,120,60,0.025) 1px,transparent 1px,transparent 8px);box-shadow:5px 5px 20px rgba(0,0,0,0.25),-2px -2px 8px rgba(0,0,0,0.08);" @click.stop>

                            <div class="flex items-center justify-between px-6 py-4 border-b border-cream-200 bg-gradient-to-r from-fuchsia-50 via-pink-50 to-cream-50">
                                <div>
                                    <h2 class="text-xl font-display font-bold text-pastry-dark">Nuevo Recurso</h2>
                                    <p class="text-sm text-gray-500">Ingrediente o recurso fijo</p>
                                </div>
                                <button @click="openModal = false" class="p-2 hover:bg-cream-200 transition-colors">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <form action="{{ route('recursos.store') }}" method="POST"
                                  x-data="{
                                    tipo: 'ingrediente',
                                    unidad: '',
                                    precioCompra: '',
                                    cantidadPresentacion: '',
                                    factores: [{ unidad_destino: '', factor: '' }],
                                    get costoUnidad() {
                                        const p = parseFloat(this.precioCompra) || 0;
                                        const c = parseFloat(this.cantidadPresentacion) || 0;
                                        return c > 0 ? (p / c) : 0;
                                    }
                                  }">
                                @csrf
                                <input type="hidden" name="tipo" :value="tipo">

                                <div class="px-6 py-5 space-y-4 max-h-[65vh] overflow-y-auto">

                                    {{-- 1. Tipo --}}
                                    <div>
                                        <label class="form-label">Tipo de recurso *</label>
                                        <div class="grid grid-cols-2 gap-3 mt-1">
                                            <button type="button" @click="tipo = 'ingrediente'; unidad = ''"
                                                    :class="tipo === 'ingrediente' ? 'border-fuchsia-500 bg-fuchsia-50 ring-1 ring-fuchsia-400' : 'border-cream-300 hover:border-gray-300'"
                                                    class="flex items-center gap-3 p-3 rounded-xl border-2 transition-all text-left">
                                                <span class="text-lg">🧂</span>
                                                <div>
                                                    <p class="font-semibold text-sm text-pastry-dark">Ingrediente</p>
                                                    <p class="text-xs text-gray-400">Con conversiones</p>
                                                </div>
                                            </button>
                                            <button type="button" @click="tipo = 'recurso_fijo'; unidad = 'unidad'"
                                                    :class="tipo === 'recurso_fijo' ? 'border-sky-500 bg-sky-50 ring-1 ring-sky-400' : 'border-cream-300 hover:border-gray-300'"
                                                    class="flex items-center gap-3 p-3 rounded-xl border-2 transition-all text-left">
                                                <span class="text-lg">📦</span>
                                                <div>
                                                    <p class="font-semibold text-sm text-pastry-dark">Recurso fijo</p>
                                                    <p class="text-xs text-gray-400">Empaques, otros</p>
                                                </div>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- 2. Nombre --}}
                                    <div>
                                        <label class="form-label">Nombre *</label>
                                        <input type="text" name="nombre" class="form-input" placeholder="Ej: Harina de trigo" required>
                                    </div>

                                    {{-- Marca (solo ingredientes) --}}
                                    <div x-show="tipo === 'ingrediente'">
                                        <label class="form-label">Marca</label>
                                        <input type="text" name="marca" list="list-marcas" class="form-input" placeholder="Ej: La Especial" autocomplete="off">
                                    </div>

                                    {{-- Lugar de compra (siempre visible, aplica a ambos tipos) --}}
                                    <div>
                                        <label class="form-label">Lugar de compra</label>
                                        <input type="text" name="lugar_compra" list="list-lugares" class="form-input" placeholder="Ej: Makro" autocomplete="off">
                                    </div>

                                    {{-- 3. Cantidad de presentación --}}
                                    <div>
                                        <label class="form-label">Cantidad de presentación *</label>
                                        <p class="text-xs text-gray-500 mb-1">¿Cuántas unidades trae lo que compraste?</p>
                                        <input type="number" name="cantidad_presentacion"
                                               @input="cantidadPresentacion = $event.target.value"
                                               step="any" min="0.0001"
                                               class="form-input" placeholder="Ej: 1000 (si compraste 1000g de harina)" required>
                                    </div>

                                    {{-- 4. Unidad (depende del tipo) --}}
                                    <div>
                                        <label class="form-label">Unidad *</label>
                                        <div x-show="tipo === 'ingrediente'">
                                            <select name="unidad_base" x-model="unidad" class="form-select">
                                                <option value="">Seleccionar...</option>
                                                <option value="kg">Kilogramo (kg)</option>
                                                <option value="g">Gramo (g)</option>
                                                <option value="l">Litro (l)</option>
                                                <option value="ml">Mililitro (ml)</option>
                                                <option value="unidad">Unidad</option>
                                            </select>
                                        </div>
                                        <div x-show="tipo === 'recurso_fijo'">
                                            <select name="unidad" x-model="unidad" class="form-select">
                                                <option value="unidad">Unidad</option>
                                                <option value="paquete">Paquete</option>
                                                <option value="rollo">Rollo</option>
                                                <option value="metro">Metro</option>
                                                <option value="pliego">Pliego</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- 5. Precio de compra --}}
                                    <div>
                                        <label class="form-label">Precio de compra total *</label>
                                        <p class="text-xs text-gray-500 mb-1">Lo que pagaste por el paquete/bolsa completa</p>
                                        <div class="money-input-wrapper">
                                            <span class="currency-symbol">$</span>
                                            <input type="text" name="precio_compra"
                                                   :value="precioCompra ? formatMiles(precioCompra) : ''"
                                                   @input="precioCompra = parseMiles($event.target.value)"
                                                   inputmode="numeric" data-money
                                                   class="money-input" placeholder="0" required>
                                        </div>
                                    </div>

                                    {{-- 6. Resultado: costo por unidad --}}
                                    <div class="p-4 rounded-xl bg-green-50 border border-green-200">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-semibold text-green-800">Costo por unidad</p>
                                                <p class="text-xs text-green-600">precio ÷ cantidad</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-2xl font-bold text-green-700">
                                                    $<span x-text="costoUnidad > 0 ? costoUnidad.toLocaleString('es-CO', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '—'"></span>
                                                </p>
                                                <p class="text-xs text-green-500" x-text="unidad ? 'por ' + unidad : 'selecciona unidad'"></p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- 7. Categoría (solo recurso fijo) --}}
                                    <div x-show="tipo === 'recurso_fijo'">
                                        <label class="form-label">Categoría *</label>
                                        <select name="categoria" class="form-select">
                                            <option value="">Seleccionar...</option>
                                            <option value="Empaques">Empaques</option>
                                            <option value="Decoración">Decoración</option>
                                            <option value="Papelería">Papelería</option>
                                            <option value="Utensilios">Utensilios</option>
                                            <option value="Otros">Otros</option>
                                        </select>
                                    </div>

                                    {{-- 8. Stock --}}
                                    <div>
                                        <label class="form-label">Stock actual</label>
                                        <input type="number" name="stock" step="1" min="0" class="form-input" placeholder="0">
                                    </div>

                                    {{-- 10. Factores de conversión (solo ingredientes) --}}
                                    <div x-show="tipo === 'ingrediente'" class="pt-3 border-t border-cream-200">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <p class="font-semibold text-pastry-dark text-sm">Factores de Conversión</p>
                                                <p class="text-xs text-gray-500">Ej: 1 kg = 1000 g → factor = 1000</p>
                                            </div>
                                            <button type="button" @click="factores.push({ unidad_destino: '', factor: '' })"
                                                    class="text-brand-600 hover:text-brand-700 text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                Agregar
                                            </button>
                                        </div>
                                        <div class="space-y-2">
                                            <template x-for="(factor, index) in factores" :key="index">
                                                <div class="flex gap-2 items-center p-3 bg-cream-50 rounded-xl">
                                                    <div class="flex-1">
                                                        <select :name="'factores['+index+'][unidad_destino]'" x-model="factor.unidad_destino" class="form-select text-sm py-2">
                                                            <option value="">Unidad destino</option>
                                                            <option value="kg">Kilogramo (kg)</option>
                                                            <option value="g">Gramo (g)</option>
                                                            <option value="l">Litro (l)</option>
                                                            <option value="ml">Mililitro (ml)</option>
                                                            <option value="unidad">Unidad</option>
                                                            <option value="cucharada">Cucharada</option>
                                                            <option value="cucharadita">Cucharadita</option>
                                                        </select>
                                                    </div>
                                                    <div class="flex-1">
                                                        <input type="number" :name="'factores['+index+'][factor]'" x-model="factor.factor"
                                                               step="0.000001" placeholder="Factor" class="form-input text-sm py-2">
                                                    </div>
                                                    <button type="button" @click="factores.splice(index, 1)"
                                                            x-show="factores.length > 1"
                                                            class="p-1.5 text-red-500 hover:bg-red-100 rounded-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-cream-200 bg-cream-50/50">
                                    <button type="button" @click="openModal = false" class="btn btn-secondary">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Guardar Recurso
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- ===================== MODAL EDITAR ===================== --}}
        <template x-teleport="body">
            <div x-show="editModal" x-cloak class="fixed inset-0 z-[9999] overflow-y-auto" @keydown.escape.window="editModal = false">
                <div x-show="editModal"
                     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="editModal = false"></div>

                <div class="fixed inset-0 z-10 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div x-show="editModal"
                             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                             class="relative w-full max-w-2xl overflow-hidden" style="background-color:#fdf6ef;background-image:repeating-linear-gradient(-45deg,rgba(160,120,60,0.025) 0px,rgba(160,120,60,0.025) 1px,transparent 1px,transparent 8px);box-shadow:5px 5px 20px rgba(0,0,0,0.25),-2px -2px 8px rgba(0,0,0,0.08);" @click.stop>

                            <div class="flex items-center justify-between px-6 py-4 border-b border-cream-200 bg-gradient-to-r from-fuchsia-50 via-pink-50 to-cream-50">
                                <div>
                                    <h2 class="text-xl font-display font-bold text-pastry-dark">Editar Recurso</h2>
                                    <p class="text-sm text-gray-500" x-text="recursoEdit.tipo === 'ingrediente' ? 'Ingrediente' : 'Recurso fijo'"></p>
                                </div>
                                <button @click="editModal = false" class="p-2 hover:bg-cream-200 transition-colors">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <form :action="'/recursos/' + recursoEdit.tipo + '/' + recursoEdit.id" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="px-6 py-5 space-y-4 max-h-[65vh] overflow-y-auto">

                                    {{-- Indicador tipo (readonly) --}}
                                    <div class="p-3 rounded-xl flex items-center gap-3"
                                         :class="recursoEdit.tipo === 'ingrediente' ? 'bg-fuchsia-50 border border-fuchsia-200' : 'bg-sky-50 border border-sky-200'">
                                        <span class="text-lg" x-text="recursoEdit.tipo === 'ingrediente' ? '🧂' : '📦'"></span>
                                        <div>
                                            <p class="font-semibold text-sm" x-text="recursoEdit.tipo === 'ingrediente' ? 'Ingrediente' : 'Recurso fijo'"></p>
                                            <p class="text-xs text-gray-500">El tipo no se puede cambiar</p>
                                        </div>
                                    </div>

                                    {{-- Nombre --}}
                                    <div>
                                        <label class="form-label">Nombre *</label>
                                        <input type="text" name="nombre" x-model="recursoEdit.nombre"
                                               class="form-input" required>
                                    </div>

                                    {{-- Marca (solo ingredientes) --}}
                                    <div x-show="recursoEdit.tipo === 'ingrediente'">
                                        <label class="form-label">Marca</label>
                                        <input type="text" name="marca" x-model="recursoEdit.marca"
                                               list="list-marcas" class="form-input" placeholder="Ej: La Especial">
                                    </div>

                                    {{-- Lugar de compra (siempre visible) --}}
                                    <div>
                                        <label class="form-label">Lugar de compra</label>
                                        <input type="text" name="lugar_compra" x-model="recursoEdit.lugar_compra"
                                               list="list-lugares" class="form-input" placeholder="Ej: Makro">
                                    </div>

                                    {{-- Cantidad de presentación --}}
                                    <div>
                                        <label class="form-label">Cantidad de presentación *</label>
                                        <p class="text-xs text-gray-500 mb-1">¿Cuántas unidades trae lo que compraste?</p>
                                        <input type="number" name="cantidad_presentacion"
                                               :value="recursoEdit.cantidad_presentacion"
                                               @input="recursoEdit.cantidad_presentacion = $event.target.value"
                                               step="any" min="0.0001"
                                               class="form-input" placeholder="Ej: 1000" required>
                                    </div>

                                    {{-- Unidad --}}
                                    <div>
                                        <label class="form-label">Unidad *</label>
                                        <div x-show="recursoEdit.tipo === 'ingrediente'">
                                            <select name="unidad_base" x-model="recursoEdit.unidad" class="form-select">
                                                <option value="kg">Kilogramo (kg)</option>
                                                <option value="g">Gramo (g)</option>
                                                <option value="l">Litro (l)</option>
                                                <option value="ml">Mililitro (ml)</option>
                                                <option value="unidad">Unidad</option>
                                            </select>
                                        </div>
                                        <div x-show="recursoEdit.tipo === 'recurso_fijo'">
                                            <select name="unidad" x-model="recursoEdit.unidad" class="form-select">
                                                <option value="unidad">Unidad</option>
                                                <option value="paquete">Paquete</option>
                                                <option value="rollo">Rollo</option>
                                                <option value="metro">Metro</option>
                                                <option value="pliego">Pliego</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Precio de compra --}}
                                    <div>
                                        <label class="form-label">Precio de compra total *</label>
                                        <p class="text-xs text-gray-500 mb-1">Lo que pagaste por el paquete completo</p>
                                        <div class="money-input-wrapper">
                                            <span class="currency-symbol">$</span>
                                            <input type="text" name="precio_compra"
                                                   :value="recursoEdit.precioCompra ? formatMiles(recursoEdit.precioCompra) : ''"
                                                   @input="recursoEdit.precioCompra = parseMiles($event.target.value)"
                                                   inputmode="numeric" data-money
                                                   class="money-input" placeholder="0" required>
                                        </div>
                                    </div>

                                    {{-- Costo por unidad --}}
                                    <div class="p-4 rounded-xl bg-green-50 border border-green-200">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-semibold text-green-800">Costo por unidad</p>
                                                <p class="text-xs text-green-600">precio ÷ cantidad</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-2xl font-bold text-green-700">
                                                    $<span x-text="(parseFloat(recursoEdit.precioCompra) > 0 && parseFloat(recursoEdit.cantidad_presentacion) > 0) ? (parseFloat(recursoEdit.precioCompra) / parseFloat(recursoEdit.cantidad_presentacion)).toLocaleString('es-CO', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '—'"></span>
                                                </p>
                                                <p class="text-xs text-green-500" x-text="recursoEdit.unidad ? 'por ' + recursoEdit.unidad : ''"></p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Categoría (solo recurso fijo) --}}
                                    <div x-show="recursoEdit.tipo === 'recurso_fijo'">
                                        <label class="form-label">Categoría *</label>
                                        <select name="categoria" x-model="recursoEdit.categoria" class="form-select">
                                            <option value="">Seleccionar...</option>
                                            <option value="Empaques">Empaques</option>
                                            <option value="Decoración">Decoración</option>
                                            <option value="Papelería">Papelería</option>
                                            <option value="Utensilios">Utensilios</option>
                                            <option value="Otros">Otros</option>
                                        </select>
                                    </div>

                                    {{-- Stock --}}
                                    <div>
                                        <label class="form-label">Stock actual</label>
                                        <input type="number" name="stock" x-model="recursoEdit.stock"
                                               step="1" min="0" class="form-input" placeholder="0">
                                    </div>

                                    {{-- Factores de conversión (solo ingredientes) --}}
                                    <div x-show="recursoEdit.tipo === 'ingrediente'" class="pt-3 border-t border-cream-200">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <p class="font-semibold text-pastry-dark text-sm">Factores de Conversión</p>
                                                <p class="text-xs text-gray-500">Ej: 1 kg = 1000 g → factor = 1000</p>
                                            </div>
                                            <button type="button" @click="editFactores.push({ unidad_destino: '', factor: '' })"
                                                    class="text-brand-600 hover:text-brand-700 text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                Agregar
                                            </button>
                                        </div>
                                        <div class="space-y-2">
                                            <template x-for="(factor, index) in editFactores" :key="index">
                                                <div class="flex gap-2 items-center p-3 bg-cream-50 rounded-xl">
                                                    <div class="flex-1">
                                                        <select :name="'factores['+index+'][unidad_destino]'" x-model="factor.unidad_destino" class="form-select text-sm py-2">
                                                            <option value="">Unidad destino</option>
                                                            <option value="kg">Kilogramo (kg)</option>
                                                            <option value="g">Gramo (g)</option>
                                                            <option value="l">Litro (l)</option>
                                                            <option value="ml">Mililitro (ml)</option>
                                                            <option value="unidad">Unidad</option>
                                                            <option value="cucharada">Cucharada</option>
                                                            <option value="cucharadita">Cucharadita</option>
                                                        </select>
                                                    </div>
                                                    <div class="flex-1">
                                                        <input type="number" :name="'factores['+index+'][factor]'" x-model="factor.factor"
                                                               step="0.000001" placeholder="Factor" class="form-input text-sm py-2">
                                                    </div>
                                                    <button type="button" @click="editFactores.splice(index, 1)"
                                                            x-show="editFactores.length > 1"
                                                            class="p-1.5 text-red-500 hover:bg-red-100 rounded-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-cream-200 bg-cream-50/50">
                                    <button type="button" @click="editModal = false" class="btn btn-secondary">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Actualizar Recurso
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- Datalists para autocomplete --}}
        <datalist id="list-marcas">
            @foreach($marcas as $marca)
                <option value="{{ $marca }}">
            @endforeach
        </datalist>
        <datalist id="list-lugares">
            @foreach($lugaresCompra as $lugar)
                <option value="{{ $lugar }}">
            @endforeach
        </datalist>

        {{-- Form oculto para DELETE --}}
        <form id="delete-form" method="POST" style="display:none">
            @csrf
            @method('DELETE')
        </form>

        {{-- Modal confirmar eliminación --}}
        <template x-teleport="body">
            <div x-show="deleteModal" x-cloak class="fixed inset-0 z-[9999] overflow-y-auto" @keydown.escape.window="deleteModal = false">
                <div x-show="deleteModal"
                     x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="deleteModal = false"></div>

                <div class="fixed inset-0 z-10 flex items-center justify-center p-4">
                    <div x-show="deleteModal"
                         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                         class="w-full max-w-sm overflow-hidden" style="background-color:#fdf6ef;background-image:repeating-linear-gradient(-45deg,rgba(160,120,60,0.025) 0px,rgba(160,120,60,0.025) 1px,transparent 1px,transparent 8px);box-shadow:5px 5px 20px rgba(0,0,0,0.25),-2px -2px 8px rgba(0,0,0,0.08);" @click.stop>

                        <div class="px-6 pt-8 pb-6 text-center">
                            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-display font-bold text-pastry-dark mb-1">¿Eliminar recurso?</h3>
                            <p class="text-sm text-gray-500">Estás a punto de eliminar</p>
                            <p class="text-base font-semibold text-pastry-dark mt-1" x-text="'«' + recursoDelete.nombre + '»'"></p>
                            <p class="text-xs text-gray-400 mt-2">Esta acción no se puede deshacer.</p>
                        </div>

                        <div class="flex gap-3 px-6 pb-6">
                            <button type="button" @click="deleteModal = false"
                                    class="flex-1 btn btn-secondary">
                                Cancelar
                            </button>
                            <button type="button" @click="ejecutarEliminar()"
                                    class="flex-1 btn bg-red-600 hover:bg-red-700 text-white border-red-600">
                                Sí, eliminar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
    <script>
        function recursosPage() {
            return {
                openModal: false,
                editModal: false,
                deleteModal: false,
                loading: true,
                searchQuery: '',
                tipoFiltro: localStorage.getItem('recursos_tipo_filtro') || '',
                sortCol: 'nombre',
                sortDir: 'asc',
                currentPage: 1,
                perPage: 20,
                totalVisible: 0,
                get totalPages() { return Math.max(1, Math.ceil(this.totalVisible / this.perPage)); },
                recursoDelete: { tipo: '', id: null, nombre: '' },
                recursoEdit: {
                    tipo: 'ingrediente',
                    id: null,
                    nombre: '',
                    marca: '',
                    lugar_compra: '',
                    precioCompra: 0,
                    cantidad_presentacion: null,
                    unidad: '',
                    categoria: '',
                    stock: null,
                },
                editFactores: [{ unidad_destino: '', factor: '' }],

                _filteredRows() {
                    const query = this.searchQuery.toLowerCase().trim();
                    const tipo = this.tipoFiltro;
                    return Array.from(document.querySelectorAll('.recurso-row')).filter(row => {
                        const matchQuery = query === '' || (row.dataset.search || '').includes(query);
                        const matchTipo  = tipo === '' || row.dataset.tipo === tipo;
                        return matchQuery && matchTipo;
                    });
                },

                _applyView() {
                    const filtered = this._filteredRows();
                    this.totalVisible = filtered.length;
                    const start = (this.currentPage - 1) * this.perPage;
                    const end   = start + this.perPage;
                    document.querySelectorAll('.recurso-row').forEach(r => r.style.display = 'none');
                    filtered.forEach((r, i) => { r.style.display = (i >= start && i < end) ? '' : 'none'; });
                },

                filterRecursos() {
                    localStorage.setItem('recursos_tipo_filtro', this.tipoFiltro);
                    this.currentPage = 1;
                    this._applyView();
                },

                goToPage(page) {
                    this.currentPage = Math.max(1, Math.min(page, this.totalPages));
                    this._applyView();
                },

                confirmarEliminar(tipo, id, nombre) {
                    this.recursoDelete = { tipo, id, nombre };
                    this.deleteModal = true;
                },

                ejecutarEliminar() {
                    const form = document.getElementById('delete-form');
                    form.action = '/recursos/' + this.recursoDelete.tipo + '/' + this.recursoDelete.id;
                    form.submit();
                },

                sortBy(col) {
                    if (this.sortCol === col) {
                        this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
                    } else {
                        this.sortCol = col;
                        this.sortDir = 'asc';
                    }
                    const tbody = document.querySelector('.recurso-row')?.closest('tbody');
                    if (!tbody) return;
                    const numCols = ['cantidad', 'precio', 'costo', 'stock'];
                    const rows = Array.from(tbody.querySelectorAll('.recurso-row'));
                    rows.sort((a, b) => {
                        const av = (a.dataset[col] || '').trim();
                        const bv = (b.dataset[col] || '').trim();
                        let cmp;
                        if (numCols.includes(col)) {
                            cmp = parseFloat(av) - parseFloat(bv);
                        } else {
                            cmp = av.localeCompare(bv, 'es', { sensitivity: 'base' });
                        }
                        return this.sortDir === 'asc' ? cmp : -cmp;
                    });
                    rows.forEach(r => tbody.appendChild(r));
                    this.currentPage = 1;
                    this._applyView();
                },

                editarRecurso(recurso) {
                    const cantidad = recurso.cantidad_presentacion ? parseFloat(recurso.cantidad_presentacion) : null;
                    const precioCompra = recurso.precio_compra ? parseFloat(recurso.precio_compra) : 0;

                    // Actualizar propiedades individualmente para mantener la reactividad de Alpine
                    this.recursoEdit.tipo               = recurso.tipo;
                    this.recursoEdit.id                 = recurso.id;
                    this.recursoEdit.nombre             = recurso.nombre || '';
                    this.recursoEdit.marca              = recurso.marca || '';
                    this.recursoEdit.lugar_compra       = recurso.lugar_compra || '';
                    this.recursoEdit.precioCompra       = precioCompra;
                    this.recursoEdit.cantidad_presentacion = cantidad;
                    this.recursoEdit.unidad             = recurso.unidad || '';
                    this.recursoEdit.categoria          = recurso.categoria || '';
                    this.recursoEdit.stock              = recurso.stock !== null ? parseInt(recurso.stock) : null;

                    const factores = recurso.factoresConversion || [];
                    this.editFactores = factores.length > 0
                        ? factores.map(f => ({ unidad_destino: f.unidad_destino || '', factor: f.factor || '' }))
                        : [{ unidad_destino: '', factor: '' }];

                    this.editModal = true;
                }
            }
        }

    </script>
    @endpush
</x-app-layout>
