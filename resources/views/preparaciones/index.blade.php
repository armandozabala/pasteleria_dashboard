<x-app-layout>
    <x-slot name="title">Preparaciones</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Preparaciones</h1>
            <p class="page-subtitle mt-2">Recetas base con costo por lote (cremas, rellenos, bases)</p>
        </div>
        <a href="{{ route('preparaciones.create') }}" class="btn btn-primary mt-4 md:mt-0">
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
                                        <form action="{{ route('preparaciones.destroy', $prep) }}" method="POST"
                                              onsubmit="return confirm('¿Eliminar esta preparación?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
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
</x-app-layout>
