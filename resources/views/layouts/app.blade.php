<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Pastelería App' }} - Gestión de Pastelería</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Quicksand:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/flatpickr/flatpickr.min.css') }}">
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

        {{-- Main Content --}}
        <div class="main-content flex-1 flex flex-col min-w-0 transition-all duration-300"
             :class="{ 'lg:ml-64': sidebarOpen, 'lg:ml-20': !sidebarOpen }">
            {{-- Navbar --}}
            @include('layouts.partials.navbar')

            {{-- Content --}}
            <main class="flex-1 p-4 lg:p-8 mt-16 pb-20 lg:pb-8">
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
                <div class="paper-wrapper p-4 lg:p-8 min-h-full overflow-x-hidden">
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
    
    <script src="{{ mix('js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="{{ asset('vendor/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('vendor/flatpickr/es.js') }}"></script>
    <script>
        (function () {
            function initDatePickers(root) {
                if (typeof flatpickr === 'undefined') return;
                (root || document).querySelectorAll('input[type="date"]:not([data-fp-init])').forEach(function (el) {
                    el.setAttribute('data-fp-init', '1');
                    var initialVal = el.value || '';
                    el.setAttribute('type', 'text');
                    el.value = initialVal;
                    flatpickr(el, {
                        locale: 'es',
                        dateFormat: 'Y-m-d',
                        altInput: true,
                        altFormat: 'j \\d\\e F, Y',
                        altInputClass: el.className + ' fp-alt-input cursor-pointer',
                        disableMobile: true,
                        allowInput: false,
                        monthSelectorType: 'static',
                        onReady: function (selectedDates, dateStr, instance) {
                            if (instance.altInput) {
                                instance.altInput.placeholder = el.getAttribute('placeholder') || 'Selecciona una fecha...';
                            }
                            if (!instance.calendarContainer.querySelector('.fp-footer')) {
                                var footer = document.createElement('div');
                                footer.className = 'fp-footer flex items-center justify-between px-3 pt-2 mt-2 border-t border-purple-100';

                                var btnToday = document.createElement('button');
                                btnToday.type = 'button';
                                btnToday.textContent = 'Hoy';
                                btnToday.className = 'text-xs font-semibold text-brand-600 hover:text-brand-800 px-2.5 py-1 rounded-lg hover:bg-brand-50 transition-colors';
                                btnToday.addEventListener('click', function () {
                                    instance.setDate(new Date(), true);
                                    instance.close();
                                });

                                var btnClear = document.createElement('button');
                                btnClear.type = 'button';
                                btnClear.textContent = 'Limpiar';
                                btnClear.className = 'text-xs font-medium text-gray-400 hover:text-red-500 px-2.5 py-1 rounded-lg hover:bg-red-50 transition-colors';
                                btnClear.addEventListener('click', function () {
                                    instance.clear();
                                    el.dispatchEvent(new Event('input', { bubbles: true }));
                                    el.dispatchEvent(new Event('change', { bubbles: true }));
                                    instance.close();
                                });

                                footer.appendChild(btnToday);
                                footer.appendChild(btnClear);
                                instance.calendarContainer.appendChild(footer);
                            }
                        },
                        onChange: function (selectedDates, dateStr, instance) {
                            el.dispatchEvent(new Event('input', { bubbles: true }));
                            el.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    });
                });
            }

            function boot() {
                initDatePickers(document);
                var observer = new MutationObserver(function (mutations) {
                    mutations.forEach(function (m) {
                        m.addedNodes.forEach(function (node) {
                            if (node.nodeType === 1) initDatePickers(node);
                        });
                    });
                });
                observer.observe(document.body, { childList: true, subtree: true });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', boot);
            } else {
                boot();
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
