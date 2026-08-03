<x-app-layout>
    <x-slot name="title">Mi Empresa</x-slot>
    
    <div class="max-w-2xl mx-auto">
        <div class="page-header text-center mb-8">
            <h1 class="page-title">Mi Empresa</h1>
            <p class="page-subtitle">Configura la información de tu negocio</p>
        </div>
        
        <form action="{{ route('empresa.update') }}" method="POST" enctype="multipart/form-data"
              x-data="{ 
                  imagePreview: '{{ auth()->user()->empresa_logo ?? '' }}',
                  hasNewImage: false,
                  previewImage(event) {
                      const file = event.target.files[0];
                      if (file) {
                          const reader = new FileReader();
                          reader.onload = (e) => {
                              this.imagePreview = e.target.result;
                              this.hasNewImage = true;
                          };
                          reader.readAsDataURL(file);
                      }
                  },
                  removeImage() {
                      this.imagePreview = '';
                      this.hasNewImage = false;
                      this.$refs.fileInput.value = '';
                  }
              }">
            @csrf
            @method('PUT')
            
            <div class="card card-body space-y-6">
                {{-- Logo con Preview --}}
                <div class="flex flex-col items-center gap-4">
                    <label class="form-label text-center">Logo de la empresa</label>
                    
                    {{-- Área de Preview --}}
                    <div class="relative group">
                        <div class="w-32 h-32 rounded-2xl overflow-hidden border-4 border-cream-200 shadow-lg transition-all duration-300"
                             :class="imagePreview ? 'border-brand-300' : ''">
                            {{-- Imagen o Placeholder --}}
                            <template x-if="imagePreview">
                                <img :src="imagePreview" alt="Logo Preview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!imagePreview">
                                <div class="w-full h-full bg-gradient-to-br from-cream-100 to-cream-200 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-cream-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                            </template>
                        </div>
                        
                        {{-- Botón Eliminar (si hay imagen) --}}
                        <button type="button" 
                                x-show="imagePreview"
                                @click="removeImage()"
                                class="absolute -top-2 -right-2 w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded-full shadow-lg flex items-center justify-center transition-all duration-200 opacity-0 group-hover:opacity-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        
                        {{-- Indicador de nueva imagen --}}
                        <div x-show="hasNewImage" 
                             class="absolute -bottom-2 left-1/2 -translate-x-1/2 px-2 py-0.5 bg-green-500 text-white text-xs font-medium rounded-full">
                            Nueva
                        </div>
                    </div>
                    
                    {{-- Input File Personalizado --}}
                    <div class="flex flex-col items-center gap-2">
                        <label class="relative cursor-pointer">
                            <input type="file" 
                                   name="empresa_logo" 
                                   accept="image/*" 
                                   x-ref="fileInput"
                                   @change="previewImage($event)"
                                   class="sr-only">
                            <span class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-brand-500 to-accent-500 hover:from-brand-600 hover:to-accent-600 text-white text-sm font-medium rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Seleccionar imagen
                            </span>
                        </label>
                        <p class="text-xs text-gray-500">PNG, JPG hasta 5MB</p>
                    </div>
                </div>
                
                <hr class="border-cream-200">
                
                {{-- Datos de la Empresa --}}
                <div class="space-y-5">
                    <div>
                        <label class="form-label">Nombre de la empresa</label>
                        <input type="text" name="empresa_nombre" value="{{ old('empresa_nombre', auth()->user()->empresa_nombre) }}" class="form-input" placeholder="Mi Pastelería">
                    </div>
                    
                    <div>
                        <label class="form-label">Dirección</label>
                        <textarea name="empresa_direccion" rows="2" class="form-input" placeholder="Calle, número, colonia, ciudad...">{{ old('empresa_direccion', auth()->user()->empresa_direccion) }}</textarea>
                    </div>
                    
                    <div>
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="empresa_telefono" value="{{ old('empresa_telefono', auth()->user()->empresa_telefono) }}" class="form-input" placeholder="(55) 1234-5678">
                    </div>
                </div>
                
                <hr class="border-cream-200">
                
                {{-- Configuración de Costos --}}
                <div class="space-y-5">
                    <div>
                        <h3 class="font-semibold text-pastry-dark flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Costos de Operación
                        </h3>
                        
                        <div class="p-4 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl border border-yellow-200">
                            <label class="form-label">Costo por hora de cocina</label>
                            <p class="text-xs text-gray-500 mb-3">Incluye luz, gas, agua y otros servicios. Se usará para calcular automáticamente el costo de servicios en cada receta basado en el tiempo de preparación.</p>
                            <div class="relative max-w-xs">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">$</span>
                                <input type="number" 
                                       name="costo_hora_cocina" 
                                       value="{{ old('costo_hora_cocina', auth()->user()->costo_hora_cocina ?? 0) }}" 
                                       class="form-input pl-10 font-mono" 
                                       placeholder="5000"
                                       min="0"
                                       step="100">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm">/hora</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-2">Ejemplo: Si tu receta toma 90 min y el costo/hora es $5,000, el costo de servicios será $7,500</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-center pt-2">
                    <button type="submit" class="btn btn-primary px-8">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Guardar Información
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
