<x-app-layout>
    <x-slot name="title">Mi Perfil</x-slot>
    
    <div class="max-w-2xl mx-auto">
        <div class="page-header text-center mb-8">
            <h1 class="page-title">Mi Perfil</h1>
            <p class="page-subtitle">Gestiona tu información personal</p>
        </div>
        
        <div class="space-y-6">
            {{-- Info personal con foto de perfil --}}
            <form action="{{ route('perfil.update') }}" method="POST" enctype="multipart/form-data" class="card card-body"
                  x-data="{ 
                      imagePreview: '{{ auth()->user()->avatar ?? '' }}',
                      hasNewImage: false,
                      isDragging: false,
                      previewImage(event) {
                          const file = event.target.files[0];
                          if (file) {
                              this.processFile(file);
                          }
                      },
                      handleDrop(event) {
                          this.isDragging = false;
                          const file = event.dataTransfer.files[0];
                          if (file && file.type.startsWith('image/')) {
                              this.processFile(file);
                              this.$refs.fileInput.files = event.dataTransfer.files;
                          }
                      },
                      processFile(file) {
                          const reader = new FileReader();
                          reader.onload = (e) => {
                              this.imagePreview = e.target.result;
                              this.hasNewImage = true;
                          };
                          reader.readAsDataURL(file);
                      },
                      removeImage() {
                          this.imagePreview = '';
                          this.hasNewImage = false;
                          this.$refs.fileInput.value = '';
                      }
                  }">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    {{-- Foto de Perfil Mejorada --}}
                    <div class="flex flex-col items-center gap-5 pb-6 border-b border-cream-200">
                        <h3 class="font-semibold text-pastry-dark">Foto de Perfil</h3>
                        
                        {{-- Área de Upload con Drag & Drop --}}
                        <div class="relative"
                             @dragover.prevent="isDragging = true"
                             @dragleave.prevent="isDragging = false"
                             @drop.prevent="handleDrop($event)">
                            
                            {{-- Contenedor Principal --}}
                            <label class="cursor-pointer block">
                                <input type="file" 
                                       name="avatar" 
                                       accept="image/*" 
                                       x-ref="fileInput"
                                       @change="previewImage($event)"
                                       class="sr-only">
                                
                                <div class="relative group">
                                    {{-- Círculo de la imagen --}}
                                    <div class="w-32 h-32 rounded-full overflow-hidden border-4 transition-all duration-300 shadow-lg"
                                         :class="isDragging ? 'border-brand-400 scale-105 shadow-brand-200' : (imagePreview ? 'border-brand-300 shadow-brand-100' : 'border-cream-300')">
                                        
                                        {{-- Imagen Preview --}}
                                        <template x-if="imagePreview">
                                            <img :src="imagePreview" alt="Foto de perfil" class="w-full h-full object-cover">
                                        </template>
                                        
                                        {{-- Placeholder con inicial --}}
                                        <template x-if="!imagePreview">
                                            <div class="w-full h-full bg-gradient-to-br from-brand-100 via-cream-100 to-accent-100 flex items-center justify-center">
                                                <span class="text-4xl font-bold text-brand-400">{{ strtoupper(substr(auth()->user()->nombre, 0, 1)) }}</span>
                                            </div>
                                        </template>
                                    </div>
                                    
                                    {{-- Overlay de hover para cambiar foto --}}
                                    <div class="absolute inset-0 rounded-full bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                                        <div class="text-center text-white">
                                            <svg class="w-8 h-8 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <span class="text-xs font-medium">Cambiar</span>
                                        </div>
                                    </div>
                                    
                                    {{-- Indicador de Drag --}}
                                    <div x-show="isDragging" 
                                         class="absolute inset-0 rounded-full bg-brand-500/20 border-4 border-dashed border-brand-400 flex items-center justify-center">
                                        <svg class="w-10 h-10 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                    </div>
                                </div>
                            </label>
                            
                            {{-- Botón Eliminar --}}
                            <button type="button" 
                                    x-show="imagePreview"
                                    x-transition
                                    @click.stop="removeImage()"
                                    class="absolute -top-1 -right-1 w-8 h-8 bg-red-400 hover:bg-red-500 text-white rounded-full shadow-md flex items-center justify-center transition-all duration-200 hover:scale-110">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                            
                            {{-- Badge Nueva Imagen --}}
                            <div x-show="hasNewImage" 
                                 x-transition
                                 class="absolute -bottom-2 left-1/2 -translate-x-1/2 px-3 py-1 bg-emerald-500 text-white text-xs font-semibold rounded-full shadow-md flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Nueva
                            </div>
                        </div>
                        
                        {{-- Instrucciones --}}
                        <div class="text-center">
                            <p class="text-sm text-gray-600">Haz clic o arrastra una imagen</p>
                            <p class="text-xs text-gray-400 mt-1">PNG, JPG hasta 2MB</p>
                        </div>
                    </div>
                    
                    {{-- Información Personal --}}
                    <div class="space-y-4">
                        <h3 class="font-semibold text-pastry-dark text-center">Información Personal</h3>
                        
                        <div>
                            <label class="form-label">Nombre completo</label>
                            <input type="text" name="nombre" value="{{ old('nombre', auth()->user()->nombre) }}" class="form-input" required>
                        </div>
                        
                        <div>
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-input" required>
                        </div>
                    </div>
                    
                    <div class="flex justify-center pt-2">
                        <button type="submit" class="btn btn-primary px-8">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Guardar Cambios
                        </button>
                    </div>
                </div>
            </form>
            
            {{-- Cambiar contraseña --}}
            <form action="{{ route('perfil.password') }}" method="POST" class="card card-body"
                  x-data="{ 
                      showCurrentPass: false, 
                      showNewPass: false, 
                      showConfirmPass: false 
                  }">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <h3 class="font-semibold text-pastry-dark text-center">Cambiar Contraseña</h3>
                    
                    <div>
                        <label class="form-label">Contraseña Actual</label>
                        <div class="relative flex items-center">
                            <input :type="showCurrentPass ? 'text' : 'password'" 
                                   name="current_password" 
                                   class="form-input pr-12" 
                                   required>
                            <button type="button" 
                                    @click="showCurrentPass = !showCurrentPass"
                                    class="absolute right-4 p-1 text-gray-400 hover:text-brand-500 transition-colors rounded-lg hover:bg-cream-100">
                                <svg x-show="!showCurrentPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showCurrentPass" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="form-label">Nueva Contraseña</label>
                        <div class="relative flex items-center">
                            <input :type="showNewPass ? 'text' : 'password'" 
                                   name="password" 
                                   class="form-input pr-12" 
                                   required>
                            <button type="button" 
                                    @click="showNewPass = !showNewPass"
                                    class="absolute right-4 p-1 text-gray-400 hover:text-brand-500 transition-colors rounded-lg hover:bg-cream-100">
                                <svg x-show="!showNewPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showNewPass" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div>
                        <label class="form-label">Confirmar Nueva Contraseña</label>
                        <div class="relative flex items-center">
                            <input :type="showConfirmPass ? 'text' : 'password'" 
                                   name="password_confirmation" 
                                   class="form-input pr-12" 
                                   required>
                            <button type="button" 
                                    @click="showConfirmPass = !showConfirmPass"
                                    class="absolute right-4 p-1 text-gray-400 hover:text-brand-500 transition-colors rounded-lg hover:bg-cream-100">
                                <svg x-show="!showConfirmPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showConfirmPass" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="flex justify-center pt-2">
                        <button type="submit" class="btn btn-primary px-8">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                            Cambiar Contraseña
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
