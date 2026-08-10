<x-app-layout>
    <x-slot name="title">Preparaciones</x-slot>

    <div x-data="{
        busqueda: '',
        currentPage: 1,
        perPage: 12,
        preparaciones: {{ Js::from($preparaciones->map(fn($p) => [
            'id'               => $p->id,
            'nombre'           => $p->nombre,
            'descripcion'      => $p->descripcion ?? '',
            'costo_total'      => $p->costo_total,
            'costo_por_unidad' => $p->costo_por_unidad,
            'rendimiento_cantidad' => (float) $p->rendimiento_cantidad,
            'rendimiento_unidad'   => $p->rendimiento_unidad,
            'recetas_count'    => $p->recetas_count,
            'edit_url'         => route('preparaciones.edit', $p->id),
            'show_url'         => route('preparaciones.show', $p->id),
            'delete_url'       => '/preparaciones/' . $p->id,
        ])) }},
        showDeleteModal: false,
        prepToDelete: null,
        get filtradas() {
            const q = this.busqueda.toLowerCase().trim();
            return q ? this.preparaciones.filter(p => p.nombre.toLowerCase().includes(q) || p.descripcion.toLowerCase().includes(q)) : this.preparaciones;
        },
        get totalPages() { return Math.max(1, Math.ceil(this.filtradas.length / this.perPage)); },
        get paginadas() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filtradas.slice(start, start + this.perPage);
        },
        openDeleteModal(prep) { this.prepToDelete = prep; this.showDeleteModal = true; },
        closeDeleteModal() { this.showDeleteModal = false; this.prepToDelete = null; }
    }">

    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-9 h-9 flex-shrink-0" style="background-color: #f59e0b;">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </span>
                Preparaciones
            </h1>
            <p class="page-subtitle">Bases, cremas y rellenos con costo por lote</p>
        </div>
        <a href="{{ route('preparaciones.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva Preparación
        </a>
    </div>

    @if($preparaciones->isEmpty())
        <div class="card card-body text-center py-16">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
            <p class="text-gray-500 mb-4">No tenés preparaciones todavía</p>
            <a href="{{ route('preparaciones.create') }}" class="btn btn-primary inline-flex">
                Crear primera preparación
            </a>
        </div>
    @else

        {{-- Buscador --}}
        <div class="relative mb-6 max-w-md">
            <svg class="absolute left-2 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" x-model="busqueda" @input="currentPage = 1"
                   placeholder="Buscar preparaciones..."
                   class="form-input pl-10 pr-8 text-sm">
            <div x-show="busqueda" class="absolute right-2 top-1/2 -translate-y-1/2">
                <button @click="busqueda = ''; currentPage = 1" class="p-1 text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Grid de cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
            <template x-for="prep in paginadas" :key="prep.id">
                <div class="card postit-card flex flex-col">
                    {{-- Cinta adhesiva --}}
                    <div style="position:absolute;top:-10px;left:50%;transform:translateX(-50%);width:56px;height:20px;background-color:rgba(251,191,36,0.45);"></div>
                    {{-- Franja color --}}
                    <div class="h-px" style="background:linear-gradient(90deg,#f59e0b,#f97316);"></div>

                    <div class="card-body flex flex-col flex-1 gap-4 p-5">
                        {{-- Nombre --}}
                        <div>
                            <a :href="prep.show_url"
                               class="font-display font-bold text-pastry-dark hover:text-brand-600 line-clamp-2 leading-tight"
                               style="font-size:1.35rem;"
                               x-text="prep.nombre"></a>
                            <p class="text-gray-400 mt-1 line-clamp-2 text-sm" x-show="prep.descripcion" x-text="prep.descripcion"></p>
                        </div>

                        {{-- Datos --}}
                        <div class="space-y-2.5 flex-1">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 text-sm">Rendimiento</span>
                                <span class="font-semibold text-pastry-dark tabular-nums text-sm" x-text="prep.rendimiento_cantidad + ' ' + prep.rendimiento_unidad"></span>
                            </div>
                            <div class="flex justify-between items-center border-t border-cream-200 pt-2.5">
                                <span class="text-gray-500 text-sm">Costo lote</span>
                                <span class="font-bold text-amber-700 tabular-nums text-base" x-text="'$' + parseFloat(prep.costo_total).toLocaleString('es-CO', {minimumFractionDigits:2})"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500 text-sm">Por unidad</span>
                                <span class="text-gray-500 tabular-nums text-sm" x-text="'$' + parseFloat(prep.costo_por_unidad).toLocaleString('es-CO', {minimumFractionDigits:2}) + '/' + prep.rendimiento_unidad"></span>
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="flex items-center justify-between pt-3 border-t border-cream-200">
                            <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium border-l-2 border-fuchsia-400 bg-fuchsia-50 text-fuchsia-700"
                                  x-text="prep.recetas_count + ' receta' + (prep.recetas_count != 1 ? 's' : '')"></span>
                            <div class="flex items-center gap-1">
                                <a :href="prep.edit_url" class="tooltip inline-flex items-center justify-center w-8 h-8 text-fuchsia-600 bg-fuchsia-50 hover:bg-fuchsia-100 transition-colors" data-tooltip="Editar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <button type="button" @click="openDeleteModal(prep)"
                                        class="tooltip inline-flex items-center justify-center w-8 h-8 text-red-500 bg-red-50 hover:bg-red-100 transition-colors" data-tooltip="Eliminar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Empty search state --}}
            <div class="col-span-full" x-show="filtradas.length === 0 && busqueda">
                <div class="card px-6 py-12 flex flex-col items-center text-center gap-3">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <p class="text-gray-500 text-sm">Sin resultados para "<span x-text="busqueda"></span>"</p>
                    <button @click="busqueda = ''" class="text-sm text-brand-600 hover:text-brand-700 font-medium">Limpiar búsqueda</button>
                </div>
            </div>
        </div>

        {{-- Paginación --}}
        <div x-show="totalPages > 1" class="flex items-center justify-between px-2 py-3">
            <span class="text-sm text-gray-500"
                  x-text="'Mostrando ' + (Math.min((currentPage-1)*perPage+1, filtradas.length)) + '–' + Math.min(currentPage*perPage, filtradas.length) + ' de ' + filtradas.length"></span>
            <div class="flex items-center gap-2">
                <button @click="currentPage = Math.max(1, currentPage-1)" :disabled="currentPage === 1"
                        class="btn btn-secondary btn-sm" :class="currentPage === 1 ? 'opacity-40 cursor-not-allowed' : ''">←</button>
                <span class="text-sm text-gray-600 px-1" x-text="currentPage + ' / ' + totalPages"></span>
                <button @click="currentPage = Math.min(totalPages, currentPage+1)" :disabled="currentPage >= totalPages"
                        class="btn btn-secondary btn-sm" :class="currentPage >= totalPages ? 'opacity-40 cursor-not-allowed' : ''">→</button>
            </div>
        </div>

    @endif

    {{-- Modal eliminación --}}
    <template x-teleport="body">
        <div x-show="showDeleteModal" x-cloak
             class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
             @keydown.escape.window="closeDeleteModal()">
            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="closeDeleteModal()"></div>
            <div class="relative w-full max-w-sm"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 style="background-color:#fdf6ef;background-image:repeating-linear-gradient(-45deg,rgba(160,120,60,0.025) 0px,rgba(160,120,60,0.025) 1px,transparent 1px,transparent 8px);box-shadow:5px 5px 20px rgba(0,0,0,0.25);">
                <div style="position:absolute;top:-10px;left:50%;transform:translateX(-50%);width:60px;height:20px;background-color:rgba(232,121,160,0.35);"></div>
                <div class="p-6 pt-8 text-center">
                    <div class="w-12 h-12 mx-auto mb-3 bg-red-100 flex items-center justify-center" style="border-left:3px solid #ef4444;">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-pastry-dark text-lg mb-1">¿Eliminar preparación?</h3>
                    <p class="text-sm text-gray-500 mb-1">Estás a punto de eliminar:</p>
                    <p class="font-semibold text-pastry-dark" x-text="prepToDelete?.nombre"></p>
                    <p class="text-xs text-gray-400 mt-2 mb-5">Esta acción no se puede deshacer.</p>
                    <div class="flex gap-3">
                        <button type="button" @click="closeDeleteModal()" class="btn btn-secondary flex-1">Cancelar</button>
                        <form :action="'/preparaciones/' + prepToDelete?.id" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-full">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </template>

    </div>
</x-app-layout>
