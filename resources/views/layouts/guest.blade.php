<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Pastelería App' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Quicksand:wght@600;700&display=swap" rel="stylesheet">
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
</head>
<body class="min-h-screen bg-gradient-to-br from-cream-200 via-cream-100 to-brand-100">
    <div class="min-h-screen flex flex-col items-center justify-center p-4">
        {{-- Logo --}}
        <div class="mb-8 text-center">
            <div class="w-20 h-20 mx-auto bg-brand-600 rounded-2xl flex items-center justify-center shadow-lg mb-4">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.701 2.701 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-display font-bold text-pastry-dark">Pastelería App</h1>
            <p class="text-gray-500 mt-1">Sistema de Gestión de Pastelería</p>
        </div>
        
        {{-- Content Card --}}
        <div class="w-full max-w-md">
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl p-8 border border-white/90">
                {{ $slot }}
            </div>
        </div>
        
        {{-- Footer --}}
        <p class="mt-8 text-sm text-gray-500">
            &copy; {{ date('Y') }} Pastelería App. Todos los derechos reservados.
        </p>
    </div>
    
    <script src="{{ mix('js/app.js') }}" defer></script>
</body>
</html>
