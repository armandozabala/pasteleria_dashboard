<x-app-layout>
    <x-slot name="title">Preparaciones</x-slot>

    <div x-data="{
        showDeleteModal: false,
        prepToDelete: null,
        openDeleteModal(prep) {
            this.prepToDelete = prep;
            this.showDeleteModal = true;
        },
        closeDeleteModal() {
            this.showDeleteModal = false;
            this.prepToDelete = null;
        }
    }">

    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title">Preparaciones</h1>
            <p class="page-subtitle">Recetas base con costo por lote (cremas, rellenos, bases)</p>
        </div>
        <a href="{{ route('preparaciones.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva Preparación
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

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
        <div class="card">
            <div class="card-body p-0">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Rendimiento</th>
                            <th class="text-right">Costo del lote</th>
                            <th class="text-right">Costo por unidad</th>
                            <th>En recetas</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($preparaciones as $prep)
                            <tr>
                                <td>
                                    <a href="{{ route('preparaciones.show', $prep) }}" class="font-medium text-pastry-dark hover:text-brand-600">
                                        {{ $prep->nombre }}
                                    </a>
                                    @if($prep->descripcion)
                                        <p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ $prep->descripcion }}</p>
                                    @endif
                                </td>
                                <td>{{ (float) $prep->rendimiento_cantidad }} {{ $prep->rendimiento_unidad }}</td>
                                <td class="text-right font-mono font-semibold text-amber-700">${{ number_format($prep->costo_total, 2) }}</td>
                                <td class="text-right font-mono text-sm text-gray-600">${{ number_format($prep->costo_por_unidad, 2) }}/{{ $prep->rendimiento_unidad }}</td>
                                <td>
                                    <span class="px-2 py-1 bg-fuchsia-100 text-fuchsia-700 text-xs rounded-full font-medium">
                                        {{ $prep->recetas_count }} receta{{ $prep->recetas_count != 1 ? 's' : '' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('preparaciones.edit', $prep) }}" class="btn btn-secondary btn-sm">Editar</a>
                                        <button type="button"
                                                @click="openDeleteModal({ id: {{ $prep->id }}, nombre: {{ Js::from($prep->nombre) }} })"
                                                class="btn btn-danger btn-sm">
                                            Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">{{ $preparaciones->links() }}</div>
    @endif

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
                            <h3 class="text-xl font-bold text-gray-900 mb-2">¿Eliminar preparación?</h3>
                            <p class="text-gray-600 mb-2">Estás a punto de eliminar:</p>
                            <p class="font-semibold text-pastry-dark text-lg" x-text="prepToDelete?.nombre"></p>
                            <p class="text-sm text-gray-500 mt-3">Esta acción no se puede deshacer.</p>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 flex gap-3">
                            <button type="button" @click="closeDeleteModal()" class="btn btn-secondary flex-1">
                                Cancelar
                            </button>
                            <form :action="'/preparaciones/' + prepToDelete?.id" method="POST" class="flex-1">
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
