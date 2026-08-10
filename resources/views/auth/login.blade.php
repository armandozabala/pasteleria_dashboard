<x-guest-layout>
    <x-slot name="title">Iniciar Sesión</x-slot>
    
    <h2 class="text-2xl font-display font-bold text-pastry-dark text-center mb-6">
        Iniciar Sesión
    </h2>
    
    @if($errors->any())
        <div class="mb-4 p-4 text-sm" style="background-color: #fee2e2; border-left: 3px solid #dc2626; color: #b91c1c;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        
        <div>
            <label for="email" class="form-label">Correo Electrónico</label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   value="{{ old('email') }}"
                   class="form-input" 
                   placeholder="tu@email.com"
                   required 
                   autofocus>
        </div>
        
        <div>
            <label for="password" class="form-label">Contraseña</label>
            <div class="relative flex items-center">
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-input py-2.5 pr-11" 
                       placeholder="••••••••"
                       required>
                <button type="button" 
                        onclick="togglePassword()"
                        class="absolute right-4 flex items-center justify-center text-gray-400 hover:text-gray-600 focus:outline-none transition-colors"
                        title="Mostrar/Ocultar contraseña">
                    <!-- Ojo abierto (visible cuando password está oculto) -->
                    <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <!-- Ojo cerrado (visible cuando password está visible) -->
                    <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remember" class="border-cream-300 text-brand-600 focus:ring-brand-500" style="border-radius: 0;">
                Recordarme
            </label>
        </div>
        
        <button type="submit" class="btn btn-primary w-full py-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            Iniciar Sesión
        </button>
    </form>
    
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            ¿No tienes cuenta? 
            <a href="{{ route('register') }}" class="text-brand-600 hover:text-brand-700 font-medium">
                Regístrate aquí
            </a>
        </p>
    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    </script>
</x-guest-layout>
