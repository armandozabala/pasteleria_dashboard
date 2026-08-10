@props(['title' => null])

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Pastelería App' }} - Gestión de Pastelería</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="min-h-screen" x-data="{
    sidebarOpen: window.innerWidth >= 1024,
    isMobile: window.innerWidth < 1024,
    moreOpen: false
}" @resize.window="isMobile = window.innerWidth < 1024; if (isMobile) { sidebarOpen = false } else if (!sidebarOpen) { sidebarOpen = true }">
    <div class="flex min-h-screen">
        {{-- Overlay móvil --}}
        <div x-show="sidebarOpen && isMobile"
             x-cloak
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden"></div>

        {{-- Sidebar --}}
        @include('layouts.partials.sidebar')

        {{-- Banner de impersonación --}}
        @if(session('impersonating_user_id'))
        <div class="fixed top-0 left-0 right-0 z-50 bg-amber-500 text-white px-4 py-2 flex items-center justify-between text-sm font-medium shadow-lg">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <span>Estás viendo como: <strong>{{ auth()->user()->empresa_nombre ?? auth()->user()->nombre }}</strong></span>
            </div>
            <form method="POST" action="{{ route('admin.negocios.desimpersonar') }}" class="flex-shrink-0">
                @csrf
                <button type="submit" class="ml-4 px-3 py-1 bg-white/20 hover:bg-white/30 rounded-lg transition-colors text-xs font-semibold">
                    ← Volver a root
                </button>
            </form>
        </div>
        @endif

        {{-- Main Content --}}
        <div class="main-content flex-1 flex flex-col min-w-0 transition-all duration-300"
             :class="{ 'lg:ml-64': sidebarOpen, 'lg:ml-20': !sidebarOpen }">
            {{-- Navbar --}}
            @include('layouts.partials.navbar')

            {{-- Content --}}
            <main class="flex-1 pb-20 lg:pb-0 {{ session('impersonating_user_id') ? 'mt-24' : 'mt-16' }} flex flex-col">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-800 rounded-xl animate-fade-in"
                         x-data="{ show: true }"
                         x-show="show"
                         x-init="setTimeout(() => show = false, 5000)">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-100 border border-red-300 text-red-800 rounded-xl animate-fade-in">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                {{-- Page Content --}}
                <div class="paper-wrapper p-4 lg:p-8 flex-1 overflow-x-hidden" style="min-height: calc(100vh - 4rem);">
                    {{ $slot }}
                </div>
            </main>

            {{-- Bottom Nav (mobile + tablet) --}}
            @include('layouts.partials.bottom-nav')

            {{-- Footer --}}
            <footer class="hidden lg:block py-4 px-6 text-center text-sm text-gray-500 border-t border-cream-200">
                <p>&copy; {{ date('Y') }} Pastelería App. Todos los derechos reservados.</p>
            </footer>
        </div>
    </div>

    {{-- Validación custom: store + intercept --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('validation', { open: false, fields: [],
                show(f) { this.fields = f; this.open = true; },
                close() { this.open = false; this.fields = []; }
            });
        });
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('form:not([data-no-validate])').forEach(f => f.setAttribute('novalidate',''));
            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (form.hasAttribute('data-no-validate')) return;
                const missing = [];
                form.querySelectorAll('[required]').forEach(field => {
                    if (!field.value || !field.value.trim()) {
                        const lbl = form.querySelector('label[for="'+field.id+'"]');
                        const name = lbl ? lbl.textContent.replace('*','').trim() : (field.placeholder || field.name || 'Campo requerido');
                        if (!missing.includes(name)) missing.push(name);
                    }
                });
                if (missing.length > 0) {
                    e.preventDefault(); e.stopImmediatePropagation();
                    Alpine.store('validation').show(missing);
                }
            }, true);
        });
    </script>

    {{-- Modal de validación paper --}}
    <template x-teleport="body">
        <div x-data x-show="$store.validation.open" x-cloak
             class="fixed inset-0 z-[99999] flex items-center justify-center p-4"
             @keydown.escape.window="$store.validation.close()">
            <div class="fixed inset-0 bg-black/40" @click="$store.validation.close()"></div>
            <div class="relative w-full max-w-sm"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 style="background-color:#fdf6ef;background-image:repeating-linear-gradient(-45deg,rgba(160,120,60,0.025) 0px,rgba(160,120,60,0.025) 1px,transparent 1px,transparent 8px);box-shadow:5px 5px 20px rgba(0,0,0,0.25),-2px -2px 8px rgba(0,0,0,0.08);position:relative;">
                {{-- Cinta adhesiva --}}
                <div style="position:absolute;top:-10px;left:50%;transform:translateX(-50%);width:60px;height:20px;background-color:rgba(232,121,160,0.35);"></div>
                <div class="p-6 pt-8">
                    <div class="flex items-start gap-3 mb-4">
                        <div class="w-8 h-8 bg-red-100 flex items-center justify-center flex-shrink-0" style="border-left:3px solid #ef4444;">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-display font-bold text-pastry-dark text-base">Campos requeridos</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Completá los siguientes campos para continuar:</p>
                        </div>
                    </div>
                    <ul class="mb-5 space-y-1.5">
                        <template x-for="field in $store.validation.fields" :key="field">
                            <li class="flex items-center gap-2 text-sm text-pastry-dark">
                                <span class="w-1.5 h-1.5 bg-brand-500 flex-shrink-0"></span>
                                <span x-text="field"></span>
                            </li>
                        </template>
                    </ul>
                    <button @click="$store.validation.close()" class="btn btn-primary w-full">
                        Entendido
                    </button>
                </div>
            </div>
        </div>
    </template>

    <script src="{{ mix('js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>
