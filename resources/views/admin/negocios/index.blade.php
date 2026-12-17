<x-app-layout>
    <x-slot name="title">Negocios</x-slot>

    @php
        $totalNegocios = $negocios->count();
        $totalRecetas = $negocios->sum('recetas_count');
        $estadosIniciales = $negocios->mapWithKeys(fn($n) => [$n->id => (bool) $n->activo]);
    @endphp

    <div x-data="{
        search: '',
        estadoFiltro: 'todos',
        estados: @js($estadosIniciales),
        toggling: {},
        toast: '',
        showEditModal: false,
        showDeleteModal: false,
        editForm: {
            id: null,
            empresa_nombre: '',
            nombre: '',
            email: '',
            empresa_telefono: '',
            empresa_direccion: '',
            activo: true
        },
        deleteTarget: { id: null, label: '' },
        get activosCount() {
            return Object.values(this.estados).filter(Boolean).length;
        },
        get inactivosCount() {
            return Object.values(this.estados).filter(v => !v).length;
        },
        async toggleEstado(id) {
            if (this.toggling[id]) return;
            const prev = !!this.estados[id];
            this.estados[id] = !prev;
            this.toggling[id] = true;
            try {
                const res = await fetch('/admin/negocios/' + id + '/toggle', {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.estados[id] = prev;
                } else {
                    this.estados[id] = !!data.activo;
                    this.toast = data.message;
                    setTimeout(() => { this.toast = ''; }, 3000);
                }
            } catch (e) {
                this.estados[id] = prev;
            } finally {
                this.toggling[id] = false;
            }
        },
        openEdit(n) {
            this.editForm = {
                id: n.id,
                empresa_nombre: n.empresa_nombre || '',
                nombre: n.nombre || '',
                email: n.email || '',
                empresa_telefono: n.empresa_telefono || '',
                empresa_direccion: n.empresa_direccion || '',
                activo: !!this.estados[n.id]
            };
            this.showEditModal = true;
        },
        openDelete(id, label) {
            this.deleteTarget = { id, label };
            this.showDeleteModal = true;
        },
        matches(text, id) {
            const activo = !!this.estados[id];
            const q = this.search.trim().toLowerCase();
            const okText = !q || text.includes(q);
            const okEstado = this.estadoFiltro === 'todos'
                || (this.estadoFiltro === 'activos' && activo)
                || (this.estadoFiltro === 'inactivos' && !activo);
            return okText && okEstado;
        }
    }">
        {{-- Toast dinámico --}}
        <div x-show="toast"
             x-cloak
             x-transition.opacity.duration.200ms
             class="fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl bg-pastry-dark text-white text-sm font-medium shadow-xl flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
            <span x-text="toast"></span>
        </div>
        {{-- Header --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Negocios</h1>
                <p class="page-subtitle">Administra, edita, activa o elimina los negocios registrados en la plataforma</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1.5 bg-brand-100 text-brand-700 rounded-xl text-sm font-semibold">
                    {{ $totalNegocios }} {{ $totalNegocios === 1 ? 'negocio' : 'negocios' }}
                </span>
            </div>
        </div>

        {{-- Resumen KPI --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="stat-card">
                <p class="text-xs font-medium text-gray-500">Total Negocios</p>
                <p class="text-2xl font-bold text-pastry-dark mt-1">{{ $totalNegocios }}</p>
            </div>
            <div class="stat-card">
                <p class="text-xs font-medium text-gray-500">Activos</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1" x-text="activosCount"></p>
            </div>
            <div class="stat-card">
                <p class="text-xs font-medium text-gray-500">Inactivos</p>
                <p class="text-2xl font-bold text-red-500 mt-1" x-text="inactivosCount"></p>
            </div>
            <div class="stat-card">
                <p class="text-xs font-medium text-gray-500">Recetas Totales</p>
                <p class="text-2xl font-bold text-brand-600 mt-1">{{ $totalRecetas }}</p>
            </div>
        </div>

        {{-- Buscador y filtros --}}
        @if($negocios->isNotEmpty())
            <div class="card card-body mb-6 !p-4">
                <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               x-model="search"
                               placeholder="Buscar por negocio, propietario o correo..."
                               class="form-input pl-10 w-full">
                    </div>
                    <div class="flex items-center gap-1.5 bg-cream-100 p-1 rounded-xl border border-cream-200">
                        <button type="button" @click="estadoFiltro = 'todos'"
                                :class="estadoFiltro === 'todos' ? 'bg-white text-pastry-dark shadow-sm' : 'text-gray-500 hover:text-pastry-dark'"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                            Todos
                        </button>
                        <button type="button" @click="estadoFiltro = 'activos'"
                                :class="estadoFiltro === 'activos' ? 'bg-white text-emerald-700 shadow-sm' : 'text-gray-500 hover:text-pastry-dark'"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                            Activos
                        </button>
                        <button type="button" @click="estadoFiltro = 'inactivos'"
                                :class="estadoFiltro === 'inactivos' ? 'bg-white text-red-600 shadow-sm' : 'text-gray-500 hover:text-pastry-dark'"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                            Inactivos
                        </button>
                    </div>
                </div>
            </div>
        @endif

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
                    @php
                        $searchBlob = strtolower(trim(($negocio->empresa_nombre ?? '') . ' ' . $negocio->nombre . ' ' . $negocio->email . ' ' . ($negocio->empresa_telefono ?? '')));
                        $negocioPayload = [
                            'id' => $negocio->id,
                            'empresa_nombre' => $negocio->empresa_nombre,
                            'nombre' => $negocio->nombre,
                            'email' => $negocio->email,
                            'empresa_telefono' => $negocio->empresa_telefono,
                            'empresa_direccion' => $negocio->empresa_direccion,
                            'activo' => (bool) $negocio->activo,
                        ];
                    @endphp
                    <div x-show="matches(@js($searchBlob), {{ $negocio->id }})"
                         :class="!estados[{{ $negocio->id }}] ? 'opacity-75' : ''"
                         class="card overflow-hidden transition-all duration-200">
                        <div class="p-5 flex flex-col lg:flex-row lg:items-center gap-5">

                            {{-- Logo + info negocio --}}
                            <div class="flex items-start sm:items-center gap-4 flex-1 min-w-0">
                                @if($negocio->empresa_logo)
                                    <img src="{{ $negocio->empresa_logo }}"
                                         alt="{{ $negocio->empresa_nombre }}"
                                         class="w-14 h-14 rounded-2xl object-cover ring-2 ring-cream-200 flex-shrink-0">
                                @else
                                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-500 via-fuchsia-500 to-pink-400 flex items-center justify-center flex-shrink-0 shadow-sm">
                                        <span class="text-white font-bold text-lg">
                                            {{ strtoupper(substr($negocio->empresa_nombre ?: $negocio->nombre, 0, 2)) }}
                                        </span>
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-bold text-pastry-dark text-base truncate">
                                            {{ $negocio->empresa_nombre ?: '(Sin nombre de negocio)' }}
                                        </p>
                                        <span x-show="estados[{{ $negocio->id }}]" class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Activo
                                        </span>
                                        <span x-show="!estados[{{ $negocio->id }}]" x-cloak class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-red-100 text-red-600 rounded-full text-xs font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Inactivo
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 truncate mt-0.5">{{ $negocio->nombre }} · {{ $negocio->email }}</p>
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1 text-xs text-gray-400">
                                        @if($negocio->empresa_telefono)
                                            <span>📞 {{ $negocio->empresa_telefono }}</span>
                                        @endif
                                        @if($negocio->empresa_direccion)
                                            <span class="truncate max-w-xs">📍 {{ $negocio->empresa_direccion }}</span>
                                        @endif
                                        <span>
                                            @if($negocio->ultimo_acceso)
                                                Último acceso: {{ $negocio->ultimo_acceso->diffForHumans() }}
                                            @else
                                                Sin accesos registrados
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Stats --}}
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <div class="px-3.5 py-2 rounded-xl bg-brand-50/70 text-center min-w-[72px]">
                                    <p class="text-lg font-bold text-brand-700 leading-tight">{{ $negocio->recetas_count }}</p>
                                    <p class="text-[11px] text-gray-500">Recetas</p>
                                </div>
                                <div class="px-3.5 py-2 rounded-xl bg-emerald-50/70 text-center min-w-[72px]">
                                    <p class="text-lg font-bold text-emerald-600 leading-tight">{{ $negocio->ventas_count }}</p>
                                    <p class="text-[11px] text-gray-500">Ventas</p>
                                </div>
                                <div class="px-3.5 py-2 rounded-xl bg-sky-50/70 text-center min-w-[72px]">
                                    <p class="text-lg font-bold text-sky-600 leading-tight">{{ $negocio->clientes_count }}</p>
                                    <p class="text-[11px] text-gray-500">Clientes</p>
                                </div>
                            </div>

                            {{-- Acciones Root --}}
                            <div class="flex flex-wrap items-center gap-2 flex-shrink-0 border-t lg:border-t-0 pt-3 lg:pt-0 border-cream-200">
                                <form method="POST" action="{{ route('admin.negocios.impersonar', $negocio) }}">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-secondary text-xs !px-3 !py-2 flex items-center gap-1.5 whitespace-nowrap"
                                            title="Entrar a la cuenta de este negocio">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Entrar
                                    </button>
                                </form>

                                <button type="button"
                                        @click='openEdit(@json($negocioPayload))'
                                        class="btn btn-primary text-xs !px-3 !py-2 flex items-center gap-1.5 whitespace-nowrap"
                                        title="Editar datos del negocio">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Editar
                                </button>

                                <button type="button"
                                        role="switch"
                                        :aria-checked="estados[{{ $negocio->id }}] ? 'true' : 'false'"
                                        @click="toggleEstado({{ $negocio->id }})"
                                        :disabled="toggling[{{ $negocio->id }}]"
                                        :title="estados[{{ $negocio->id }}] ? 'Desactivar negocio' : 'Activar negocio'"
                                        class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-xl border border-cream-200 bg-white/90 hover:bg-cream-50 transition-all cursor-pointer select-none">
                                    <span class="relative inline-flex items-center rounded-full flex-shrink-0"
                                          style="width: 40px; height: 22px; transition: background-color 0.25s ease;"
                                          :style="{ backgroundColor: estados[{{ $negocio->id }}] ? '#10b981' : '#d1d5db' }">
                                        <span class="inline-block rounded-full bg-white shadow-md"
                                              style="width: 18px; height: 18px; transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);"
                                              :style="{ transform: estados[{{ $negocio->id }}] ? 'translateX(20px)' : 'translateX(2px)' }"></span>
                                    </span>
                                    <span class="text-xs font-semibold min-w-[46px] text-left transition-colors duration-200"
                                          :class="estados[{{ $negocio->id }}] ? 'text-emerald-700' : 'text-gray-500'"
                                          x-text="estados[{{ $negocio->id }}] ? 'Activo' : 'Inactivo'"></span>
                                </button>

                                <button type="button"
                                        @click='openDelete({{ $negocio->id }}, @json($negocio->empresa_nombre ?: $negocio->nombre))'
                                        class="btn btn-danger text-xs !px-3 !py-2 flex items-center gap-1.5 whitespace-nowrap"
                                        title="Eliminar negocio">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Eliminar
                                </button>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Modal Editar Negocio --}}
        <div x-show="showEditModal"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
             @keydown.escape.window="showEditModal = false">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-cream-200 overflow-hidden" @click.away="showEditModal = false">
                <div class="px-6 py-4 bg-cream-50 border-b border-cream-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-pastry-dark">Editar Negocio</h3>
                    <button type="button" @click="showEditModal = false" class="p-1 text-gray-400 hover:text-gray-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" :action="'/admin/negocios/' + editForm.id" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="form-label">Nombre del Negocio</label>
                        <input type="text" name="empresa_nombre" x-model="editForm.empresa_nombre" class="form-input" placeholder="Ej: Pastelería Dulce Hogar">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Propietario *</label>
                            <input type="text" name="nombre" x-model="editForm.nombre" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Correo electrónico *</label>
                            <input type="email" name="email" x-model="editForm.email" required class="form-input">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="empresa_telefono" x-model="editForm.empresa_telefono" class="form-input" placeholder="Ej: +57 300 000 0000">
                        </div>
                        <div>
                            <label class="form-label">Dirección</label>
                            <input type="text" name="empresa_direccion" x-model="editForm.empresa_direccion" class="form-input" placeholder="Dirección del local">
                        </div>
                    </div>

                    <label class="flex items-center gap-2.5 pt-1 cursor-pointer">
                        <input type="checkbox" name="activo" value="1" x-model="editForm.activo" class="rounded text-brand-600 focus:ring-brand-500">
                        <span class="text-sm font-medium text-gray-700">Negocio activo (puede iniciar sesión)</span>
                    </label>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-cream-200">
                        <button type="button" @click="showEditModal = false" class="btn btn-secondary">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Confirmar Eliminación --}}
        <div x-show="showDeleteModal"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
             @keydown.escape.window="showDeleteModal = false">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-cream-200 overflow-hidden" @click.away="showDeleteModal = false">
                <div class="p-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-pastry-dark mb-1">¿Eliminar negocio?</h3>
                    <p class="text-sm text-gray-500">
                        Vas a eliminar <strong class="text-gray-800" x-text="deleteTarget.label"></strong>. El usuario ya no podrá acceder a la plataforma.
                    </p>
                </div>
                <form method="POST" :action="'/admin/negocios/' + deleteTarget.id" class="px-6 py-4 bg-cream-50 border-t border-cream-200 flex items-center justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="showDeleteModal = false" class="btn btn-secondary">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Sí, eliminar</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
