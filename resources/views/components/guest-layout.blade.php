@props(['title' => null])

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Pastelería App' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
</head>
<body class="min-h-screen" style="background-color: #f9e8ef; background-image: repeating-linear-gradient(-45deg, rgba(200,100,140,0.04) 0px, rgba(200,100,140,0.04) 1px, transparent 1px, transparent 10px);">
    <div class="min-h-screen flex flex-col items-center justify-center p-4">
        {{-- Logo --}}
        <div class="mb-8 text-center">
            <div class="w-20 h-20 mx-auto flex items-center justify-center mb-4" style="background-color: #e879a0; box-shadow: 3px 3px 0 rgba(0,0,0,0.22);">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-display font-bold text-pastry-dark">Pastelería App</h1>
            <p class="mt-1" style="color: #b06080;">Sistema de Gestión de Pastelería</p>
        </div>

        {{-- Content Card --}}
        <div class="w-full max-w-md">
            <div class="p-8" style="position: relative; background-color: #fce8f3; background-image: repeating-linear-gradient(-45deg, rgba(200,100,150,0.03) 0px, rgba(200,100,150,0.03) 1px, transparent 1px, transparent 8px); box-shadow: 4px 4px 14px rgba(0,0,0,0.18), -2px -2px 8px rgba(0,0,0,0.06), inset 0 0 0 1px rgba(200,120,150,0.18);">
                {{-- Tape strip at top --}}
                <div style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); width: 64px; height: 22px; background-color: rgba(232,121,160,0.35); border-bottom: 1px solid rgba(232,121,160,0.25);"></div>
                {{ $slot }}
            </div>
        </div>

        {{-- Footer --}}
        <p class="mt-8 text-sm" style="color: #b06080;">
            &copy; {{ date('Y') }} Pastelería App. Todos los derechos reservados.
        </p>
    </div>
    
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
</body>
</html>
