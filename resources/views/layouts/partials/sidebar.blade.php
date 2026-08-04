<aside class="sidebar-aside fixed top-0 left-0 h-full z-40 bg-gradient-to-b from-violet-900 via-fuchsia-900 to-purple-900 shadow-2xl flex flex-col transition-all duration-300"
       :class="{
           'w-64': sidebarOpen,
           'w-20': !sidebarOpen && !isMobile,
           'translate-x-0': sidebarOpen,
           '-translate-x-full': !sidebarOpen && isMobile,
           'w-72': sidebarOpen && isMobile
       }">
    
    {{-- Logo & Toggle --}}
    <div class="h-20 flex items-center justify-between px-4 border-b border-white/10 bg-white/5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
            {{-- Logo de la empresa o icono por defecto --}}
            @if(auth()->user()->empresa_logo)
                <div class="w-12 h-12 rounded-2xl flex-shrink-0 shadow-lg shadow-fuchsia-900/50 ring-2 ring-white/20 overflow-hidden bg-white">
                    <img src="{{ auth()->user()->empresa_logo }}" 
                         alt="{{ auth()->user()->empresa_nombre }}" 
                         class="w-full h-full object-cover">
                </div>
            @else
                <div class="w-12 h-12 bg-gradient-to-br from-fuchsia-400 via-pink-400 to-sky-400 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-fuchsia-900/50 ring-2 ring-white/20">
                    <svg class="w-7 h-7 text-white drop-shadow-md" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M5 14h14l-1.5 8H6.5L5 14z" fill="currentColor" opacity="0.9"/>
                        <path d="M19 11c0-1.5-1-2.5-2-3 0-2.5-2-4-5-4s-5 1.5-5 4c-1 .5-2 1.5-2 3 0 2 1.5 3 3 3h8c1.5 0 3-1 3-3z" fill="currentColor"/>
                        <circle cx="12" cy="6" r="2" fill="#f0abfc"/>
                        <path d="M12 4c0-1 1-2 2-2" stroke="#7dd3fc" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    </svg>
                </div>
            @endif
            <div x-show="sidebarOpen" x-transition.opacity class="min-w-0 flex-1">
                <span class="font-display font-bold text-white text-lg tracking-tight block truncate">
                    {{ auth()->user()->empresa_nombre ?? 'Mi Pastelería' }}
                </span>
                <span class="text-fuchsia-300 text-xs font-medium">Sistema de Gestión</span>
            </div>
        </a>
        
        {{-- Toggle Button --}}
        <button @click="sidebarOpen = !sidebarOpen"
                class="p-2 rounded-xl text-fuchsia-300 hover:bg-white/10 hover:text-white transition-all duration-200"
                :class="sidebarOpen ? '' : 'mx-auto'"
                x-show="sidebarOpen">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
            </svg>
        </button>
    </div>
    
    {{-- Botón expandir cuando está colapsado --}}
    <div x-show="!sidebarOpen" class="px-4 py-3 border-b border-white/10">
        <button @click="sidebarOpen = !sidebarOpen"
                class="w-full p-2 rounded-xl text-fuchsia-300 hover:bg-white/10 hover:text-white transition-all duration-200 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
    
    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto p-3 space-y-1">
        {{-- Sección Principal --}}
        <p class="px-3 pt-2 pb-1 text-xs font-semibold text-fuchsia-400 uppercase tracking-wider" x-show="sidebarOpen" x-transition.opacity>
            Principal
        </p>
        
        <a href="{{ route('dashboard') }}" 
           class="sidebar-link-dark group {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Dashboard">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('dashboard') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Dashboard</span>
        </a>
        
        {{-- Sección Gestión --}}
        <p class="px-3 pt-4 pb-1 text-xs font-semibold text-pink-400 uppercase tracking-wider" x-show="sidebarOpen" x-transition.opacity>
            Gestión
        </p>
        
        @if(auth()->user()->permiso_ingredientes || auth()->user()->isAdmin())
        <a href="{{ route('recursos.index') }}"
           class="sidebar-link-dark group {{ request()->routeIs('recursos.*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Recursos">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('recursos.*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Recursos</span>
        </a>
        @endif
        
        @if(auth()->user()->permiso_recetas || auth()->user()->isAdmin())
        <a href="{{ route('recetas.index') }}"
           class="sidebar-link-dark group {{ request()->routeIs('recetas.*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Recetas">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('recetas.*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Recetas</span>
        </a>
        @endif

        @if(auth()->user()->permiso_recetas || auth()->user()->isAdmin())
        <a href="{{ route('preparaciones.index') }}"
           class="sidebar-link-dark group {{ request()->routeIs('preparaciones.*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Preparaciones">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('preparaciones.*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Preparaciones</span>
        </a>
        @endif

        {{-- Sección Ventas --}}
        <p class="px-3 pt-4 pb-1 text-xs font-semibold text-sky-400 uppercase tracking-wider" x-show="sidebarOpen" x-transition.opacity>
            Ventas
        </p>
        
        @if(auth()->user()->permiso_presupuestos || auth()->user()->isAdmin())
        <a href="{{ route('presupuestos.index') }}" 
           class="sidebar-link-dark group {{ request()->routeIs('presupuestos.*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Presupuestos">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('presupuestos.*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Presupuestos</span>
        </a>
        @endif
        
        @if(auth()->user()->permiso_ventas || auth()->user()->isAdmin())
        <a href="{{ route('ventas.index') }}" 
           class="sidebar-link-dark group {{ request()->routeIs('ventas.*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Ventas">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('ventas.*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Ventas</span>
        </a>
        @endif
        
        {{-- Clientes --}}
        @if(auth()->user()->permiso_presupuestos || auth()->user()->isAdmin())
        <a href="{{ route('clientes.index') }}" 
           class="sidebar-link-dark group {{ request()->routeIs('clientes.*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Clientes">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('clientes.*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Clientes</span>
        </a>
        @endif
        
        @if(auth()->user()->permiso_reportes || auth()->user()->isAdmin())
        <a href="{{ route('reportes.index') }}" 
           class="sidebar-link-dark group {{ request()->routeIs('reportes.*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Reportes">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('reportes.*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Reportes</span>
        </a>
        @endif
        
        {{-- Gastos Fijos --}}
        <a href="{{ route('gastos-fijos.index') }}" 
           class="sidebar-link-dark group {{ request()->routeIs('gastos-fijos.*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Gastos Fijos">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('gastos-fijos.*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Gastos Fijos</span>
        </a>
        
        
        @if(auth()->user()->isRoot())
        {{-- Sección Admin --}}
        <p class="px-3 pt-4 pb-1 text-xs font-semibold text-violet-400 uppercase tracking-wider" x-show="sidebarOpen" x-transition.opacity>
            Admin
        </p>
        <a href="{{ route('admin.usuarios') }}"
           class="sidebar-link-dark group {{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Usuarios">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Usuarios</span>
        </a>
        <a href="{{ route('admin.negocios') }}"
           class="sidebar-link-dark group {{ request()->routeIs('admin.negocios*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Negocios">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('admin.negocios*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Negocios</span>
        </a>
        @endif
    </nav>
</aside>
