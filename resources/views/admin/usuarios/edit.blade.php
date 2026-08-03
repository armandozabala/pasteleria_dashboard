<x-app-layout>
    <x-slot name="title">Editar Usuario</x-slot>
    
    <div class="max-w-2xl mx-auto">
        <div class="page-header text-center">
            <h1 class="page-title">Editar Usuario</h1>
            <p class="page-subtitle">Actualiza la información y permisos del usuario</p>
        </div>
        
        <div class="card">
            <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                
                {{-- Información del usuario --}}
                <div class="flex items-center gap-4 pb-6 border-b border-gray-200">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-fuchsia-400 via-pink-400 to-sky-400 flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                        {{ substr($usuario->nombre, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ $usuario->nombre }}</h3>
                        <p class="text-sm text-gray-500">{{ $usuario->email }}</p>
                        <span class="inline-block mt-1 px-2 py-0.5 text-xs rounded-full {{ $usuario->activo ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $usuario->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                </div>

                {{-- Datos básicos --}}
                <div class="space-y-4">
                    <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                        <svg class="w-4 h-4 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Información Personal
                    </h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" class="form-input" required>
                            @error('nombre')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}" class="form-input" required>
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="rol" class="form-label">Rol</label>
                            <select id="rol" name="rol" class="form-input">
                                <option value="usuario" {{ $usuario->rol === 'usuario' ? 'selected' : '' }}>Usuario</option>
                                <option value="admin" {{ $usuario->rol === 'admin' ? 'selected' : '' }}>Administrador</option>
                            </select>
                            @error('rol')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="form-label">Estado</label>
                            <div class="flex items-center gap-3 mt-2">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="activo" value="1" {{ $usuario->activo ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-fuchsia-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-fuchsia-600"></div>
                                    <span class="ml-3 text-sm font-medium text-gray-700">Usuario activo</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Permisos --}}
                <div class="space-y-4 pt-6 border-t border-gray-200">
                    <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide flex items-center gap-2">
                        <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Permisos del Sistema
                    </h4>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        {{-- Ingredientes --}}
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 hover:border-fuchsia-300 hover:bg-fuchsia-50/50 cursor-pointer transition-all">
                            <input type="checkbox" name="permiso_ingredientes" value="1" {{ $usuario->permiso_ingredientes ? 'checked' : '' }} 
                                class="w-5 h-5 text-fuchsia-600 border-gray-300 rounded focus:ring-fuchsia-500">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Ingredientes</span>
                            </div>
                        </label>

                        {{-- Recetas --}}
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 hover:border-fuchsia-300 hover:bg-fuchsia-50/50 cursor-pointer transition-all">
                            <input type="checkbox" name="permiso_recetas" value="1" {{ $usuario->permiso_recetas ? 'checked' : '' }} 
                                class="w-5 h-5 text-fuchsia-600 border-gray-300 rounded focus:ring-fuchsia-500">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-pink-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Recetas</span>
                            </div>
                        </label>

                        {{-- Presupuestos --}}
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 hover:border-fuchsia-300 hover:bg-fuchsia-50/50 cursor-pointer transition-all">
                            <input type="checkbox" name="permiso_presupuestos" value="1" {{ $usuario->permiso_presupuestos ? 'checked' : '' }} 
                                class="w-5 h-5 text-fuchsia-600 border-gray-300 rounded focus:ring-fuchsia-500">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Presupuestos</span>
                            </div>
                        </label>

                        {{-- Ventas --}}
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 hover:border-fuchsia-300 hover:bg-fuchsia-50/50 cursor-pointer transition-all">
                            <input type="checkbox" name="permiso_ventas" value="1" {{ $usuario->permiso_ventas ? 'checked' : '' }} 
                                class="w-5 h-5 text-fuchsia-600 border-gray-300 rounded focus:ring-fuchsia-500">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Ventas</span>
                            </div>
                        </label>

                        {{-- Reportes --}}
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 hover:border-fuchsia-300 hover:bg-fuchsia-50/50 cursor-pointer transition-all">
                            <input type="checkbox" name="permiso_reportes" value="1" {{ $usuario->permiso_reportes ? 'checked' : '' }} 
                                class="w-5 h-5 text-fuchsia-600 border-gray-300 rounded focus:ring-fuchsia-500">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Reportes</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Botones --}}
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.usuarios') }}" class="btn btn-secondary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Volver
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
