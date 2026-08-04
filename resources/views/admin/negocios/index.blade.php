<x-app-layout>
    <x-slot name="title">Negocios</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Negocios</h1>
            <p class="page-subtitle">Todos los negocios registrados en la plataforma</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1.5 bg-brand-100 text-brand-700 rounded-xl text-sm font-semibold">
                {{ $negocios->count() }} {{ $negocios->count() === 1 ? 'negocio' : 'negocios' }}
            </span>
        </div>
    </div>

    @if($negocios->isEmpty())
        <div class="card card-body text-center py-16">
            <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <p class="text-gray-500">No hay negocios registrados aún.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($negocios as $negocio)
                <div class="card overflow-hidden">
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center gap-4">

                        {{-- Logo + info negocio --}}
                        <div class="flex items-center gap-4 flex-1 min-w-0">
                            @if($negocio->empresa_logo)
                                <img src="{{ $negocio->empresa_logo }}"
                                     alt="{{ $negocio->empresa_nombre }}"
                                     class="w-14 h-14 rounded-2xl object-cover ring-2 ring-cream-200 flex-shrink-0">
                            @else
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-fuchsia-400 via-pink-400 to-sky-400 flex items-center justify-center flex-shrink-0 ring-2 ring-cream-200">
                                    <span class="text-white font-bold text-lg">
                                        {{ strtoupper(substr($negocio->empresa_nombre ?? $negocio->nombre, 0, 2)) }}
                                    </span>
                                </div>
                            @endif

                            <div class="min-w-0">
                                <p class="font-bold text-pastry-dark text-base truncate">
                                    {{ $negocio->empresa_nombre ?? '(Sin nombre de negocio)' }}
                                </p>
                                <p class="text-sm text-gray-500 truncate">{{ $negocio->nombre }} · {{ $negocio->email }}</p>
                                @if($negocio->empresa_telefono)
                                    <p class="text-xs text-gray-400">{{ $negocio->empresa_telefono }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Stats --}}
                        <div class="flex items-center gap-4 flex-shrink-0">
                            <div class="text-center">
                                <p class="text-xl font-bold text-brand-600">{{ $negocio->recetas_count }}</p>
                                <p class="text-xs text-gray-400">Recetas</p>
                            </div>
                            <div class="text-center">
                                <p class="text-xl font-bold text-emerald-600">{{ $negocio->ventas_count }}</p>
                                <p class="text-xs text-gray-400">Ventas</p>
                            </div>
                            <div class="text-center">
                                <p class="text-xl font-bold text-sky-600">{{ $negocio->clientes_count }}</p>
                                <p class="text-xs text-gray-400">Clientes</p>
                            </div>
                        </div>

                        {{-- Estado + acceso + acción --}}
                        <div class="flex flex-col sm:items-end gap-2 flex-shrink-0">
                            <div class="flex items-center gap-2">
                                @if($negocio->activo)
                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">Activo</span>
                                @else
                                    <span class="px-2.5 py-1 bg-red-100 text-red-600 rounded-full text-xs font-semibold">Inactivo</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400">
                                @if($negocio->ultimo_acceso)
                                    Último acceso: {{ $negocio->ultimo_acceso->diffForHumans() }}
                                @else
                                    Sin accesos registrados
                                @endif
                            </p>
                            <form method="POST" action="{{ route('admin.negocios.impersonar', $negocio) }}">
                                @csrf
                                <button type="submit"
                                        class="btn btn-secondary text-sm flex items-center gap-2 whitespace-nowrap">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Entrar como
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
