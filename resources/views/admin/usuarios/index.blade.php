<x-app-layout>
    <x-slot name="title">Administrar Usuarios</x-slot>
    
    <div class="page-header">
        <h1 class="page-title flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-9 h-9 flex-shrink-0" style="background-color: #6366f1;">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </span>
            Administrar Usuarios
        </h1>
        <p class="page-subtitle">Gestiona los usuarios del sistema</p>
    </div>
    
    <div class="card" x-data="{ 
        showDeleteModal: false, 
        userToDelete: null,
        userName: '',
        openDeleteModal(id, name) {
            this.userToDelete = id;
            this.userName = name;
            this.showDeleteModal = true;
        },
        closeDeleteModal() {
            this.showDeleteModal = false;
            this.userToDelete = null;
            this.userName = '';
        }
    }">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Último acceso</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $usuario)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-brand-600 flex items-center justify-center text-white font-medium text-sm">
                                        {{ substr($usuario->nombre, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-pastry-dark">{{ $usuario->nombre }}</p>
                                        @if($usuario->empresa_nombre)
                                            <p class="text-xs text-gray-500">{{ $usuario->empresa_nombre }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $usuario->email }}</td>
                            <td>
                                <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium border-l-2 {{ $usuario->rol === 'root' ? 'border-red-500 bg-red-50 text-red-700' : ($usuario->rol === 'admin' ? 'border-sky-500 bg-sky-50 text-sky-700' : 'border-green-500 bg-green-50 text-green-700') }}">
                                    {{ ucfirst($usuario->rol) }}
                                </span>
                            </td>
                            <td>
                                @if($usuario->rol !== 'root')
                                    <form action="{{ route('admin.usuarios.toggle', $usuario) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-2 py-0.5 text-xs font-medium border-l-2 transition-colors cursor-pointer {{ $usuario->activo ? 'border-green-500 bg-green-50 text-green-700 hover:bg-green-100' : 'border-gray-400 bg-gray-50 text-gray-600 hover:bg-gray-100' }}"
                                                title="Clic para {{ $usuario->activo ? 'desactivar' : 'activar' }} usuario">
                                            {{ $usuario->activo ? 'Activo' : 'Inactivo' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium border-l-2 border-amber-500 bg-amber-50 text-amber-700">Siempre Activo</span>
                                @endif
                            </td>
                            <td>{{ $usuario->ultimo_acceso ? $usuario->ultimo_acceso->diffForHumans() : 'Nunca' }}</td>
                            <td class="!text-center">
                                @if($usuario->rol !== 'root')
                                    <div class="inline-flex items-center justify-center gap-1">
                                        {{-- Botón Editar --}}
                                        <a href="{{ route('admin.usuarios.edit', $usuario) }}" 
                                           class="tooltip inline-flex items-center justify-center w-9 h-9 text-fuchsia-600 bg-fuchsia-50 hover:bg-fuchsia-100 hover:text-fuchsia-700 transition-colors duration-150"
                                           data-tooltip="Editar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        {{-- Botón Eliminar --}}
                                        <button type="button"
                                                @click="openDeleteModal({{ $usuario->id }}, '{{ $usuario->nombre }}')"
                                                class="tooltip inline-flex items-center justify-center w-9 h-9 text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 transition-colors duration-150"
                                                data-tooltip="Eliminar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                @else
                                    <span class="tooltip inline-flex items-center justify-center w-9 h-9 text-gray-400 bg-gray-100 cursor-not-allowed"
                                          data-tooltip="Protegido">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($usuarios->hasPages())
            <div class="px-6 py-4 border-t border-cream-200">
                {{ $usuarios->links() }}
            </div>
        @endif

        {{-- Modal de confirmación de eliminación --}}
        <template x-teleport="body">
            <div x-show="showDeleteModal" 
                 x-cloak
                 class="fixed inset-0 z-[9999] overflow-y-auto"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">
                
                {{-- Overlay --}}
                <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="closeDeleteModal()"></div>
                
                {{-- Modal --}}
                <div class="flex min-h-full items-center justify-center p-4">
                    <div x-show="showDeleteModal"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                         class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden"
                         @click.away="closeDeleteModal()">
                        
                        {{-- Header con ícono --}}
                        <div class="bg-gradient-to-r from-red-500 to-pink-500 px-6 py-8 text-center">
                            <div class="mx-auto w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white">¿Eliminar Usuario?</h3>
                        </div>
                        
                        {{-- Contenido --}}
                        <div class="px-6 py-6 text-center">
                            <p class="text-gray-600 mb-2">Estás a punto de eliminar al usuario:</p>
                            <p class="text-lg font-semibold text-gray-800 mb-4" x-text="userName"></p>
                            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
                                <p class="text-sm text-red-700">
                                    <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    Esta acción no se puede deshacer. Todos los datos del usuario serán eliminados permanentemente.
                                </p>
                            </div>
                        </div>
                        
                        {{-- Botones --}}
                        <div class="px-6 pb-6 flex gap-3">
                            <button type="button" 
                                    @click="closeDeleteModal()"
                                    class="flex-1 px-4 py-3 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium transition-colors">
                                Cancelar
                            </button>
                            <form :action="'/admin/usuarios/' + userToDelete" method="POST" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-full px-4 py-3 text-white bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 rounded-xl font-medium transition-all shadow-lg shadow-red-200 hover:shadow-red-300">
                                    Sí, Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>
