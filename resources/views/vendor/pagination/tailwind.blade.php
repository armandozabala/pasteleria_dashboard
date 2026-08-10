@if ($paginator->hasPages())
<div class="flex items-center justify-between px-4 py-3">
    {{-- Conteo --}}
    <span class="text-sm text-gray-500">
        Mostrando
        <span class="font-medium text-pastry-dark">{{ $paginator->firstItem() }}</span>–<span class="font-medium text-pastry-dark">{{ $paginator->lastItem() }}</span>
        de
        <span class="font-medium text-pastry-dark">{{ $paginator->total() }}</span>
    </span>

    {{-- Controles --}}
    <div class="flex items-center gap-2">
        {{-- Anterior --}}
        @if ($paginator->onFirstPage())
            <span class="btn btn-secondary btn-sm opacity-40 cursor-not-allowed">←</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-secondary btn-sm">←</a>
        @endif

        {{-- Página actual / total --}}
        <span class="text-sm text-gray-600 px-1">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

        {{-- Siguiente --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-secondary btn-sm">→</a>
        @else
            <span class="btn btn-secondary btn-sm opacity-40 cursor-not-allowed">→</span>
        @endif
    </div>
</div>
@endif
