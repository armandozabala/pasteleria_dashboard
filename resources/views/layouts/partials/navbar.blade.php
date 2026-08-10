<header class="fixed top-0 right-0 left-0 h-16 bg-cream-100/95 backdrop-blur-xl border-b border-cream-200 z-30 transition-all duration-300"
        :class="{ 'lg:left-64': sidebarOpen, 'lg:left-20': !sidebarOpen }">
    <div class="flex items-center justify-between h-full px-4 lg:px-6">
        {{-- Hamburger (solo mobile) --}}
        <button @click="sidebarOpen = !sidebarOpen"
                class="hidden p-2 rounded-xl text-gray-600 hover:bg-cream-200 hover:text-brand-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <div class="flex-1"></div>
        {{-- Right Side --}}
        <div class="flex items-center gap-4">
            {{-- Notifications --}}
            <button class="relative p-2 text-gray-600 hover:text-brand-600 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </button>
            
            {{-- User Menu --}}
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" 
                        class="flex items-center gap-3 p-1.5 rounded-xl hover:bg-cream-200 transition-colors">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="Avatar" class="w-9 h-9 rounded-full object-cover ring-2 ring-brand-200">
                    @else
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-fuchsia-400 via-pink-400 to-sky-400 flex items-center justify-center text-white font-bold text-sm ring-2 ring-brand-200">
                            {{ strtoupper(substr(auth()->user()->nombre, 0, 1)) }}
                        </div>
                    @endif
                    <div class="hidden md:block text-left">
                        <p class="text-sm font-medium text-pastry-dark">{{ auth()->user()->nombre }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-500 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                
                {{-- Dropdown --}}
                <div x-show="open" 
                     @click.away="open = false"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-48 py-1 z-50"
                     style="background-color: #fdf6ef; background-image: repeating-linear-gradient(-45deg, rgba(160,120,60,0.025) 0px, rgba(160,120,60,0.025) 1px, transparent 1px, transparent 8px); box-shadow: 4px 4px 14px rgba(0,0,0,0.18), -1px -1px 6px rgba(0,0,0,0.06); border: 1px solid rgba(160,120,60,0.15);">

                    <a href="{{ route('perfil') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-pastry-dark hover:bg-cream-200/60 transition-colors">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Mi Perfil
                    </a>

                    <a href="{{ route('empresa') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-pastry-dark hover:bg-cream-200/60 transition-colors">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Mi Empresa
                    </a>

                    <hr class="my-1 border-cream-300">

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50/60 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
