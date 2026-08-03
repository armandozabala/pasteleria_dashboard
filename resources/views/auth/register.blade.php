<x-guest-layout>
    <x-slot name="title">Registro</x-slot>
    
    <h2 class="text-2xl font-display font-bold text-pastry-dark text-center mb-6">
        Crear Cuenta
    </h2>
    
    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-xl text-sm">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        
        <div>
            <label for="nombre" class="form-label">Nombre Completo</label>
            <input type="text" 
                   id="nombre" 
                   name="nombre" 
                   value="{{ old('nombre') }}"
                   class="form-input" 
                   placeholder="Tu nombre"
                   required 
                   autofocus>
        </div>
        
        <div>
            <label for="email" class="form-label">Correo Electrónico</label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   value="{{ old('email') }}"
                   class="form-input" 
                   placeholder="tu@email.com"
                   required>
        </div>
        
        <div>
            <label for="empresa_nombre" class="form-label">Nombre de tu Empresa (opcional)</label>
            <input type="text" 
                   id="empresa_nombre" 
                   name="empresa_nombre" 
                   value="{{ old('empresa_nombre') }}"
                   class="form-input" 
                   placeholder="Mi Pastelería">
        </div>
        
        <div>
            <label for="password" class="form-label">Contraseña</label>
            <div class="relative flex items-center">
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-input py-2.5 pr-11" 
                       placeholder="Mínimo 6 caracteres"
                       required>
                <button type="button" 
                        onclick="togglePassword('password', 'eyeOpenPass', 'eyeClosedPass')"
                        class="absolute right-4 flex items-center justify-center text-gray-400 hover:text-gray-600 focus:outline-none transition-colors"
                        title="Mostrar/Ocultar contraseña">
                    <svg id="eyeOpenPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg id="eyeClosedPass" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <div>
            <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
            <div class="relative flex items-center">
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       class="form-input py-2.5 pr-11" 
                       placeholder="Repite tu contraseña"
                       required>
                <button type="button" 
                        onclick="togglePassword('password_confirmation', 'eyeOpenConfirm', 'eyeClosedConfirm')"
                        class="absolute right-4 flex items-center justify-center text-gray-400 hover:text-gray-600 focus:outline-none transition-colors"
                        title="Mostrar/Ocultar contraseña">
                    <svg id="eyeOpenConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg id="eyeClosedConfirm" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary w-full py-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            Crear Cuenta
        </button>
    </form>
    
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            ¿Ya tienes cuenta? 
            <a href="{{ route('login') }}" class="text-brand-600 hover:text-brand-700 font-medium">
                Inicia sesión
            </a>
        </p>
    </div>
    
    <script>
        function togglePassword(inputId, eyeOpenId, eyeClosedId) {
            const passwordInput = document.getElementById(inputId);
            const eyeOpen = document.getElementById(eyeOpenId);
            const eyeClosed = document.getElementById(eyeClosedId);
            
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
